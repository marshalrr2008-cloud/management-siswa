@extends('layouts.app')
@section('title', 'Edit Absensi')
@section('page-title', 'Edit Absensi')
@section('content')
<div class="glass-card" style="max-width:600px">
    <div class="card-header"><h3><i class="fas fa-edit" style="margin-right:8px;color:var(--accent-orange)"></i>Edit Absensi</h3></div>
    <div class="card-body">
        <div class="detail-grid" style="margin-bottom:20px">
            <div class="detail-item"><div class="detail-label">Siswa</div><div class="detail-value">{{ $absensi->siswa->nama_lengkap ?? '-' }}</div></div>
            <div class="detail-item"><div class="detail-label">Tanggal</div><div class="detail-value">{{ $absensi->tanggal }}</div></div>
        </div>
        <form method="POST" action="{{ route('absensi.update', $absensi) }}">@csrf @method('PUT')
            <div class="form-group"><label class="form-label">Status *</label>
                <select name="status" class="form-control" required>@foreach(['hadir','izin','sakit','alpha'] as $st)<option value="{{ $st }}" {{ old('status',$absensi->status)==$st?'selected':'' }}>{{ ucfirst($st) }}</option>@endforeach</select></div>
            <div class="form-group"><label class="form-label">Keterangan</label><textarea name="keterangan" class="form-control">{{ old('keterangan', $absensi->keterangan) }}</textarea></div>
            <div style="display:flex;gap:12px;margin-top:24px"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button><a href="{{ route('absensi.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a></div>
        </form>
    </div>
</div>
@endsection
