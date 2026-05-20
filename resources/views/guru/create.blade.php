@extends('layouts.app')
@section('title', 'Tambah Guru')
@section('page-title', 'Tambah Guru')
@section('content')
<div class="glass-card" style="max-width:800px">
    <div class="card-header"><h3><i class="fas fa-user-plus" style="margin-right:8px;color:var(--accent-neon)"></i>Form Tambah Guru</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('guru.store') }}">
            @csrf
            <div class="form-row">
                <div class="form-group"><label class="form-label">NIP *</label><input type="text" name="nip" class="form-control" value="{{ old('nip') }}" required></div>
                <div class="form-group"><label class="form-label">Nama Lengkap *</label><input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap') }}" required></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
                <div class="form-group"><label class="form-label">Password *</label><input type="password" name="password" class="form-control" required></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" class="form-control" required><option value="">Pilih</option><option value="L" {{ old('jenis_kelamin')=='L'?'selected':'' }}>Laki-laki</option><option value="P" {{ old('jenis_kelamin')=='P'?'selected':'' }}>Perempuan</option></select></div>
                <div class="form-group"><label class="form-label">Pendidikan Terakhir</label><input type="text" name="pendidikan_terakhir" class="form-control" value="{{ old('pendidikan_terakhir') }}"></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">Tempat Lahir</label><input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir') }}"></div>
                <div class="form-group"><label class="form-label">Tanggal Lahir</label><input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir') }}"></div>
            </div>
            <div class="form-group"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control">{{ old('alamat') }}</textarea></div>
            <div class="form-group"><label class="form-label">No Telepon</label><input type="text" name="no_telepon" class="form-control" value="{{ old('no_telepon') }}"></div>
            <div style="display:flex;gap:12px;margin-top:24px">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <a href="{{ route('guru.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
