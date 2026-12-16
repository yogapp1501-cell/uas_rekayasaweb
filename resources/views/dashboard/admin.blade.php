@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('heading', 'Dashboard Admin')
@section('content')
<div class="welcome-banner"><div><span class="eyebrow light">PERPUSTAKAAN DIGITAL</span><h2>Halo, {{ auth()->user()->name }} 👋</h2><p>Kelola koleksi dan aktivitas PerpusKu dari satu tempat.</p></div><a class="button light-button" href="{{ route('buku.create') }}">＋ Tambah buku</a></div>
<div class="stat-grid">
    <article class="stat-card"><span class="stat-icon teal">▤</span><div><span>Total koleksi buku</span><strong>{{ number_format($totalBuku) }}</strong></div></article>
    <article class="stat-card"><span class="stat-icon violet">♙</span><div><span>Anggota terdaftar</span><strong>{{ number_format($totalAnggota) }}</strong></div></article>
    <article class="stat-card"><span class="stat-icon amber">↗</span><div><span>Peminjaman aktif</span><strong>{{ number_format($peminjamanAktif) }}</strong></div></article>
    <article class="stat-card"><span class="stat-icon blue">▧</span><div><span>Kategori</span><strong>{{ number_format($totalKategori) }}</strong></div></article>
</div>
<section class="panel" id="latest-books" data-books-endpoint="{{ url('/api/v1/buku?per_page=5') }}">
    <div class="panel-heading"><div><h2>Buku terbaru</h2><p class="muted">Koleksi terbaru dari katalog PerpusKu</p></div><a class="text-link" href="{{ route('buku.index') }}">Lihat katalog →</a></div>
    <div class="loading-state" data-loading>Memuat koleksi buku...</div>
    <div class="alert danger hidden" data-error role="alert"></div>
    <div class="book-grid" data-books></div>
</section>
@endsection
