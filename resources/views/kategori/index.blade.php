@extends('layouts.app')
@section('title', 'Kategori')
@section('heading', 'Kategori Buku')
@section('content')
<div class="page-actions"><p class="muted">Atur kelompok koleksi buku perpustakaan.</p><a class="button primary" href="{{ route('kategori.create') }}">＋ Tambah kategori</a></div>
<section class="panel"><form method="GET" class="search-bar"><input type="search" name="q" value="{{ request('q') }}" placeholder="Cari kategori..."><button class="button secondary" type="submit">Cari</button></form>
<div class="table-wrap"><table><thead><tr><th>Nama kategori</th><th>Deskripsi</th><th>Jumlah buku</th><th>Aksi</th></tr></thead><tbody>
@forelse($kategori as $item)<tr><td><a class="table-title" href="{{ route('kategori.show', $item) }}">{{ $item->nama }}</a></td><td>{{ $item->deskripsi ?: '—' }}</td><td>{{ $item->buku_count }}</td><td class="actions"><a class="text-link" href="{{ route('kategori.show', $item) }}">Detail</a><a class="text-link" href="{{ route('kategori.edit', $item) }}">Edit</a></td></tr>
@empty<tr><td colspan="4" class="empty-state">Belum ada kategori.</td></tr>@endforelse
</tbody></table></div><div class="pagination-wrap">{{ $kategori->links() }}</div></section>
@endsection
