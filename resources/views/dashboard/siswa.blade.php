@extends('layouts.app')
@section('title', 'Dashboard Siswa')
@section('page-title', 'Dashboard Siswa')
@section('page-subtitle', 'Selamat datang, ' . (isset($siswa) ? $siswa->nama_lengkap : auth()->user()->name))

@section('content')
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-school"></i></div>
        <div class="stat-value">{{ $siswa->kelas->nama_kelas ?? '-' }}</div>
        <div class="stat-label">Kelas</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-chart-line"></i></div>
        <div class="stat-value">{{ number_format($rataRata, 1) }}</div>
        <div class="stat-label">Rata-rata Nilai</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-clipboard-check"></i></div>
        <div class="stat-value">{{ $absensi['hadir'] ?? 0 }}</div>
        <div class="stat-label">Hari Hadir</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
    <div class="glass-card">
        <div class="card-header"><h3><i class="fas fa-chart-line" style="margin-right:8px;color:var(--accent-purple)"></i>Nilai Saya</h3></div>
        <div class="card-body">
            <table class="table-modern">
                <thead><tr><th>Mata Pelajaran</th><th>Nilai Akhir</th><th>Predikat</th></tr></thead>
                <tbody>
                @forelse($nilai as $n)
                <tr>
                    <td>{{ $n->mataPelajaran->nama ?? '-' }}</td>
                    <td>{{ $n->nilai_akhir }}</td>
                    <td><span class="predikat-{{ strtolower($n->predikat) }}">{{ $n->predikat }}</span></td>
                </tr>
                @empty
                <tr><td colspan="3" style="text-align:center;color:var(--text-secondary)">Belum ada data nilai</td></tr>
                @endforelse
                </tbody>
            </table>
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
