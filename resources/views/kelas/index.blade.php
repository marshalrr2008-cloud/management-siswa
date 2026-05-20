@extends('layouts.app')
@section('title', 'Data Kelas')
@section('page-title', 'Data Kelas')
@section('page-subtitle', 'Kelola data kelas')
@section('content')
<div class="glass-card">
    <div class="card-header"><h3><i class="fas fa-school" style="margin-right:8px;color:var(--accent-neon)"></i>Daftar Kelas</h3><a href="{{ route('kelas.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah</a></div>
    <div class="card-body">
        <form method="GET" class="filter-bar"><div class="search-box"><i class="fas fa-search"></i><input type="text" name="search" placeholder="Cari kelas..." value="{{ request('search') }}"></div>
        <select name="tingkat" class="filter-select" onchange="this.form.submit()"><option value="">Semua Tingkat</option>@foreach(['10','11','12'] as $t)<option value="{{ $t }}" {{ request('tingkat')==$t?'selected':'' }}>Kelas {{ $t }}</option>@endforeach</select>
        <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-filter"></i></button></form>
        <table class="table-modern"><thead><tr><th>Kelas</th><th>Tingkat</th><th>Jurusan</th><th>Tahun Ajaran</th><th>Wali Kelas</th><th>Siswa</th><th>Aksi</th></tr></thead><tbody>
        @forelse($kelas as $k)
        <tr><td><strong>{{ $k->nama_kelas }}</strong></td><td>{{ $k->tingkat }}</td><td>{{ $k->jurusan ?? '-' }}</td><td>{{ $k->tahun_ajaran }}</td><td>{{ $k->waliKelas->nama_lengkap ?? '-' }}</td><td><span class="badge badge-umum">{{ $k->siswa->count() }}</span></td>
        <td><div class="action-btns"><a href="{{ route('kelas.show', $k) }}" class="btn btn-secondary btn-icon btn-sm"><i class="fas fa-eye"></i></a><a href="{{ route('kelas.edit', $k) }}" class="btn btn-warning btn-icon btn-sm"><i class="fas fa-edit"></i></a><form action="{{ route('kelas.destroy', $k) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-danger btn-icon btn-sm"><i class="fas fa-trash"></i></button></form></div></td></tr>
        @empty<tr><td colspan="7"><div class="empty-state"><i class="fas fa-school"></i><p>Belum ada data</p></div></td></tr>@endforelse
        </tbody></table><div class="pagination-wrapper">{{ $kelas->links() }}</div>
    </div>
</div>
@endsection
