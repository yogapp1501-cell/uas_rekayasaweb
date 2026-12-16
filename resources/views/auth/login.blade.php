<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Masuk · PerpusKu</title>@vite(['resources/css/app.css', 'resources/js/app.js'])</head>
<body class="auth-page"><main class="auth-card">
    <a class="brand auth-brand" href="{{ route('login') }}"><span class="brand-icon">P</span><span>PerpusKu<small>Perpustakaan Digital</small></span></a>
    <span class="eyebrow">SELAMAT DATANG KEMBALI</span><h1>Masuk ke akun Anda</h1><p class="muted">Lanjutkan perjalanan membaca Anda.</p>
    @if($errors->any())<div class="alert danger">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('login.store') }}" class="form-stack">@csrf
        <label>Email<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus></label>
        <label>Kata sandi<input type="password" name="password" autocomplete="current-password" required></label>
        <label class="check-row"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
        <button class="button primary full" type="submit">Masuk</button>
    </form>
    <p class="auth-switch">Belum memiliki akun? <a href="{{ route('register') }}">Daftar sebagai anggota</a></p>
</main></body></html>
