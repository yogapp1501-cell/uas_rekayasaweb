<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\DetailPeminjaman;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Penerbit;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admin(): View
    {
        return view('dashboard.admin', [
            'totalBuku' => Buku::count(),
            'totalAnggota' => Anggota::count(),
            'peminjamanAktif' => Peminjaman::whereIn('status', ['dipinjam', 'sebagian_dikembalikan'])->count(),
            'totalKategori' => Kategori::count(),
        ]);
    }

    public function anggota(Request $request): View
    {
        $member = $request->user()->anggota;

        return view('dashboard.anggota', [
            'bukuTersedia' => Buku::where('stok', '>', 0)->count(),
            'peminjamanAktif' => $member
                ? DetailPeminjaman::whereHas('peminjaman', fn ($query) => $query->where('anggota_id', $member->id))
                    ->whereNull('tanggal_kembali')->count()
                : 0,
            'dendaAktif' => $member
                ? DetailPeminjaman::whereHas('peminjaman', fn ($query) => $query->where('anggota_id', $member->id))->sum('denda')
                : 0,
        ]);
    }
}
