<?php

namespace App\Http\Controllers;

use App\Http\Requests\PeminjamanRequest;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use App\Services\PeminjamanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PeminjamanController extends Controller
{
    public function index(Request $request): View
    {
        $query = Peminjaman::with(['anggota', 'detail.buku'])
            ->latest();
        if ($request->user()->role === 'anggota') {
            $memberId = $request->user()->anggota?->id;
            $query->where('anggota_id', $memberId ?? 0);
        }

        return view('peminjaman.index', ['peminjaman' => $query->paginate(15)]);
    }

    public function store(PeminjamanRequest $request, PeminjamanService $service): RedirectResponse
    {
        $service->pinjam($request->user(), $request->integer('buku_id'));

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dicatat. Batas pengembalian 7 hari.');
    }

    public function returnBook(Request $request, DetailPeminjaman $detail): RedirectResponse
    {
        $loan = $detail->peminjaman;
        abort_if($request->user()->role !== 'admin' && $loan->user_id !== $request->user()->id, 403);
        if ($detail->tanggal_kembali) {
            return back()->with('error', 'Buku ini sudah dikembalikan.');
        }

        DB::transaction(function () use ($detail, $loan): void {
            $lockedDetail = DetailPeminjaman::whereKey($detail->id)->lockForUpdate()->firstOrFail();
            if ($lockedDetail->tanggal_kembali) {
                throw ValidationException::withMessages(['return' => 'Buku ini sudah dikembalikan.']);
            }

            $today = today();
            $daysLate = max(0, $lockedDetail->tanggal_jatuh_tempo->diffInDays($today, false));
            $lockedDetail->update([
                'tanggal_kembali' => $today,
                'denda' => $daysLate * 1000,
            ]);
            Buku::whereKey($lockedDetail->buku_id)->lockForUpdate()->firstOrFail()->increment('stok');

            $remaining = $loan->detail()->whereNull('tanggal_kembali')->exists();
            $loan->update(['status' => $remaining ? 'sebagian_dikembalikan' : 'dikembalikan']);
        });

        return back()->with('success', 'Pengembalian berhasil dicatat. Denda: Rp'.number_format($detail->fresh()->denda, 0, ',', '.').'.');
    }

    public function fines(Request $request): View
    {
        $query = DetailPeminjaman::with(['buku', 'peminjaman.anggota'])
            ->where('denda', '>', 0)
            ->latest('tanggal_kembali');
        if ($request->user()->role === 'anggota') {
            $query->whereHas('peminjaman', fn ($loan) => $loan->where('user_id', $request->user()->id));
        }

        return view('peminjaman.denda', ['denda' => $query->paginate(15)]);
    }

    public function returns(Request $request): View
    {
        $query = DetailPeminjaman::with(['buku', 'peminjaman.anggota'])
            ->whereNull('tanggal_kembali');
        if ($request->user()->role === 'anggota') {
            $query->whereHas('peminjaman', fn ($loan) => $loan->where('user_id', $request->user()->id));
        }

        return view('peminjaman.pengembalian', ['details' => $query->latest('tanggal_jatuh_tempo')->paginate(15)]);
    }

    public function members(): View
    {
        return view('anggota.index', ['anggota' => Anggota::with('user')->withCount('peminjaman')->orderBy('nama')->paginate(15)]);
    }
}
