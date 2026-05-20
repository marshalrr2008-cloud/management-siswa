@extends('layouts.app')
@section('title', 'Data Guru')
@section('page-title', 'Data Guru')
@section('page-subtitle', 'Kelola data guru')

@section('content')
<div class="glass-card">
    <div class="card-header">
        <h3><i class="fas fa-chalkboard-teacher" style="margin-right:8px;color:var(--accent-blue)"></i>Daftar Guru</h3>
        <a href="{{ route('guru.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Guru</a>
    </div>
    <div class="card-body">
        <form method="GET" class="filter-bar">
            <div class="search-box"><i class="fas fa-search"></i><input type="text" name="search" placeholder="Cari nama atau NIP..." value="{{ request('search') }}"></div>
            <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-filter"></i></button>
        </form>
        <table class="table-modern">
            <thead><tr><th>NIP</th><th>Nama Lengkap</th><th>JK</th><th>Telepon</th><th>Pendidikan</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($guru as $g)
            <tr>
                <td style="font-family:monospace;color:var(--accent-blue)">{{ $g->nip }}</td>
                <td><strong>{{ $g->nama_lengkap }}</strong></td>
                <td><span class="badge badge-{{ strtolower($g->jenis_kelamin) }}">{{ $g->jenis_kelamin=='L'?'L':'P' }}</span></td>
                <td>{{ $g->no_telepon ?? '-' }}</td>
                <td>{{ $g->pendidikan_terakhir ?? '-' }}</td>
                <td>
                    <div class="action-btns">
                        <a href="{{ route('guru.show', $g) }}" class="btn btn-secondary btn-icon btn-sm"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('guru.edit', $g) }}" class="btn btn-warning btn-icon btn-sm"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('guru.destroy', $g) }}" method="POST" onsubmit="return confirm('Hapus guru ini?')">@csrf @method('DELETE')<button class="btn btn-danger btn-icon btn-sm"><i class="fas fa-trash"></i></button></form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6"><div class="empty-state"><i class="fas fa-chalkboard-teacher"></i><p>Belum ada data guru</p></div></td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="pagination-wrapper">{{ $guru->links() }}</div>
    </div>
</div>
@endsection
