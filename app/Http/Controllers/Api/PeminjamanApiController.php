<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Services\PeminjamanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PeminjamanApiController extends Controller
{
    public function store(Request $request, PeminjamanService $service): JsonResponse
    {
        $validated = $request->validate(
            ['buku_id' => ['required', 'integer', 'exists:buku,id']],
            [
                'buku_id.required' => 'Buku wajib dipilih.',
                'buku_id.exists' => 'Buku yang dipilih tidak ditemukan.',
            ]
        );
        $loan = $service->pinjam($request->user(), (int) $validated['buku_id']);
        $loan->load(['anggota', 'detail.buku']);

        return response()->json([
            'success' => true,
            'message' => 'Peminjaman berhasil dicatat.',
            'data' => $loan,
        ], 201);
    }

    public function index(Request $request): JsonResponse
    {
        $loans = Peminjaman::with(['detail.buku', 'anggota'])
            ->when($request->user()->role !== 'admin', fn ($query) => $query->where('user_id', $request->user()->id))
            ->latest()
            ->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Riwayat peminjaman berhasil dimuat.',
            'data' => $loans,
        ]);
    }
}
