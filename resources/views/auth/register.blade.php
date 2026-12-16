<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Daftar · PerpusKu</title>@vite(['resources/css/app.css', 'resources/js/app.js'])</head>
<body class="auth-page"><main class="auth-card">
    <a class="brand auth-brand" href="{{ route('login') }}"><span class="brand-icon">P</span><span>PerpusKu<small>Perpustakaan Digital</small></span></a>
    <span class="eyebrow">GABUNG DENGAN KAMI</span><h1>Buat akun anggota</h1><p class="muted">Daftar gratis untuk mulai meminjam buku.</p>
    @if($errors->any())<div class="alert danger"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('register.store') }}" class="form-stack">@csrf
        <label>Nama lengkap<input name="name" value="{{ old('name') }}" autocomplete="name" required></label>
        <label>Email<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required></label>
        <label>Nomor telepon <span class="muted">(opsional)</span><input name="telepon" value="{{ old('telepon') }}" autocomplete="tel"></label>
        <label>Alamat <span class="muted">(opsional)</span><textarea name="alamat" rows="2">{{ old('alamat') }}</textarea></label>
        <label>Kata sandi<input type="password" name="password" autocomplete="new-password" required></label>
        <label>Konfirmasi kata sandi<input type="password" name="password_confirmation" autocomplete="new-password" required></label>
        <button class="button primary full" type="submit">Buat akun</button>
    </form>
    <p class="auth-switch">Sudah memiliki akun? <a href="{{ route('login') }}">Masuk</a></p>
</main></body></html>
