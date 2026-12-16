<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PerpusKu') · PerpusKu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('anggota.dashboard') }}">
            <span class="brand-icon">P</span><span>PerpusKu<small>Perpustakaan Digital</small></span>
        </a>
        <div class="nav-caption">MENU UTAMA</div>
        @if(auth()->user()->role === 'admin')
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">▦ <span>Dashboard</span></a>
        @else
            <a class="nav-link {{ request()->routeIs('anggota.dashboard') ? 'active' : '' }}" href="{{ route('anggota.dashboard') }}">▦ <span>Dashboard</span></a>
        @endif
        <a class="nav-link {{ request()->routeIs('buku.*') ? 'active' : '' }}" href="{{ route('buku.index') }}">▤ <span>Data Buku</span></a>
        @if(auth()->user()->role === 'admin')
            <a class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}" href="{{ route('kategori.index') }}">▧ <span>Kategori</span></a>
            <a class="nav-link {{ request()->routeIs('anggota.index') ? 'active' : '' }}" href="{{ route('anggota.index') }}">♙ <span>Data Anggota</span></a>
            <a class="nav-link {{ request()->routeIs('penerbit.index') ? 'active' : '' }}" href="{{ route('penerbit.index') }}">▣ <span>Penerbit</span></a>
        @endif
        <div class="nav-caption">LAYANAN</div>
        <a class="nav-link {{ request()->routeIs('peminjaman.index') ? 'active' : '' }}" href="{{ route('peminjaman.index') }}">↗ <span>{{ auth()->user()->role === 'admin' ? 'Peminjaman' : 'Riwayat Peminjaman' }}</span></a>
        <a class="nav-link {{ request()->routeIs('peminjaman.pengembalian') ? 'active' : '' }}" href="{{ route('peminjaman.pengembalian') }}">↩ <span>Pengembalian</span></a>
        <a class="nav-link {{ request()->routeIs('peminjaman.denda') ? 'active' : '' }}" href="{{ route('peminjaman.denda') }}">◷ <span>Denda</span></a>
        <div class="sidebar-bottom">
            <div class="user-badge"><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span><div><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->role === 'admin' ? 'Pustakawan' : 'Anggota' }}</small></div></div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="nav-link logout" type="submit">↪ <span>Keluar</span></button></form>
        </div>
    </aside>
    <main class="main-content">
        <header class="topbar"><div><span class="eyebrow">RUANG KERJA</span><h1>@yield('heading', 'Dashboard')</h1></div><span class="date-label">{{ now()->translatedFormat('l, d F Y') }}</span></header>
        <section class="page-content">
            @if(session('success'))<div class="alert success" role="status">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert danger" role="alert">{{ session('error') }}</div>@endif
            @if($errors->any())<div class="alert danger" role="alert"><strong>Mohon periksa kembali data Anda.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            @yield('content')
        </section>
    </main>
</div>
@stack('scripts')
</body>
</html>
