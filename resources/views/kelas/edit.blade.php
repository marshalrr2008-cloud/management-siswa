@extends('layouts.app')
@section('title', 'Edit Kelas')
@section('page-title', 'Edit Kelas')
@section('content')
<div class="glass-card" style="max-width:600px">
    <div class="card-header"><h3><i class="fas fa-edit" style="margin-right:8px;color:var(--accent-orange)"></i>Edit Kelas</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('kelas.update', $kelas) }}">@csrf @method('PUT')
            <div class="form-group"><label class="form-label">Nama Kelas *</label><input type="text" name="nama_kelas" class="form-control" value="{{ old('nama_kelas', $kelas->nama_kelas) }}" required></div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">Tingkat *</label><select name="tingkat" class="form-control" required>@foreach(['10','11','12'] as $t)<option value="{{ $t }}" {{ old('tingkat',$kelas->tingkat)==$t?'selected':'' }}>{{ $t }}</option>@endforeach</select></div>
                <div class="form-group"><label class="form-label">Jurusan</label><input type="text" name="jurusan" class="form-control" value="{{ old('jurusan', $kelas->jurusan) }}"></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">Tahun Ajaran *</label><input type="text" name="tahun_ajaran" class="form-control" value="{{ old('tahun_ajaran', $kelas->tahun_ajaran) }}" required></div>
                <div class="form-group"><label class="form-label">Wali Kelas</label><select name="wali_kelas_id" class="form-control"><option value="">Pilih</option>@foreach($guruList as $g)<option value="{{ $g->id }}" {{ old('wali_kelas_id',$kelas->wali_kelas_id)==$g->id?'selected':'' }}>{{ $g->nama_lengkap }}</option>@endforeach</select></div>
            </div>
            <div style="display:flex;gap:12px;margin-top:24px"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button><a href="{{ route('kelas.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a></div>
        </form>
    </div>
</div>
@endsection
