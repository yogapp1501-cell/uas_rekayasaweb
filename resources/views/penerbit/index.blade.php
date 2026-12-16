@extends('layouts.app')
@section('title', 'Data Penerbit')
@section('heading', 'Data Penerbit')
@section('content')
<p class="muted">Penerbit yang tersedia di katalog PerpusKu.</p>
<section class="panel"><div class="table-wrap"><table><thead><tr><th>Nama penerbit</th><th>Email</th><th>Telepon</th><th>Alamat</th><th>Jumlah buku</th></tr></thead><tbody>
@forelse($penerbit as $item)<tr><td class="table-title">{{ $item->nama }}</td><td>{{ $item->email ?: '—' }}</td><td>{{ $item->telepon ?: '—' }}</td><td>{{ $item->alamat ?: '—' }}</td><td>{{ $item->buku_count }}</td></tr>@empty<tr><td colspan="5" class="empty-state">Belum ada penerbit.</td></tr>@endforelse
</tbody></table></div><div class="pagination-wrap">{{ $penerbit->links() }}</div></section>
@endsection
