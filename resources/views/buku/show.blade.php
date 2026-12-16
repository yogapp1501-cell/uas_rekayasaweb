@extends('layouts.app')
@section('title', $buku->judul)
@section('heading', 'Detail Buku')
@section('content')
<div class="page-actions"><a class="button subtle" href="{{ route('buku.index') }}">← Kembali ke katalog</a>@if(auth()->user()->role === 'admin')<div class="actions"><a class="button secondary" href="{{ route('buku.edit', $buku) }}">Edit buku</a><form method="POST" action="{{ route('buku.destroy', $buku) }}" onsubmit="return confirm('Hapus buku ini?')">@csrf @method('DELETE')<button class="button danger-button" type="submit">Hapus</button></form></div>@endif</div>
<section class="panel book-detail">
    <div class="cover-large">@if($buku->sampul)<img src="{{ asset('storage/'.$buku->sampul) }}" alt="Sampul {{ $buku->judul }}">@else<span>📖</span>@endif</div>
    <div><span class="pill">{{ $buku->kategori->nama }}</span><h2>{{ $buku->judul }}</h2><p class="muted">oleh {{ $buku->penulis }}</p><p>{{ $buku->deskripsi ?: 'Belum ada deskripsi untuk buku ini.' }}</p>
        <dl class="detail-list"><div><dt>ISBN</dt><dd>{{ $buku->isbn ?: '—' }}</dd></div><div><dt>Penerbit</dt><dd>{{ $buku->penerbit->nama }}</dd></div><div><dt>Tahun terbit</dt><dd>{{ $buku->tahun_terbit ?: '—' }}</dd></div><div><dt>Bahasa</dt><dd>{{ $buku->bahasa }}</dd></div><div><dt>Stok tersedia</dt><dd>{{ $buku->stok }}</dd></div></dl>
        @if(auth()->user()->role === 'anggota')
            @if($buku->stok > 0)<form method="POST" action="{{ route('peminjaman.store') }}">@csrf<input type="hidden" name="buku_id" value="{{ $buku->id }}"><button class="button primary" type="submit">Pinjam buku</button><small class="muted">Masa pinjam 7 hari · Maksimal 3 buku aktif</small></form>
            @else<span class="stock empty">Stok sedang habis</span>@endif
        @endif
    </div>
</section>
@endsection
