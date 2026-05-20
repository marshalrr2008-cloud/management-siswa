@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Selamat datang, ' . auth()->user()->name)

@section('content')
{{-- STAT CARDS --}}
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-user-graduate"></i></div>
        <div class="stat-value">{{ $totalSiswa }}</div>
        <div class="stat-label">Total Siswa</div>
        <div class="stat-change up"><i class="fas fa-arrow-up"></i> {{ $siswaAktif }} aktif</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-chalkboard-teacher"></i></div>
        <div class="stat-value">{{ $totalGuru }}</div>
        <div class="stat-label">Total Guru</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-school"></i></div>
        <div class="stat-value">{{ $totalKelas }}</div>
        <div class="stat-label">Total Kelas</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-chart-line"></i></div>
        <div class="stat-value">{{ number_format($rataRataNilai, 1) }}</div>
        <div class="stat-label">Rata-rata Nilai</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px">
    {{-- CHART DISTRIBUSI SISWA --}}
    <div class="glass-card">
        <div class="card-header"><h3><i class="fas fa-chart-bar" style="margin-right:8px;color:var(--accent-purple)"></i>Distribusi Siswa</h3></div>
        <div class="card-body"><div class="chart-container"><canvas id="chartDistribusi"></canvas></div></div>
    </div>
    {{-- CHART ABSENSI --}}
    <div class="glass-card">
        <div class="card-header"><h3><i class="fas fa-chart-doughnut" style="margin-right:8px;color:var(--accent-neon)"></i>Absensi Hari Ini</h3></div>
        <div class="card-body"><div class="chart-container"><canvas id="chartAbsensi"></canvas></div></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
    {{-- SISWA TERBARU --}}
    <div class="glass-card">
        <div class="card-header"><h3><i class="fas fa-user-plus" style="margin-right:8px;color:var(--accent-blue)"></i>Siswa Terbaru</h3></div>
        <div class="card-body">
            @forelse($siswaTerbaru as $s)
            <div class="activity-item">
                <div class="activity-dot {{ ['purple','blue','green','pink'][($loop->index)%4] }}"></div>
                <div>
                    <div class="activity-text">{{ $s->nama_lengkap }}</div>
                    <div class="activity-time">{{ $s->nis }} • {{ $s->kelas->nama_kelas ?? '-' }}</div>
                </div>
            </div>
            @empty
            <div class="empty-state"><p>Belum ada data siswa</p></div>
            @endforelse
        </div>
    </div>
    {{-- PENGUMUMAN --}}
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
                            <span class="badge badge-{{ $p->kategori }}">{{ $p->kategori }}</span>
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

@section('scripts')
<script>
const distribusiData = @json($distribusiKelas);
new Chart(document.getElementById('chartDistribusi'), {
    type: 'bar',
    data: {
        labels: distribusiData.map(d => d.nama_kelas),
        datasets: [{
            label: 'Jumlah Siswa',
            data: distribusiData.map(d => d.total),
            backgroundColor: ['rgba(124,58,237,0.7)','rgba(59,130,246,0.7)','rgba(6,214,160,0.7)','rgba(236,72,153,0.7)','rgba(245,158,11,0.7)','rgba(239,68,68,0.7)'],
            borderRadius: 8, borderSkipped: false,
        }]
    },
    options: {
        responsive:true, maintainAspectRatio:false,
        plugins:{legend:{display:false}},
        scales:{
            x:{grid:{color:'rgba(255,255,255,0.04)'},ticks:{color:'#a0a0b8'}},
            y:{grid:{color:'rgba(255,255,255,0.04)'},ticks:{color:'#a0a0b8'}}
        }
    }
});

const absensi = @json($absensiHariIni);
new Chart(document.getElementById('chartAbsensi'), {
    type: 'doughnut',
    data: {
        labels: ['Hadir','Izin','Sakit','Alpha'],
        datasets: [{
            data: [absensi.hadir||0, absensi.izin||0, absensi.sakit||0, absensi.alpha||0],
            backgroundColor: ['rgba(6,214,160,0.8)','rgba(59,130,246,0.8)','rgba(245,158,11,0.8)','rgba(239,68,68,0.8)'],
            borderWidth: 0, spacing: 4, borderRadius: 4,
        }]
    },
    options: {
        responsive:true, maintainAspectRatio:false, cutout:'65%',
        plugins:{legend:{position:'bottom',labels:{color:'#a0a0b8',padding:16,usePointStyle:true}}}
    }
});
</script>
@endsection
