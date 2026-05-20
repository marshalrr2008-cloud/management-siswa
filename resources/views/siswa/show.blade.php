@extends('layouts.app')
@section('title', 'Detail Siswa')
@section('page-title', 'Detail Siswa')
@section('page-subtitle', $siswa->nama_lengkap)

@section('content')
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
    <div class="glass-card">
        <div class="card-header"><h3><i class="fas fa-id-card" style="margin-right:8px;color:var(--accent-purple)"></i>Informasi Siswa</h3></div>
        <div class="card-body">
            <div class="detail-grid">
                <div class="detail-item"><div class="detail-label">NIS</div><div class="detail-value" style="color:var(--accent-blue);font-family:monospace">{{ $siswa->nis }}</div></div>
                <div class="detail-item"><div class="detail-label">NISN</div><div class="detail-value">{{ $siswa->nisn ?? '-' }}</div></div>
                <div class="detail-item"><div class="detail-label">Nama Lengkap</div><div class="detail-value">{{ $siswa->nama_lengkap }}</div></div>
                <div class="detail-item"><div class="detail-label">Jenis Kelamin</div><div class="detail-value"><span class="badge badge-{{ strtolower($siswa->jenis_kelamin) }}">{{ $siswa->jenis_kelamin=='L'?'Laki-laki':'Perempuan' }}</span></div></div>
                <div class="detail-item"><div class="detail-label">Kelas</div><div class="detail-value">{{ $siswa->kelas->nama_kelas ?? '-' }}</div></div>
                <div class="detail-item"><div class="detail-label">Status</div><div class="detail-value"><span class="badge badge-{{ $siswa->status }}">{{ ucfirst($siswa->status) }}</span></div></div>
                <div class="detail-item"><div class="detail-label">Tempat, Tanggal Lahir</div><div class="detail-value">{{ $siswa->tempat_lahir }}, {{ $siswa->tanggal_lahir }}</div></div>
                <div class="detail-item"><div class="detail-label">No Telepon</div><div class="detail-value">{{ $siswa->no_telepon ?? '-' }}</div></div>
            </div>
            <div class="detail-item" style="margin-top:8px"><div class="detail-label">Alamat</div><div class="detail-value">{{ $siswa->alamat ?? '-' }}</div></div>
            <div class="detail-grid" style="margin-top:8px">
                <div class="detail-item"><div class="detail-label">Nama Wali</div><div class="detail-value">{{ $siswa->nama_wali ?? '-' }}</div></div>
                <div class="detail-item"><div class="detail-label">No Telepon Wali</div><div class="detail-value">{{ $siswa->no_telepon_wali ?? '-' }}</div></div>
            </div>
            <div style="margin-top:20px;display:flex;gap:8px">
                <a href="{{ route('siswa.edit', $siswa) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Edit</a>
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
            </div>
        </div>
    </div>
    <div>
        <div class="glass-card" style="margin-bottom:20px">
            <div class="card-header"><h3><i class="fas fa-chart-line" style="margin-right:8px;color:var(--accent-neon)"></i>Nilai</h3></div>
            <div class="card-body">
                <table class="table-modern">
                    <thead><tr><th>Mapel</th><th>Tugas</th><th>UTS</th><th>UAS</th><th>Akhir</th><th>Predikat</th></tr></thead>
                    <tbody>
                    @forelse($siswa->nilai as $n)
                    <tr>
                        <td>{{ $n->mataPelajaran->nama ?? '-' }}</td>
                        <td>{{ $n->tugas }}</td><td>{{ $n->uts }}</td><td>{{ $n->uas }}</td>
                        <td><strong>{{ $n->nilai_akhir }}</strong></td>
                        <td><span class="predikat-{{ strtolower($n->predikat) }}">{{ $n->predikat }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--text-secondary)">Belum ada nilai</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
