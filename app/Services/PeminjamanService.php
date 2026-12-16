<?php

namespace App\Services;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PeminjamanService
{
    public function pinjam(User $user, int $bukuId): Peminjaman
    {
        $member = $user->anggota;
        if (! $member) {
            throw ValidationException::withMessages(['buku_id' => 'Profil anggota tidak ditemukan. Hubungi pustakawan.']);
        }

        return DB::transaction(function () use ($user, $member, $bukuId): Peminjaman {
            Anggota::whereKey($member->id)->lockForUpdate()->firstOrFail();
            $activeCount = DetailPeminjaman::whereHas('peminjaman', fn ($query) => $query->where('anggota_id', $member->id))
                ->whereNull('tanggal_kembali')
                ->count();

            if ($activeCount >= 3) {
                throw ValidationException::withMessages(['buku_id' => 'Maksimal 3 buku aktif dapat dipinjam dalam satu waktu.']);
            }

            $book = Buku::whereKey($bukuId)->lockForUpdate()->firstOrFail();
            if ($book->stok < 1) {
                throw ValidationException::withMessages(['buku_id' => 'Stok buku sedang habis.']);
            }

            $loan = Peminjaman::create([
                'anggota_id' => $member->id,
                'user_id' => $user->id,
                'tanggal_pinjam' => today(),
                'status' => 'dipinjam',
            ]);
            $loan->detail()->create([
                'buku_id' => $book->id,
                'tanggal_jatuh_tempo' => today()->addDays(7),
            ]);
            $book->decrement('stok');

            return $loan;
        });
    }
}
