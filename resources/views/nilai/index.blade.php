@extends('layouts.app')
@section('title', 'Data Nilai')
@section('page-title', 'Data Nilai')
@section('page-subtitle', 'Rapor Digital Siswa')
@section('content')
<div class="glass-card">
    <div class="card-header"><h3><i class="fas fa-chart-line" style="margin-right:8px;color:var(--accent-purple)"></i>Daftar Nilai</h3><a href="{{ route('nilai.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Input Nilai</a></div>
    <div class="card-body">
        <form method="GET" class="filter-bar"><div class="search-box"><i class="fas fa-search"></i><input type="text" name="search" placeholder="Cari siswa..." value="{{ request('search') }}"></div>
        <select name="mata_pelajaran" class="filter-select" onchange="this.form.submit()"><option value="">Semua Mapel</option>@foreach($mapelList as $m)<option value="{{ $m->id }}" {{ request('mata_pelajaran')==$m->id?'selected':'' }}>{{ $m->nama }}</option>@endforeach</select>
        <select name="semester" class="filter-select" onchange="this.form.submit()"><option value="">Semua Semester</option><option value="1" {{ request('semester')=='1'?'selected':'' }}>Semester 1</option><option value="2" {{ request('semester')=='2'?'selected':'' }}>Semester 2</option></select>
        <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-filter"></i></button></form>
        <table class="table-modern"><thead><tr><th>Siswa</th><th>Kelas</th><th>Mata Pelajaran</th><th>Tugas</th><th>UTS</th><th>UAS</th><th>Akhir</th><th>Predikat</th><th>Aksi</th></tr></thead><tbody>
        @forelse($nilai as $n)
        <tr><td><strong>{{ $n->siswa->nama_lengkap ?? '-' }}</strong><br><small style="color:var(--text-secondary)">{{ $n->siswa->nis ?? '' }}</small></td><td>{{ $n->siswa->kelas->nama_kelas ?? '-' }}</td><td>{{ $n->mataPelajaran->nama ?? '-' }}</td><td>{{ $n->tugas }}</td><td>{{ $n->uts }}</td><td>{{ $n->uas }}</td><td><strong style="font-size:1.1rem">{{ $n->nilai_akhir }}</strong></td><td><span class="predikat-{{ strtolower($n->predikat) }}" style="font-size:1.2rem">{{ $n->predikat }}</span></td>
        <td><div class="action-btns"><a href="{{ route('nilai.edit', $n) }}" class="btn btn-warning btn-icon btn-sm"><i class="fas fa-edit"></i></a><form action="{{ route('nilai.destroy', $n) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-danger btn-icon btn-sm"><i class="fas fa-trash"></i></button></form></div></td></tr>
        @empty<tr><td colspan="9"><div class="empty-state"><i class="fas fa-chart-line"></i><p>Belum ada data nilai</p></div></td></tr>@endforelse
        </tbody></table><div class="pagination-wrapper">{{ $nilai->links() }}</div>
    </div>
</div>
@endsection
