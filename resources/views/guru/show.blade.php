@extends('layouts.app')
@section('title', 'Detail Guru')
@section('page-title', 'Detail Guru')
@section('content')
<div class="glass-card" style="max-width:800px">
    <div class="card-header"><h3><i class="fas fa-id-card" style="margin-right:8px;color:var(--accent-purple)"></i>{{ $guru->nama_lengkap }}</h3></div>
    <div class="card-body">
        <div class="detail-grid">
            <div class="detail-item"><div class="detail-label">NIP</div><div class="detail-value" style="font-family:monospace;color:var(--accent-blue)">{{ $guru->nip }}</div></div>
            <div class="detail-item"><div class="detail-label">Jenis Kelamin</div><div class="detail-value"><span class="badge badge-{{ strtolower($guru->jenis_kelamin) }}">{{ $guru->jenis_kelamin=='L'?'Laki-laki':'Perempuan' }}</span></div></div>
            <div class="detail-item"><div class="detail-label">TTL</div><div class="detail-value">{{ $guru->tempat_lahir }}, {{ $guru->tanggal_lahir }}</div></div>
            <div class="detail-item"><div class="detail-label">No Telepon</div><div class="detail-value">{{ $guru->no_telepon ?? '-' }}</div></div>
            <div class="detail-item"><div class="detail-label">Pendidikan</div><div class="detail-value">{{ $guru->pendidikan_terakhir ?? '-' }}</div></div>
        </div>
        <div class="detail-item" style="margin-top:8px"><div class="detail-label">Alamat</div><div class="detail-value">{{ $guru->alamat ?? '-' }}</div></div>

        @if($guru->kelas->count())
        <h4 style="margin-top:24px;margin-bottom:12px;font-size:0.95rem"><i class="fas fa-school" style="margin-right:6px;color:var(--accent-neon)"></i>Wali Kelas</h4>
        @foreach($guru->kelas as $k)
        <span class="badge badge-akademik" style="margin-right:6px;margin-bottom:4px">{{ $k->nama_kelas }} ({{ $k->siswa->count() }} siswa)</span>
        @endforeach
        @endif

        @if($guru->mataPelajaran->count())
        <h4 style="margin-top:24px;margin-bottom:12px;font-size:0.95rem"><i class="fas fa-book" style="margin-right:6px;color:var(--accent-orange)"></i>Mata Pelajaran</h4>
        @foreach($guru->mataPelajaran as $m)
        <span class="badge badge-umum" style="margin-right:6px;margin-bottom:4px">{{ $m->nama }}</span>
        @endforeach
        @endif

        <div style="margin-top:24px;display:flex;gap:8px">
            <a href="{{ route('guru.edit', $guru) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Edit</a>
            <a href="{{ route('guru.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    </div>
</div>
@endsection
