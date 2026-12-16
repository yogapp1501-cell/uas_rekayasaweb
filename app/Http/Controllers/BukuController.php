<?php

namespace App\Http\Controllers;

use App\Http\Requests\BukuRequest;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Penerbit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BukuController extends Controller
{
    public function index(Request $request): View
    {
        $buku = Buku::with(['kategori:id,nama', 'penerbit:id,nama'])
            ->when($request->filled('q'), function ($query) use ($request): void {
                $term = '%'.$request->string('q')->trim().'%';
                $query->where(fn ($search) => $search
                    ->where('judul', 'like', $term)
                    ->orWhere('penulis', 'like', $term)
                    ->orWhere('isbn', 'like', $term));
            })
            ->when($request->filled('kategori_id'), fn ($query) => $query->where('kategori_id', $request->integer('kategori_id')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('buku.index', ['buku' => $buku, 'kategori' => Kategori::orderBy('nama')->get()]);
    }

    public function create(): View
    {
        return view('buku.form', [
            'buku' => new Buku(),
            'kategori' => Kategori::orderBy('nama')->get(),
            'penerbit' => Penerbit::orderBy('nama')->get(),
        ]);
    }

    public function store(BukuRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('sampul')) {
            $data['sampul'] = $request->file('sampul')->store('covers', 'public');
        }

        $buku = Buku::create($data);

        return redirect()->route('buku.show', $buku)->with('success', 'Buku berhasil ditambahkan.');
    }

    public function show(Buku $buku): View
    {
        $buku->load(['kategori', 'penerbit']);

        return view('buku.show', compact('buku'));
    }

    public function edit(Buku $buku): View
    {
        return view('buku.form', [
            'buku' => $buku,
            'kategori' => Kategori::orderBy('nama')->get(),
            'penerbit' => Penerbit::orderBy('nama')->get(),
        ]);
    }

    public function update(BukuRequest $request, Buku $buku): RedirectResponse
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

        return redirect()->route('buku.show', $buku)->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku): RedirectResponse
    {
        if ($buku->detailPeminjaman()->exists()) {
            return back()->with('error', 'Buku memiliki riwayat peminjaman sehingga tidak dapat dihapus.');
        }

        $cover = $buku->sampul;
        $buku->delete();
        if ($cover) {
            Storage::disk('public')->delete($cover);
        }

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus.');
    }
}
