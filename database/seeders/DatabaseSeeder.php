<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Penerbit;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin PerpusKu',
            'email' => 'admin@perpusku.test',
            'role' => 'admin',
            'password' => 'password',
        ]);

        $kategori = collect([
            'Teknologi', 'Sastra', 'Sejarah', 'Sains', 'Pendidikan',
            'Bisnis', 'Psikologi', 'Agama', 'Kesehatan', 'Anak',
        ])->map(fn (string $nama) => Kategori::create(['nama' => $nama]));

        $penerbit = collect(range(1, 10))->map(fn (int $number) => Penerbit::create([
            'nama' => 'Penerbit Nusantara '.$number,
            'email' => 'penerbit'.$number.'@perpusku.test',
            'telepon' => '021-555-'.str_pad((string) $number, 4, '0', STR_PAD_LEFT),
            'alamat' => 'Jakarta, Indonesia',
        ]));

        foreach (range(1, 10) as $number) {
            $user = User::factory()->create([
                'name' => 'Anggota PerpusKu '.$number,
                'email' => 'anggota'.$number.'@perpusku.test',
                'role' => 'anggota',
                'password' => 'password',
            ]);

            Anggota::create([
                'user_id' => $user->id,
                'nomor_anggota' => 'AGT-'.str_pad((string) $number, 6, '0', STR_PAD_LEFT),
                'nama' => $user->name,
                'email' => $user->email,
                'tanggal_daftar' => today(),
            ]);

            Buku::create([
                'isbn' => '978602000'.str_pad((string) $number, 4, '0', STR_PAD_LEFT),
                'judul' => [
                    'Belajar Laravel Modern', 'Dasar Rekayasa Web', 'Sejarah Nusantara',
                    'Sains untuk Semua', 'Membangun Kebiasaan Baik', 'Pengantar Basis Data',
                    'Seni Berpikir Kritis', 'Cerita dari Tanah Air', 'Panduan Literasi Digital',
                    'Petualangan di Perpustakaan',
                ][$number - 1],
                'penulis' => 'Penulis '.$number,
                'kategori_id' => $kategori[$number - 1]->id,
                'penerbit_id' => $penerbit[$number - 1]->id,
                'tahun_terbit' => 2020 + ($number % 6),
                'bahasa' => 'Indonesia',
                'stok' => 5,
                'deskripsi' => 'Buku pilihan untuk koleksi PerpusKu.',
            ]);
        }
    }
}
