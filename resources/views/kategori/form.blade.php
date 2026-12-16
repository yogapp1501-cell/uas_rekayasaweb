@extends('layouts.app')
@section('title', $kategori->exists ? 'Edit Kategori' : 'Tambah Kategori')
@section('heading', $kategori->exists ? 'Edit Kategori' : 'Tambah Kategori')
@section('content')
<section class="panel form-panel"><form method="POST" action="{{ $kategori->exists ? route('kategori.update', $kategori) : route('kategori.store') }}" class="form-stack">
    @csrf @if($kategori->exists)@method('PUT')@endif
    <label>Nama kategori <span class="required">*</span><input name="nama" value="{{ old('nama', $kategori->nama) }}" required maxlength="100"></label>
    <label>Deskripsi<textarea name="deskripsi" rows="4">{{ old('deskripsi', $kategori->deskripsi) }}</textarea></label>
    <div class="form-actions"><a class="button subtle" href="{{ route('kategori.index') }}">Batal</a><button class="button primary" type="submit">Simpan kategori</button></div>
</form></section>
@endsection
