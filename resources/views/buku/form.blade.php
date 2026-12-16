@extends('layouts.app')
@section('title', $buku->exists ? 'Edit Buku' : 'Tambah Buku')
@section('heading', $buku->exists ? 'Edit Buku' : 'Tambah Buku')
@section('content')
<div class="page-actions"><p class="muted">Lengkapi informasi koleksi buku.</p><a class="button subtle" href="{{ route('buku.index') }}">← Kembali</a></div>
<section class="panel form-panel">
    <form method="POST" action="{{ $buku->exists ? route('buku.update', $buku) : route('buku.store') }}" enctype="multipart/form-data" class="form-grid">
        @csrf
        @if($buku->exists)@method('PUT')@endif
        <label>Judul buku <span class="required">*</span><input name="judul" value="{{ old('judul', $buku->judul) }}" required maxlength="255"></label>
        <label>Penulis <span class="required">*</span><input name="penulis" value="{{ old('penulis', $buku->penulis) }}" required maxlength="255"></label>
        <label>ISBN<input name="isbn" value="{{ old('isbn', $buku->isbn) }}" maxlength="20"></label>
        <label>Kategori <span class="required">*</span><select name="kategori_id" required><option value="">Pilih kategori</option>@foreach($kategori as $item)<option value="{{ $item->id }}" @selected(old('kategori_id', $buku->kategori_id) == $item->id)>{{ $item->nama }}</option>@endforeach</select></label>
        <label>Penerbit <span class="required">*</span><select name="penerbit_id" required><option value="">Pilih penerbit</option>@foreach($penerbit as $item)<option value="{{ $item->id }}" @selected(old('penerbit_id', $buku->penerbit_id) == $item->id)>{{ $item->nama }}</option>@endforeach</select></label>
        <label>Tahun terbit<input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" min="1000" max="{{ date('Y') + 1 }}"></label>
        <label>Bahasa<input name="bahasa" value="{{ old('bahasa', $buku->bahasa ?: 'Indonesia') }}" required maxlength="50"></label>
        <label>Stok <span class="required">*</span><input type="number" name="stok" value="{{ old('stok', $buku->exists ? $buku->stok : 1) }}" min="0" required></label>
        <label class="span-two">Sampul buku <span class="muted">(JPG/PNG, maksimal 2 MB)</span><input type="file" name="sampul" accept=".jpg,.jpeg,.png,image/jpeg,image/png">@if($buku->sampul)<small>Sampul saat ini: {{ basename($buku->sampul) }}</small>@endif</label>
        <label class="span-two">Deskripsi<textarea name="deskripsi" rows="5">{{ old('deskripsi', $buku->deskripsi) }}</textarea></label>
        <div class="form-actions span-two"><a class="button subtle" href="{{ route('buku.index') }}">Batal</a><button class="button primary" type="submit">{{ $buku->exists ? 'Simpan perubahan' : 'Simpan buku' }}</button></div>
    </form>
</section>
@endsection
