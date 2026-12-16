@extends('layouts.app')
@section('title', 'Pengembalian Buku')
@section('heading', 'Pengembalian Buku')
@section('content')
<p class="muted">Daftar buku yang masih dipinjam. Pengembalian terlambat dikenakan denda Rp1.000 per hari.</p>
<section class="panel"><div class="table-wrap"><table><thead><tr>@if(auth()->user()->role === 'admin')<th>Anggota</th>@endif<th>Judul buku</th><th>Tanggal pinjam</th><th>Jatuh tempo</th><th>Status jatuh tempo</th><th>Aksi</th></tr></thead><tbody>
@forelse($details as $detail)
    <tr>
        @if(auth()->user()->role === 'admin')<td>{{ $detail->peminjaman->anggota->nama }}</td>@endif
        <td><a class="table-title" href="{{ route('buku.show', $detail->buku) }}">{{ $detail->buku->judul }}</a></td>
        <td>{{ $detail->peminjaman->tanggal_pinjam->format('d M Y') }}</td>
        <td>{{ $detail->tanggal_jatuh_tempo->format('d M Y') }}</td>
        <td><span class="pill {{ $detail->tanggal_jatuh_tempo->isPast() && ! $detail->tanggal_jatuh_tempo->isToday() ? 'pill-amber' : 'pill-green' }}">{{ $detail->tanggal_jatuh_tempo->isPast() && ! $detail->tanggal_jatuh_tempo->isToday() ? 'Terlambat' : 'Dalam masa pinjam' }}</span></td>
        <td><form method="POST" action="{{ route('peminjaman.return', $detail) }}" onsubmit="return confirm('Catat pengembalian buku ini?')">@csrf<button class="button small secondary" type="submit">Catat pengembalian</button></form></td>
    </tr>
@empty<tr><td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}" class="empty-state">Tidak ada buku yang menunggu pengembalian.</td></tr>@endforelse
</tbody></table></div><div class="pagination-wrap">{{ $details->links() }}</div></section>
@endsection
