@extends('layouts.app')
@section('title', 'Detail Mapel')
@section('page-title', 'Detail Mata Pelajaran')
@section('content')
<div class="glass-card" style="max-width:600px">
    <div class="card-header"><h3><i class="fas fa-book" style="margin-right:8px;color:var(--accent-orange)"></i>{{ $mapel->nama }}</h3></div>
    <div class="card-body">
        <div class="detail-grid">
            <div class="detail-item"><div class="detail-label">Kode</div><div class="detail-value" style="font-family:monospace;color:var(--accent-purple);font-weight:700">{{ $mapel->kode }}</div></div>
            <div class="detail-item"><div class="detail-label">KKM</div><div class="detail-value"><span class="badge badge-umum">{{ $mapel->kkm }}</span></div></div>
            <div class="detail-item"><div class="detail-label">Guru Pengampu</div><div class="detail-value">{{ $mapel->guru->nama_lengkap ?? '-' }}</div></div>
        </div>
        <div style="margin-top:24px"><a href="{{ route('mapel.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a></div>
    </div>
</div>
@endsection
