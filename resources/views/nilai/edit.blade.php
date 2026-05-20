@extends('layouts.app')
@section('title', 'Edit Nilai')
@section('page-title', 'Edit Nilai')
@section('content')
<div class="glass-card" style="max-width:700px">
    <div class="card-header"><h3><i class="fas fa-edit" style="margin-right:8px;color:var(--accent-orange)"></i>Edit Nilai - {{ $nilai->siswa->nama_lengkap ?? '' }}</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('nilai.update', $nilai) }}">@csrf @method('PUT')
            <div class="form-row">
                <div class="form-group"><label class="form-label">Siswa</label><input type="text" class="form-control" value="{{ $nilai->siswa->nama_lengkap ?? '-' }}" disabled></div>
                <div class="form-group"><label class="form-label">Mata Pelajaran</label><input type="text" class="form-control" value="{{ $nilai->mataPelajaran->nama ?? '-' }}" disabled></div>
            </div>
            <div class="form-row" style="grid-template-columns:1fr 1fr 1fr">
                <div class="form-group"><label class="form-label">Tugas (30%)</label><input type="number" name="tugas" class="form-control" value="{{ old('tugas', $nilai->tugas) }}" min="0" max="100" step="0.01"></div>
                <div class="form-group"><label class="form-label">UTS (30%)</label><input type="number" name="uts" class="form-control" value="{{ old('uts', $nilai->uts) }}" min="0" max="100" step="0.01"></div>
                <div class="form-group"><label class="form-label">UAS (40%)</label><input type="number" name="uas" class="form-control" value="{{ old('uas', $nilai->uas) }}" min="0" max="100" step="0.01"></div>
            </div>
            <div style="display:flex;gap:12px;margin-top:24px"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button><a href="{{ route('nilai.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a></div>
        </form>
    </div>
</div>
@endsection
