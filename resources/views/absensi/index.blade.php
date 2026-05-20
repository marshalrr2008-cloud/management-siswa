@extends('layouts.app')
@section('title', 'Data Absensi')
@section('page-title', 'Data Absensi')
@section('page-subtitle', 'Rekap kehadiran siswa')
@section('content')
{{-- Stats Hari Ini --}}
<div class="stat-grid" style="grid-template-columns:repeat(4,1fr)">
    <div class="stat-card"><div class="stat-icon"><i class="fas fa-check-circle"></i></div><div class="stat-value">{{ $statsHariIni['hadir'] ?? 0 }}</div><div class="stat-label">Hadir Hari Ini</div></div>
    <div class="stat-card"><div class="stat-icon"><i class="fas fa-envelope"></i></div><div class="stat-value">{{ $statsHariIni['izin'] ?? 0 }}</div><div class="stat-label">Izin</div></div>
    <div class="stat-card"><div class="stat-icon"><i class="fas fa-medkit"></i></div><div class="stat-value">{{ $statsHariIni['sakit'] ?? 0 }}</div><div class="stat-label">Sakit</div></div>
    <div class="stat-card"><div class="stat-icon"><i class="fas fa-times-circle"></i></div><div class="stat-value">{{ $statsHariIni['alpha'] ?? 0 }}</div><div class="stat-label">Alpha</div></div>
</div>
<div class="glass-card">
    <div class="card-header"><h3><i class="fas fa-clipboard-check" style="margin-right:8px;color:var(--accent-neon)"></i>Rekap Absensi</h3><a href="{{ route('absensi.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Input Absensi</a></div>
    <div class="card-body">
        <form method="GET" class="filter-bar"><div class="search-box"><i class="fas fa-search"></i><input type="text" name="search" placeholder="Cari siswa..." value="{{ request('search') }}"></div>
        <input type="date" name="tanggal" class="filter-select" value="{{ request('tanggal') }}" onchange="this.form.submit()">
        <select name="status" class="filter-select" onchange="this.form.submit()"><option value="">Semua Status</option>@foreach(['hadir','izin','sakit','alpha'] as $st)<option value="{{ $st }}" {{ request('status')==$st?'selected':'' }}>{{ ucfirst($st) }}</option>@endforeach</select>
        <select name="kelas" class="filter-select" onchange="this.form.submit()"><option value="">Semua Kelas</option>@foreach($kelasList as $k)<option value="{{ $k->id }}" {{ request('kelas')==$k->id?'selected':'' }}>{{ $k->nama_kelas }}</option>@endforeach</select>
        <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-filter"></i></button></form>
        <table class="table-modern"><thead><tr><th>Tanggal</th><th>NIS</th><th>Nama Siswa</th><th>Kelas</th><th>Status</th><th>Keterangan</th><th>Aksi</th></tr></thead><tbody>
        @forelse($absensi as $a)
        <tr><td>{{ $a->tanggal }}</td><td style="font-family:monospace;color:var(--accent-blue)">{{ $a->siswa->nis ?? '-' }}</td><td><strong>{{ $a->siswa->nama_lengkap ?? '-' }}</strong></td><td>{{ $a->siswa->kelas->nama_kelas ?? '-' }}</td>
        <td><span class="badge badge-{{ $a->status }}"><i class="fas fa-{{ $a->status=='hadir'?'check-circle':($a->status=='izin'?'envelope':($a->status=='sakit'?'medkit':'times-circle')) }}"></i> {{ ucfirst($a->status) }}</span></td>
        <td>{{ $a->keterangan ?? '-' }}</td>
        <td><div class="action-btns"><a href="{{ route('absensi.edit', $a) }}" class="btn btn-warning btn-icon btn-sm"><i class="fas fa-edit"></i></a><form action="{{ route('absensi.destroy', $a) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-danger btn-icon btn-sm"><i class="fas fa-trash"></i></button></form></div></td></tr>
        @empty<tr><td colspan="7"><div class="empty-state"><i class="fas fa-clipboard-check"></i><p>Belum ada data absensi</p></div></td></tr>@endforelse
        </tbody></table><div class="pagination-wrapper">{{ $absensi->links() }}</div>
    </div>
</div>
@endsection
