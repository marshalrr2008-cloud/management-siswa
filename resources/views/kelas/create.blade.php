@extends('layouts.app')
@section('title', 'Tambah Kelas')
@section('page-title', 'Tambah Kelas')
@section('content')
<div class="glass-card" style="max-width:600px">
    <div class="card-header"><h3><i class="fas fa-plus" style="margin-right:8px;color:var(--accent-neon)"></i>Form Kelas Baru</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('kelas.store') }}">@csrf
            <div class="form-group"><label class="form-label">Nama Kelas *</label><input type="text" name="nama_kelas" class="form-control" value="{{ old('nama_kelas') }}" required placeholder="Contoh: X-A"></div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">Tingkat *</label><select name="tingkat" class="form-control" required><option value="">Pilih</option>@foreach(['10','11','12'] as $t)<option value="{{ $t }}" {{ old('tingkat')==$t?'selected':'' }}>{{ $t }}</option>@endforeach</select></div>
                <div class="form-group"><label class="form-label">Jurusan</label><input type="text" name="jurusan" class="form-control" value="{{ old('jurusan') }}" placeholder="IPA/IPS"></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">Tahun Ajaran *</label><input type="text" name="tahun_ajaran" class="form-control" value="{{ old('tahun_ajaran', '2025/2026') }}" required></div>
                <div class="form-group"><label class="form-label">Wali Kelas</label><select name="wali_kelas_id" class="form-control"><option value="">Pilih</option>@foreach($guruList as $g)<option value="{{ $g->id }}" {{ old('wali_kelas_id')==$g->id?'selected':'' }}>{{ $g->nama_lengkap }}</option>@endforeach</select></div>
            </div>
            <div style="display:flex;gap:12px;margin-top:24px"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button><a href="{{ route('kelas.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a></div>
        </form>
    </div>
</div>
@endsection
