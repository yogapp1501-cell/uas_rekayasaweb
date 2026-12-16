@extends('layouts.app')
@section('title', 'Data Buku')
@section('heading', 'Katalog Buku')
@section('content')
<div class="page-actions">
    <div><p class="muted">Jelajahi koleksi buku PerpusKu.</p></div>
    @if(auth()->user()->role === 'admin')<a class="button primary" href="{{ route('buku.create') }}">＋ Tambah buku</a>@endif
</div>
<section class="panel">
    <form method="GET" action="{{ route('buku.index') }}" class="search-bar">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul, penulis, atau ISBN...">
        <select name="kategori_id"><option value="">Semua kategori</option>@foreach($kategori as $item)<option value="{{ $item->id }}" @selected(request('kategori_id') == $item->id)>{{ $item->nama }}</option>@endforeach</select>
        <button class="button secondary" type="submit">Cari</button>
        @if(request()->hasAny(['q', 'kategori_id']))<a class="button subtle" href="{{ route('buku.index') }}">Reset</a>@endif
    </form>
    <div class="table-wrap"><table><thead><tr><th>Buku</th><th>Penulis</th><th>Kategori</th><th>Penerbit</th><th>Stok</th><th>Aksi</th></tr></thead><tbody>
    @forelse($buku as $item)
        <tr><td><a class="table-title" href="{{ route('buku.show', $item) }}">{{ $item->judul }}</a><small>{{ $item->isbn ?: 'ISBN belum tersedia' }}</small></td><td>{{ $item->penulis }}</td><td>{{ $item->kategori->nama }}</td><td>{{ $item->penerbit->nama }}</td><td><span class="stock {{ $item->stok ? 'available' : 'empty' }}">{{ $item->stok ? $item->stok.' tersedia' : 'Habis' }}</span></td><td class="actions"><a class="text-link" href="{{ route('buku.show', $item) }}">Detail</a>@if(auth()->user()->role === 'admin')<a class="text-link" href="{{ route('buku.edit', $item) }}">Edit</a>@endif</td></tr>
    @empty<tr><td colspan="6" class="empty-state">Belum ada buku yang cocok dengan pencarian.</td></tr>@endforelse
    </tbody></table></div>
    <div class="pagination-wrap">{{ $buku->links() }}</div>
</section>
@endsection
