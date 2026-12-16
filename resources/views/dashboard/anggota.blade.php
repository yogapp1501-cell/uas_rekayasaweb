@extends('layouts.app')
@section('title', 'Dashboard Anggota')
@section('heading', 'Dashboard')
@section('content')
<div class="welcome-banner"><div><span class="eyebrow light">PERPUSTAKAAN DIGITAL</span><h2>Selamat datang, {{ auth()->user()->name }} 👋</h2><p>Temukan bacaan berikutnya dan nikmati kemudahan meminjam buku.</p></div><a class="button light-button" href="{{ route('buku.index') }}">Jelajahi buku</a></div>
<div class="stat-grid three">
    <article class="stat-card"><span class="stat-icon teal">▤</span><div><span>Buku tersedia</span><strong>{{ number_format($bukuTersedia) }}</strong></div></article>
    <article class="stat-card"><span class="stat-icon amber">↗</span><div><span>Pinjaman aktif</span><strong>{{ number_format($peminjamanAktif) }} <small>/ 3</small></strong></div></article>
    <article class="stat-card"><span class="stat-icon violet">◷</span><div><span>Total denda</span><strong>Rp{{ number_format($dendaAktif, 0, ',', '.') }}</strong></div></article>
</div>
<section class="panel" id="latest-books" data-books-endpoint="{{ url('/api/v1/buku?per_page=5') }}">
    <div class="panel-heading"><div><h2>Rekomendasi bacaan</h2><p class="muted">Buku terbaru di katalog kami</p></div><a class="text-link" href="{{ route('buku.index') }}">Jelajahi semua →</a></div>
    <div class="loading-state" data-loading>Memuat koleksi buku...</div>
    <div class="alert danger hidden" data-error role="alert"></div>
    <div class="book-grid" data-books></div>
</section>
@endsection
