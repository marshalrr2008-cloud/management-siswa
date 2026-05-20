@extends('layouts.app')
@section('title', 'Data Siswa')
@section('page-title', 'Data Siswa')
@section('page-subtitle', 'Kelola semua data siswa')

@section('content')
<div class="glass-card">
    <div class="card-header">
        <h3><i class="fas fa-user-graduate" style="margin-right:8px;color:var(--accent-purple)"></i>Daftar Siswa</h3>
        <a href="{{ route('siswa.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Siswa</a>
    </div>
    <div class="card-body">
        <form method="GET" class="filter-bar">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Cari nama atau NIS..." value="{{ request('search') }}">
            </div>
            <select name="kelas" class="filter-select" onchange="this.form.submit()">
                <option value="">Semua Kelas</option>
                @foreach($kelasList as $k)
                <option value="{{ $k->id }}" {{ request('kelas')==$k->id?'selected':'' }}>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
            <select name="jenis_kelamin" class="filter-select" onchange="this.form.submit()">
                <option value="">Semua Gender</option>
                <option value="L" {{ request('jenis_kelamin')=='L'?'selected':'' }}>Laki-laki</option>
                <option value="P" {{ request('jenis_kelamin')=='P'?'selected':'' }}>Perempuan</option>
            </select>
            <select name="status" class="filter-select" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status')=='aktif'?'selected':'' }}>Aktif</option>
                <option value="tidak_aktif" {{ request('status')=='tidak_aktif'?'selected':'' }}>Tidak Aktif</option>
            </select>
            <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-filter"></i></button>
        </form>

        <table class="table-modern">
            <thead>
                <tr><th>NIS</th><th>Nama Lengkap</th><th>JK</th><th>Kelas</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @forelse($siswa as $s)
            <tr>
                <td style="font-family:monospace;color:var(--accent-blue)">{{ $s->nis }}</td>
                <td><strong>{{ $s->nama_lengkap }}</strong></td>
                <td><span class="badge badge-{{ strtolower($s->jenis_kelamin) }}">{{ $s->jenis_kelamin=='L'?'Laki-laki':'Perempuan' }}</span></td>
                <td>{{ $s->kelas->nama_kelas ?? '-' }}</td>
                <td><span class="badge badge-{{ $s->status }}">{{ ucfirst($s->status) }}</span></td>
                <td>
                    <div class="action-btns">
                        <a href="{{ route('siswa.show', $s) }}" class="btn btn-secondary btn-icon btn-sm" title="Detail"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('siswa.edit', $s) }}" class="btn btn-warning btn-icon btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('siswa.destroy', $s) }}" method="POST" onsubmit="return confirm('Hapus siswa ini?')">@csrf @method('DELETE')
                            <button class="btn btn-danger btn-icon btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6"><div class="empty-state"><i class="fas fa-user-graduate"></i><p>Belum ada data siswa</p></div></td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="pagination-wrapper">{{ $siswa->links() }}</div>
    </div>
</div>
@endsection
