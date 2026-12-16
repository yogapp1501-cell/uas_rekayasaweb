<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Penerbit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PerpusKuTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_login_and_are_redirected_to_their_role_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->post('/logout')->assertRedirect(route('login'));

        $member = User::factory()->create(['role' => 'anggota']);
        $this->post('/login', ['email' => $member->email, 'password' => 'password'])
            ->assertRedirect(route('anggota.dashboard'));
    }

    public function test_role_middleware_blocks_routes_for_the_wrong_role(): void
    {
        $member = User::factory()->create(['role' => 'anggota']);
        $this->actingAs($member)->get(route('admin.dashboard'))->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get(route('anggota.dashboard'))->assertForbidden();
    }

    public function test_registration_always_creates_an_anggota_account(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Anggota Baru',
            'email' => 'baru@example.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'admin',
        ])->assertRedirect(route('anggota.dashboard'));

        $this->assertDatabaseHas('users', ['email' => 'baru@example.test', 'role' => 'anggota']);
        $this->assertDatabaseHas('anggota', ['email' => 'baru@example.test']);
    }

    public function test_role_dashboards_render_successfully(): void
    {
        [$member] = $this->createMember();
        $this->actingAs($member)->get(route('anggota.dashboard'))->assertOk()->assertSee('Rekomendasi bacaan');
        $this->actingAs($member)->get(route('peminjaman.pengembalian'))->assertOk()->assertSee('Pengembalian Buku');

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Buku terbaru');
    }

    public function test_admin_can_create_and_read_a_book(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $kategori = Kategori::factory()->create();
        $penerbit = Penerbit::factory()->create();

        $response = $this->actingAs($admin)->post(route('buku.store'), [
            'judul' => 'Rekayasa Web Dasar',
            'penulis' => 'Penulis UAS',
            'isbn' => '9786021234567',
            'kategori_id' => $kategori->id,
            'penerbit_id' => $penerbit->id,
            'tahun_terbit' => 2025,
            'bahasa' => 'Indonesia',
            'stok' => 4,
            'sampul' => UploadedFile::fake()->image('cover.jpg'),
        ]);

        $book = Buku::where('isbn', '9786021234567')->firstOrFail();
        $response->assertRedirect(route('buku.show', $book));
        $this->assertDatabaseHas('buku', ['id' => $book->id, 'judul' => 'Rekayasa Web Dasar', 'stok' => 4]);
        Storage::disk('public')->assertExists($book->sampul);
        $this->actingAs($admin)->get(route('buku.show', $book))
            ->assertOk()->assertSee('Rekayasa Web Dasar');
    }

    public function test_api_lists_books_and_requires_admin_token_to_create_them(): void
    {
        $book = Buku::factory()->create(['judul' => 'API Perpustakaan']);
        $this->getJson('/api/v1/buku')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.items.0.judul', 'API Perpustakaan');

        $member = User::factory()->create(['role' => 'anggota']);
        $memberToken = $this->postJson('/api/v1/auth/token', [
            'email' => $member->email,
            'password' => 'password',
            'device_name' => 'test',
        ])->assertCreated()->assertJsonPath('success', true)->json('data.token');

        $this->withToken($memberToken)
            ->postJson('/api/v1/buku', ['judul' => 'Tidak boleh'])
            ->assertForbidden()
            ->assertJsonPath('success', false);
    }

    public function test_admin_token_can_manage_books_through_the_api(): void
    {
        $book = Buku::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $adminToken = $this->postJson('/api/v1/auth/token', [
            'email' => $admin->email,
            'password' => 'password',
            'device_name' => 'test-admin',
        ])->assertCreated()->json('data.token');
        $created = $this->withToken($adminToken)->postJson('/api/v1/buku', [
            'judul' => 'Dibuat melalui API',
            'penulis' => 'Admin',
            'kategori_id' => $book->kategori_id,
            'penerbit_id' => $book->penerbit_id,
            'tahun_terbit' => 2025,
            'bahasa' => 'Indonesia',
            'stok' => 2,
        ])->assertCreated()->assertJsonPath('success', true);
        $createdId = $created->json('data.id');

        $this->patchJson('/api/v1/buku/'.$createdId, [
            'judul' => 'Buku API diperbarui',
            'penulis' => 'Admin',
            'kategori_id' => $book->kategori_id,
            'penerbit_id' => $book->penerbit_id,
            'tahun_terbit' => 2025,
            'bahasa' => 'Indonesia',
            'stok' => 2,
        ])->assertOk()->assertJsonPath('data.judul', 'Buku API diperbarui');
        $this->deleteJson('/api/v1/buku/'.$createdId)->assertOk()->assertJsonPath('success', true);
    }

    public function test_borrowing_enforces_three_book_limit_and_adjusts_stock(): void
    {
        [$user] = $this->createMember();
        $books = Buku::factory()->count(4)->create(['stok' => 2]);

        foreach ($books->take(3) as $book) {
            $this->actingAs($user)->post(route('peminjaman.store'), ['buku_id' => $book->id])->assertRedirect();
            $this->assertDatabaseHas('buku', ['id' => $book->id, 'stok' => 1]);
        }

        $this->actingAs($user)->from(route('buku.index'))
            ->post(route('peminjaman.store'), ['buku_id' => $books[3]->id])
            ->assertRedirect(route('buku.index'))
            ->assertSessionHasErrors('buku_id');
        $this->assertDatabaseHas('buku', ['id' => $books[3]->id, 'stok' => 2]);
    }

    public function test_borrowing_fails_when_stock_is_empty(): void
    {
        [$user] = $this->createMember();
        $book = Buku::factory()->create(['stok' => 0]);

        $this->actingAs($user)->from(route('buku.index'))
            ->post(route('peminjaman.store'), ['buku_id' => $book->id])
            ->assertRedirect(route('buku.index'))
            ->assertSessionHasErrors('buku_id');
        $this->assertDatabaseCount('peminjaman', 0);
    }

    public function test_returning_a_late_book_calculates_fine_and_restores_stock(): void
    {
        [$user, $member] = $this->createMember();
        $book = Buku::factory()->create(['stok' => 1]);
        $this->actingAs($user)->post(route('peminjaman.store'), ['buku_id' => $book->id]);
        $detail = $member->peminjaman()->firstOrFail()->detail()->firstOrFail();

        $this->travel(9)->days();
        $this->actingAs($user)->post(route('peminjaman.return', $detail))->assertRedirect();

        $this->assertDatabaseHas('detail_peminjaman', ['id' => $detail->id, 'denda' => 2000]);
        $this->assertDatabaseHas('buku', ['id' => $book->id, 'stok' => 1]);
    }

    /**
     * @return array{User, Anggota}
     */
    private function createMember(): array
    {
        $user = User::factory()->create(['role' => 'anggota']);
        $member = Anggota::factory()->create(['user_id' => $user->id, 'nama' => $user->name, 'email' => $user->email]);

        return [$user, $member];
    }
}
