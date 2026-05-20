@extends('layouts.app')
@section('title', 'Edit Guru')
@section('page-title', 'Edit Guru')
@section('content')
<div class="glass-card" style="max-width:800px">
    <div class="card-header"><h3><i class="fas fa-edit" style="margin-right:8px;color:var(--accent-orange)"></i>Edit Data Guru</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('guru.update', $guru) }}">
            @csrf @method('PUT')
            <div class="form-row">
                <div class="form-group"><label class="form-label">NIP *</label><input type="text" name="nip" class="form-control" value="{{ old('nip', $guru->nip) }}" required></div>
                <div class="form-group"><label class="form-label">Nama Lengkap *</label><input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $guru->nama_lengkap) }}" required></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" class="form-control" required><option value="L" {{ old('jenis_kelamin',$guru->jenis_kelamin)=='L'?'selected':'' }}>Laki-laki</option><option value="P" {{ old('jenis_kelamin',$guru->jenis_kelamin)=='P'?'selected':'' }}>Perempuan</option></select></div>
                <div class="form-group"><label class="form-label">Pendidikan Terakhir</label><input type="text" name="pendidikan_terakhir" class="form-control" value="{{ old('pendidikan_terakhir', $guru->pendidikan_terakhir) }}"></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">Tempat Lahir</label><input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $guru->tempat_lahir) }}"></div>
                <div class="form-group"><label class="form-label">Tanggal Lahir</label><input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $guru->tanggal_lahir) }}"></div>
            </div>
            <div class="form-group"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control">{{ old('alamat', $guru->alamat) }}</textarea></div>
            <div class="form-group"><label class="form-label">No Telepon</label><input type="text" name="no_telepon" class="form-control" value="{{ old('no_telepon', $guru->no_telepon) }}"></div>
            <div style="display:flex;gap:12px;margin-top:24px">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
                <a href="{{ route('guru.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
