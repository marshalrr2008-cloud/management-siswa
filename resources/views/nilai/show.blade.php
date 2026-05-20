@extends('layouts.app')
@section('title', 'Detail Nilai')
@section('page-title', 'Detail Nilai')
@section('content')
<div class="glass-card" style="max-width:600px">
    <div class="card-header"><h3><i class="fas fa-chart-line" style="margin-right:8px;color:var(--accent-purple)"></i>Detail Nilai</h3></div>
    <div class="card-body">
        <div class="detail-grid">
            <div class="detail-item"><div class="detail-label">Siswa</div><div class="detail-value">{{ $nilai->siswa->nama_lengkap ?? '-' }}</div></div>
            <div class="detail-item"><div class="detail-label">Mata Pelajaran</div><div class="detail-value">{{ $nilai->mataPelajaran->nama ?? '-' }}</div></div>
            <div class="detail-item"><div class="detail-label">Semester</div><div class="detail-value">{{ $nilai->semester }}</div></div>
            <div class="detail-item"><div class="detail-label">Tahun Ajaran</div><div class="detail-value">{{ $nilai->tahun_ajaran }}</div></div>
            <div class="detail-item"><div class="detail-label">Tugas</div><div class="detail-value">{{ $nilai->tugas }}</div></div>
            <div class="detail-item"><div class="detail-label">UTS</div><div class="detail-value">{{ $nilai->uts }}</div></div>
            <div class="detail-item"><div class="detail-label">UAS</div><div class="detail-value">{{ $nilai->uas }}</div></div>
            <div class="detail-item"><div class="detail-label">Nilai Akhir</div><div class="detail-value" style="font-size:1.5rem;font-weight:800">{{ $nilai->nilai_akhir }}</div></div>
        </div>
        <div style="text-align:center;margin-top:24px"><span class="predikat-{{ strtolower($nilai->predikat) }}" style="font-size:3rem">{{ $nilai->predikat }}</span></div>
        <div style="margin-top:24px"><a href="{{ route('nilai.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a></div>
    </div>
</div>
@endsection
