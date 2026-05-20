@extends('layouts.app')
@section('title', 'Mata Pelajaran')
@section('page-title', 'Mata Pelajaran')
@section('content')
<div class="glass-card">
    <div class="card-header"><h3><i class="fas fa-book" style="margin-right:8px;color:var(--accent-orange)"></i>Daftar Mata Pelajaran</h3><a href="{{ route('mapel.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah</a></div>
    <div class="card-body">
        <form method="GET" class="filter-bar"><div class="search-box"><i class="fas fa-search"></i><input type="text" name="search" placeholder="Cari mapel..." value="{{ request('search') }}"></div><button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-filter"></i></button></form>
        <table class="table-modern"><thead><tr><th>Kode</th><th>Nama</th><th>Guru Pengampu</th><th>KKM</th><th>Aksi</th></tr></thead><tbody>
        @forelse($mapel as $m)
        <tr><td style="font-family:monospace;color:var(--accent-purple);font-weight:700">{{ $m->kode }}</td><td><strong>{{ $m->nama }}</strong></td><td>{{ $m->guru->nama_lengkap ?? '-' }}</td><td><span class="badge badge-umum">{{ $m->kkm }}</span></td>
        <td><div class="action-btns"><a href="{{ route('mapel.edit', $m) }}" class="btn btn-warning btn-icon btn-sm"><i class="fas fa-edit"></i></a><form action="{{ route('mapel.destroy', $m) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-danger btn-icon btn-sm"><i class="fas fa-trash"></i></button></form></div></td></tr>
        @empty<tr><td colspan="5"><div class="empty-state"><i class="fas fa-book"></i><p>Belum ada data</p></div></td></tr>@endforelse
        </tbody></table><div class="pagination-wrapper">{{ $mapel->links() }}</div>
    </div>
</div>
@endsection
