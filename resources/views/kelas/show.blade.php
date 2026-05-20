@extends('layouts.app')
@section('title', 'Detail Kelas')
@section('page-title', 'Detail Kelas')
@section('content')
<div class="glass-card">
    <div class="card-header"><h3><i class="fas fa-school" style="margin-right:8px;color:var(--accent-neon)"></i>{{ $kelas->nama_kelas }} - {{ $kelas->jurusan }}</h3></div>
    <div class="card-body">
        <div class="detail-grid">
            <div class="detail-item"><div class="detail-label">Tingkat</div><div class="detail-value">{{ $kelas->tingkat }}</div></div>
            <div class="detail-item"><div class="detail-label">Tahun Ajaran</div><div class="detail-value">{{ $kelas->tahun_ajaran }}</div></div>
            <div class="detail-item"><div class="detail-label">Wali Kelas</div><div class="detail-value">{{ $kelas->waliKelas->nama_lengkap ?? '-' }}</div></div>
            <div class="detail-item"><div class="detail-label">Jumlah Siswa</div><div class="detail-value"><span class="badge badge-umum">{{ $kelas->siswa->count() }}</span></div></div>
        </div>
        <h4 style="margin-top:24px;margin-bottom:12px"><i class="fas fa-users" style="margin-right:6px;color:var(--accent-blue)"></i>Daftar Siswa</h4>
        <table class="table-modern"><thead><tr><th>NIS</th><th>Nama</th><th>JK</th><th>Status</th></tr></thead><tbody>
        @forelse($kelas->siswa as $s)
        <tr><td style="font-family:monospace;color:var(--accent-blue)">{{ $s->nis }}</td><td>{{ $s->nama_lengkap }}</td><td><span class="badge badge-{{ strtolower($s->jenis_kelamin) }}">{{ $s->jenis_kelamin }}</span></td><td><span class="badge badge-{{ $s->status }}">{{ ucfirst($s->status) }}</span></td></tr>
        @empty<tr><td colspan="4" style="text-align:center;color:var(--text-secondary)">Belum ada siswa</td></tr>@endforelse
        </tbody></table>
        <div style="margin-top:20px"><a href="{{ route('kelas.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a></div>
    </div>
</div>
@endsection
