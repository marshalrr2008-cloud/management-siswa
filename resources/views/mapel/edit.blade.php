@extends('layouts.app')
@section('title', 'Edit Mapel')
@section('page-title', 'Edit Mata Pelajaran')
@section('content')
<div class="glass-card" style="max-width:600px">
    <div class="card-header"><h3><i class="fas fa-edit" style="margin-right:8px;color:var(--accent-orange)"></i>Edit Mata Pelajaran</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('mapel.update', $mapel) }}">@csrf @method('PUT')
            <div class="form-row"><div class="form-group"><label class="form-label">Kode *</label><input type="text" name="kode" class="form-control" value="{{ old('kode', $mapel->kode) }}" required></div>
            <div class="form-group"><label class="form-label">Nama *</label><input type="text" name="nama" class="form-control" value="{{ old('nama', $mapel->nama) }}" required></div></div>
            <div class="form-row"><div class="form-group"><label class="form-label">Guru Pengampu</label><select name="guru_id" class="form-control"><option value="">Pilih</option>@foreach($guruList as $g)<option value="{{ $g->id }}" {{ old('guru_id',$mapel->guru_id)==$g->id?'selected':'' }}>{{ $g->nama_lengkap }}</option>@endforeach</select></div>
            <div class="form-group"><label class="form-label">KKM *</label><input type="number" name="kkm" class="form-control" value="{{ old('kkm', $mapel->kkm) }}" min="0" max="100" required></div></div>
            <div style="display:flex;gap:12px;margin-top:24px"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button><a href="{{ route('mapel.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a></div>
        </form>
    </div>
</div>
@endsection
