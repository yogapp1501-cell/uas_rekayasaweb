<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BukuRequest;
use App\Http\Resources\BukuResource;
use App\Models\Buku;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $books = Buku::with(['kategori:id,nama', 'penerbit:id,nama'])
            ->when($request->filled('q'), fn ($query) => $query->where('judul', 'like', '%'.$request->string('q')->trim().'%'))
            ->when($request->filled('kategori_id'), fn ($query) => $query->where('kategori_id', $request->integer('kategori_id')))
            ->latest()
            ->paginate(min(max($request->integer('per_page', 10), 1), 50));

        return response()->json([
            'success' => true,
            'message' => 'Daftar buku berhasil dimuat.',
            'data' => [
                'items' => BukuResource::collection($books)->resolve(),
                'pagination' => [
                    'current_page' => $books->currentPage(),
                    'last_page' => $books->lastPage(),
                    'per_page' => $books->perPage(),
                    'total' => $books->total(),
                ],
            ],
        ]);
    }

    public function show(Buku $buku): JsonResponse
    {
        $buku->load(['kategori', 'penerbit']);

        return response()->json([
            'success' => true,
            'message' => 'Detail buku berhasil dimuat.',
            'data' => (new BukuResource($buku))->resolve(),
        ]);
    }

    public function store(BukuRequest $request): JsonResponse
    {
        $data = $request->validated();
        if ($request->hasFile('sampul')) {
            $data['sampul'] = $request->file('sampul')->store('covers', 'public');
        }
        $buku = Buku::create($data)->load(['kategori', 'penerbit']);

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil ditambahkan.',
            'data' => (new BukuResource($buku))->resolve(),
        ], 201);
    }

    public function update(BukuRequest $request, Buku $buku): JsonResponse
    {
        $data = $request->validated();
        $oldCover = $buku->sampul;
        if ($request->hasFile('sampul')) {
            $data['sampul'] = $request->file('sampul')->store('covers', 'public');
        }
        $buku->update($data);
        if (isset($data['sampul']) && $oldCover) {
            Storage::disk('public')->delete($oldCover);
        }
        $buku->load(['kategori', 'penerbit']);

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil diperbarui.',
            'data' => (new BukuResource($buku))->resolve(),
        ]);
    }

    public function destroy(Buku $buku): JsonResponse
    {
        if ($buku->detailPeminjaman()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Buku memiliki riwayat peminjaman sehingga tidak dapat dihapus.',
                'data' => null,
            ], 422);
        }
        $cover = $buku->sampul;
        $buku->delete();
        if ($cover) {
            Storage::disk('public')->delete($cover);
        }

        return response()->json(['success' => true, 'message' => 'Buku berhasil dihapus.', 'data' => null]);
    }
}
