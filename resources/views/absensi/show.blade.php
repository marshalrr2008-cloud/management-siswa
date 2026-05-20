@extends('layouts.app')
@section('title', 'Detail Absensi')
@section('page-title', 'Detail Absensi')
@section('content')
<div class="glass-card" style="max-width:600px">
    <div class="card-header"><h3><i class="fas fa-clipboard-check" style="margin-right:8px;color:var(--accent-neon)"></i>Detail Absensi</h3></div>
    <div class="card-body">
        <div class="detail-grid">
            <div class="detail-item"><div class="detail-label">Siswa</div><div class="detail-value">{{ $absensi->siswa->nama_lengkap ?? '-' }}</div></div>
            <div class="detail-item"><div class="detail-label">NIS</div><div class="detail-value" style="font-family:monospace;color:var(--accent-blue)">{{ $absensi->siswa->nis ?? '-' }}</div></div>
            <div class="detail-item"><div class="detail-label">Kelas</div><div class="detail-value">{{ $absensi->siswa->kelas->nama_kelas ?? '-' }}</div></div>
            <div class="detail-item"><div class="detail-label">Tanggal</div><div class="detail-value">{{ $absensi->tanggal }}</div></div>
            <div class="detail-item"><div class="detail-label">Status</div><div class="detail-value"><span class="badge badge-{{ $absensi->status }}">{{ ucfirst($absensi->status) }}</span></div></div>
            <div class="detail-item"><div class="detail-label">Keterangan</div><div class="detail-value">{{ $absensi->keterangan ?? '-' }}</div></div>
        </div>
        <div style="margin-top:24px"><a href="{{ route('absensi.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a></div>
    </div>
</div>
@endsection
