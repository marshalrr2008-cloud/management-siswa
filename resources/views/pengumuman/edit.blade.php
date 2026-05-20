@extends('layouts.app')
@section('title', 'Edit Pengumuman')
@section('page-title', 'Edit Pengumuman')
@section('content')
<div class="glass-card" style="max-width:700px">
    <div class="card-header"><h3><i class="fas fa-edit" style="margin-right:8px;color:var(--accent-orange)"></i>Edit Pengumuman</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('pengumuman.update', $pengumuman) }}">@csrf @method('PUT')
            <div class="form-group"><label class="form-label">Judul *</label><input type="text" name="judul" class="form-control" value="{{ old('judul', $pengumuman->judul) }}" required></div>
            <div class="form-group"><label class="form-label">Konten *</label><textarea name="konten" class="form-control" rows="6" required>{{ old('konten', $pengumuman->konten) }}</textarea></div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">Kategori *</label><select name="kategori" class="form-control" required>@foreach(['umum','akademik','kegiatan','penting'] as $k)<option value="{{ $k }}" {{ old('kategori',$pengumuman->kategori)==$k?'selected':'' }}>{{ ucfirst($k) }}</option>@endforeach</select></div>
                <div class="form-group"><label class="form-label">Target *</label><select name="target" class="form-control" required>@foreach(['semua','guru','siswa'] as $t)<option value="{{ $t }}" {{ old('target',$pengumuman->target)==$t?'selected':'' }}>{{ ucfirst($t) }}</option>@endforeach</select></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">Tanggal Publish *</label><input type="date" name="tanggal_publish" class="form-control" value="{{ old('tanggal_publish', $pengumuman->tanggal_publish) }}" required></div>
                <div class="form-group"><label class="form-label">Status</label><div style="padding-top:8px"><input type="checkbox" name="is_active" id="is_active" value="1" {{ $pengumuman->is_active?'checked':'' }} style="accent-color:var(--accent-purple)"><label for="is_active" style="font-size:0.9rem;margin-left:6px;cursor:pointer">Aktif</label></div></div>
            </div>
            <div style="display:flex;gap:12px;margin-top:24px"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button><a href="{{ route('pengumuman.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a></div>
        </form>
    </div>
</div>
@endsection
