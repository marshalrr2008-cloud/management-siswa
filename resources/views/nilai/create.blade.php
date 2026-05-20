@extends('layouts.app')
@section('title', 'Input Nilai')
@section('page-title', 'Input Nilai')
@section('content')
<div class="glass-card" style="max-width:700px">
    <div class="card-header"><h3><i class="fas fa-plus" style="margin-right:8px;color:var(--accent-neon)"></i>Input Nilai Baru</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('nilai.store') }}">@csrf
            <div class="form-row">
                <div class="form-group"><label class="form-label">Siswa *</label><select name="siswa_id" class="form-control" required><option value="">Pilih Siswa</option>@foreach($siswaList as $s)<option value="{{ $s->id }}" {{ old('siswa_id')==$s->id?'selected':'' }}>{{ $s->nama_lengkap }} ({{ $s->nis }})</option>@endforeach</select></div>
                <div class="form-group"><label class="form-label">Mata Pelajaran *</label><select name="mata_pelajaran_id" class="form-control" required><option value="">Pilih</option>@foreach($mapelList as $m)<option value="{{ $m->id }}" {{ old('mata_pelajaran_id')==$m->id?'selected':'' }}>{{ $m->nama }}</option>@endforeach</select></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">Semester *</label><select name="semester" class="form-control" required><option value="1" {{ old('semester')=='1'?'selected':'' }}>Semester 1</option><option value="2" {{ old('semester')=='2'?'selected':'' }}>Semester 2</option></select></div>
                <div class="form-group"><label class="form-label">Tahun Ajaran *</label><input type="text" name="tahun_ajaran" class="form-control" value="{{ old('tahun_ajaran', '2025/2026') }}" required></div>
            </div>
            <div class="form-row" style="grid-template-columns:1fr 1fr 1fr">
                <div class="form-group"><label class="form-label">Tugas (30%)</label><input type="number" name="tugas" class="form-control" value="{{ old('tugas', 0) }}" min="0" max="100" step="0.01"></div>
                <div class="form-group"><label class="form-label">UTS (30%)</label><input type="number" name="uts" class="form-control" value="{{ old('uts', 0) }}" min="0" max="100" step="0.01"></div>
                <div class="form-group"><label class="form-label">UAS (40%)</label><input type="number" name="uas" class="form-control" value="{{ old('uas', 0) }}" min="0" max="100" step="0.01"></div>
            </div>
            <div style="display:flex;gap:12px;margin-top:24px"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button><a href="{{ route('nilai.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a></div>
        </form>
    </div>
</div>
@endsection
