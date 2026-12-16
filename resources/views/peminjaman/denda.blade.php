@extends('layouts.app')
@section('title', 'Denda')
@section('heading', 'Riwayat Denda')
@section('content')
<p class="muted">Denda keterlambatan dihitung otomatis sebesar Rp1.000 per hari saat buku dikembalikan.</p>
<section class="panel"><div class="table-wrap"><table><thead><tr>@if(auth()->user()->role === 'admin')<th>Anggota</th>@endif<th>Judul buku</th><th>Jatuh tempo</th><th>Tanggal kembali</th><th>Denda</th></tr></thead><tbody>
@forelse($denda as $item)<tr>
    @if(auth()->user()->role === 'admin')<td>{{ $item->peminjaman->anggota->nama }}</td>@endif
    <td>{{ $item->buku->judul }}</td><td>{{ $item->tanggal_jatuh_tempo->format('d M Y') }}</td><td>{{ $item->tanggal_kembali->format('d M Y') }}</td><td class="amount">Rp{{ number_format($item->denda, 0, ',', '.') }}</td>
</tr>@empty<tr><td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}" class="empty-state">Tidak ada denda tercatat.</td></tr>@endforelse
</tbody></table></div><div class="pagination-wrap">{{ $denda->links() }}</div></section>
@endsection
