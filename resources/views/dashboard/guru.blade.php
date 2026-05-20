@extends('layouts.app')
@section('title', 'Dashboard Guru')
@section('page-title', 'Dashboard Guru')
@section('page-subtitle', 'Selamat datang, ' . (isset($guru) ? $guru->nama_lengkap : auth()->user()->name))

@section('content')
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-school"></i></div>
        <div class="stat-value">{{ count($kelasWali) }}</div>
        <div class="stat-label">Kelas Wali</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div class="stat-value">{{ $totalSiswaAjar }}</div>
        <div class="stat-label">Total Siswa</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-book"></i></div>
        <div class="stat-value">{{ count($mataPelajaran) }}</div>
        <div class="stat-label">Mata Pelajaran</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
    <div class="glass-card">
        <div class="card-header"><h3><i class="fas fa-school" style="margin-right:8px;color:var(--accent-purple)"></i>Kelas Wali</h3></div>
        <div class="card-body">
            @forelse($kelasWali as $k)
            <div class="activity-item">
                <div class="activity-dot purple"></div>
                <div>
                    <div class="activity-text">{{ $k->nama_kelas }} - {{ $k->jurusan }}</div>
                    <div class="activity-time">{{ $k->siswa->count() }} siswa • {{ $k->tahun_ajaran }}</div>
                </div>
            </div>
            @empty
            <div class="empty-state"><p>Belum ada kelas wali</p></div>
            @endforelse
        </div>
    </div>
    <div class="glass-card">
        <div class="card-header"><h3><i class="fas fa-bullhorn" style="margin-right:8px;color:var(--accent-orange)"></i>Pengumuman</h3></div>
        <div class="card-body">
            <div class="announcement-list">
                @forelse($pengumuman as $p)
                <div class="announcement-item">
                    <div class="announcement-icon">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <div class="announcement-content">
                        <div class="announcement-title">{{ $p->judul }}</div>
                        <div class="announcement-brief">{{ $p->konten }}</div>
                        <div class="announcement-meta">
                            <span><i class="far fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($p->tanggal_publish)->format('d M Y') }}</span>
                            <span><i class="far fa-user"></i> {{ $p->target }}</span>
                        </div>
                    </div>
                </div>
                @empty
                <div class="empty-state">
                    <i class="fas fa-bullhorn"></i>
                    <p>Belum ada pengumuman</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
