@extends('layouts.app')
@section('title', 'Peminjaman')
@section('heading', auth()->user()->role === 'admin' ? 'Data Peminjaman' : 'Riwayat Peminjaman')
@section('content')
<div class="page-actions"><p class="muted">{{ auth()->user()->role === 'admin' ? 'Pantau pinjaman dan catat pengembalian buku.' : 'Daftar pinjaman buku Anda.' }}</p>@if(auth()->user()->role === 'anggota')<a class="button primary" href="{{ route('buku.index') }}">＋ Pinjam buku</a>@endif</div>
<section class="panel"><div class="table-wrap"><table><thead><tr>@if(auth()->user()->role === 'admin')<th>Anggota</th>@endif<th>Buku</th><th>Tanggal pinjam</th><th>Jatuh tempo</th><th>Status</th><th>Denda</th><th>Aksi</th></tr></thead><tbody>
@forelse($peminjaman as $loan)
    @foreach($loan->detail as $detail)
    <tr>
        @if(auth()->user()->role === 'admin')<td>{{ $loan->anggota->nama }}</td>@endif
        <td><a class="table-title" href="{{ route('buku.show', $detail->buku) }}">{{ $detail->buku->judul }}</a></td>
        <td>{{ $loan->tanggal_pinjam->format('d M Y') }}</td>
        <td>{{ $detail->tanggal_jatuh_tempo->format('d M Y') }}</td>
        <td><span class="pill {{ $detail->tanggal_kembali ? 'pill-green' : 'pill-amber' }}">{{ $detail->tanggal_kembali ? 'Dikembalikan '.$detail->tanggal_kembali->format('d M Y') : 'Dipinjam' }}</span></td>
        <td>Rp{{ number_format($detail->denda, 0, ',', '.') }}</td>
        <td>@if(!$detail->tanggal_kembali)<form method="POST" action="{{ route('peminjaman.return', $detail) }}" onsubmit="return confirm('Catat pengembalian buku ini?')">@csrf<button class="button small secondary" type="submit">Kembalikan</button></form>@else—@endif</td>
    </tr>
    @endforeach
@empty<tr><td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}" class="empty-state">Belum ada riwayat peminjaman.</td></tr>@endforelse
</tbody></table></div><div class="pagination-wrap">{{ $peminjaman->links() }}</div></section>
@endsection
