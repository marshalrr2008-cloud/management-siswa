@extends('layouts.app')
@section('title', 'Detail Pengumuman')
@section('page-title', 'Detail Pengumuman')
@section('content')
<div class="glass-card" style="max-width:700px">
    <div class="card-header"><h3><i class="fas fa-bullhorn" style="margin-right:8px;color:var(--accent-orange)"></i>{{ $pengumuman->judul }}</h3></div>
    <div class="card-body">
        <div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap">
            <span class="badge badge-{{ $pengumuman->kategori }}">{{ ucfirst($pengumuman->kategori) }}</span>
            <span class="badge badge-umum"><i class="fas fa-users"></i> {{ ucfirst($pengumuman->target) }}</span>
            <span class="badge badge-{{ $pengumuman->is_active?'aktif':'alpha' }}">{{ $pengumuman->is_active?'Aktif':'Non-aktif' }}</span>
        </div>
        <div style="line-height:1.8;color:var(--text-primary);margin-bottom:20px">{!! nl2br(e($pengumuman->konten)) !!}</div>
        <div style="font-size:0.8rem;color:var(--text-secondary);border-top:1px solid rgba(255,255,255,0.06);padding-top:16px">
            <i class="fas fa-user"></i> {{ $pengumuman->author->name ?? '-' }} &bull;
            <i class="fas fa-calendar"></i> {{ $pengumuman->tanggal_publish }}
        </div>
        <div style="margin-top:20px;display:flex;gap:8px">
            <a href="{{ route('pengumuman.edit', $pengumuman) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Edit</a>
            <a href="{{ route('pengumuman.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    </div>
</div>
@endsection
