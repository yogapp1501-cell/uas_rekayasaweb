@extends('layouts.app')
@section('title', 'Data Anggota')
@section('heading', 'Data Anggota')
@section('content')
<p class="muted">Anggota terdaftar di PerpusKu.</p>
<section class="panel"><div class="table-wrap"><table><thead><tr><th>Nomor anggota</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Tanggal daftar</th><th>Total pinjaman</th></tr></thead><tbody>
@forelse($anggota as $item)<tr><td>{{ $item->nomor_anggota }}</td><td class="table-title">{{ $item->nama }}</td><td>{{ $item->email ?: '—' }}</td><td>{{ $item->telepon ?: '—' }}</td><td>{{ $item->tanggal_daftar->format('d M Y') }}</td><td>{{ $item->peminjaman_count }}</td></tr>@empty<tr><td colspan="6" class="empty-state">Belum ada anggota.</td></tr>@endforelse
</tbody></table></div><div class="pagination-wrap">{{ $anggota->links() }}</div></section>
@endsection
