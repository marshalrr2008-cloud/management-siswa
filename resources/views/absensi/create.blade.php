@extends('layouts.app')
@section('title', 'Input Absensi')
@section('page-title', 'Input Absensi')
@section('content')
<div class="glass-card">
    <div class="card-header"><h3><i class="fas fa-clipboard-check" style="margin-right:8px;color:var(--accent-neon)"></i>Input Absensi Per Kelas</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('absensi.store') }}" id="formAbsensi">@csrf
            <div class="form-row">
                <div class="form-group"><label class="form-label">Tanggal *</label><input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required></div>
                <div class="form-group"><label class="form-label">Kelas *</label>
                    <select name="kelas_id" class="form-control" required id="selectKelas"><option value="">Pilih Kelas</option>@foreach($kelasList as $k)<option value="{{ $k->id }}" data-siswa='@json($k->siswa)'>{{ $k->nama_kelas }}</option>@endforeach</select></div>
            </div>
            <div id="siswaList"></div>
            <div style="display:flex;gap:12px;margin-top:24px"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Absensi</button><a href="{{ route('absensi.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a></div>
        </form>
    </div>
</div>
@endsection
@section('scripts')
<script>
document.getElementById('selectKelas').addEventListener('change', function() {
    const siswa = JSON.parse(this.selectedOptions[0]?.dataset.siswa || '[]');
    const c = document.getElementById('siswaList');
    if (!siswa.length) { c.innerHTML = '<div class="empty-state"><p>Tidak ada siswa di kelas ini</p></div>'; return; }
    let h = '<table class="table-modern"><thead><tr><th>No</th><th>NIS</th><th>Nama</th><th>Status</th><th>Keterangan</th></tr></thead><tbody>';
    siswa.forEach((s, i) => {
        h += `<tr><td>${i+1}</td><td style="font-family:monospace;color:var(--accent-blue)">${s.nis}</td><td><strong>${s.nama_lengkap}</strong></td>
        <td><input type="hidden" name="absensi[${i}][siswa_id]" value="${s.id}">
        <select name="absensi[${i}][status]" class="filter-select" style="min-width:100px"><option value="hadir">Hadir</option><option value="izin">Izin</option><option value="sakit">Sakit</option><option value="alpha">Alpha</option></select></td>
        <td><input type="text" name="absensi[${i}][keterangan]" class="form-control" style="padding:8px 12px" placeholder="Opsional"></td></tr>`;
    });
    h += '</tbody></table>';
    c.innerHTML = h;
});
</script>
@endsection
