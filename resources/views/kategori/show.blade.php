@extends('layouts.app')
@section('title', $kategori->nama)
@section('heading', 'Detail Kategori')
@section('content')
<div class="page-actions"><a class="button subtle" href="{{ route('kategori.index') }}">← Kembali</a><div class="actions"><a class="button secondary" href="{{ route('kategori.edit', $kategori) }}">Edit kategori</a><form method="POST" action="{{ route('kategori.destroy', $kategori) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button class="button danger-button" type="submit">Hapus</button></form></div></div>
<section class="panel"><h2>{{ $kategori->nama }}</h2><p>{{ $kategori->deskripsi ?: 'Tidak ada deskripsi.' }}</p><h3>Buku dalam kategori ini</h3>
<div class="table-wrap"><table><thead><tr><th>Judul</th><th>Penulis</th><th>Penerbit</th><th>Stok</th></tr></thead><tbody>
@forelse($kategori->buku as $item)<tr><td><a class="table-title" href="{{ route('buku.show', $item) }}">{{ $item->judul }}</a></td><td>{{ $item->penulis }}</td><td>{{ $item->penerbit->nama }}</td><td>{{ $item->stok }}</td></tr>@empty<tr><td colspan="4" class="empty-state">Belum ada buku di kategori ini.</td></tr>@endforelse
</tbody></table></div></section>
@endsection
