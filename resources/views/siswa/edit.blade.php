@extends('layouts.app')
@section('title', 'Edit Siswa')
@section('page-title', 'Edit Siswa')
@section('page-subtitle', $siswa->nama_lengkap)

@section('content')
<div class="glass-card" style="max-width:800px">
    <div class="card-header"><h3><i class="fas fa-edit" style="margin-right:8px;color:var(--accent-orange)"></i>Edit Data Siswa</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('siswa.update', $siswa) }}">
            @csrf @method('PUT')
            <div class="form-row">
                <div class="form-group"><label class="form-label">NIS *</label><input type="text" name="nis" class="form-control" value="{{ old('nis', $siswa->nis) }}" required></div>
                <div class="form-group"><label class="form-label">NISN</label><input type="text" name="nisn" class="form-control" value="{{ old('nisn', $siswa->nisn) }}"></div>
            </div>
            <div class="form-group"><label class="form-label">Nama Lengkap *</label><input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $siswa->nama_lengkap) }}" required></div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" class="form-control" required>
                        <option value="L" {{ old('jenis_kelamin',$siswa->jenis_kelamin)=='L'?'selected':'' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin',$siswa->jenis_kelamin)=='P'?'selected':'' }}>Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Kelas</label>
                    <select name="kelas_id" class="form-control">
                        <option value="">Pilih Kelas</option>
                        @foreach($kelasList as $k)
                        <option value="{{ $k->id }}" {{ old('kelas_id',$siswa->kelas_id)==$k->id?'selected':'' }}>{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">Tempat Lahir</label><input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $siswa->tempat_lahir) }}"></div>
                <div class="form-group"><label class="form-label">Tanggal Lahir</label><input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $siswa->tanggal_lahir) }}"></div>
            </div>
            <div class="form-group"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control">{{ old('alamat', $siswa->alamat) }}</textarea></div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">No Telepon</label><input type="text" name="no_telepon" class="form-control" value="{{ old('no_telepon', $siswa->no_telepon) }}"></div>
                <div class="form-group"><label class="form-label">Nama Wali</label><input type="text" name="nama_wali" class="form-control" value="{{ old('nama_wali', $siswa->nama_wali) }}"></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">No Telepon Wali</label><input type="text" name="no_telepon_wali" class="form-control" value="{{ old('no_telepon_wali', $siswa->no_telepon_wali) }}"></div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        @foreach(['aktif','tidak_aktif','lulus','pindah'] as $st)
                        <option value="{{ $st }}" {{ old('status',$siswa->status)==$st?'selected':'' }}>{{ ucfirst(str_replace('_',' ',$st)) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div style="display:flex;gap:12px;margin-top:24px">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
