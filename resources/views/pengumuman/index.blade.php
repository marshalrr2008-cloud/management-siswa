@extends('layouts.app')
@section('title', 'Pengumuman')
@section('page-title', 'Pengumuman')
@section('page-subtitle', 'Kelola pengumuman sekolah')
@section('content')
<div class="glass-card">
    <div class="card-header"><h3><i class="fas fa-bullhorn" style="margin-right:8px;color:var(--accent-orange)"></i>Daftar Pengumuman</h3><a href="{{ route('pengumuman.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Buat</a></div>
    <div class="card-body">
        <form method="GET" class="filter-bar"><div class="search-box"><i class="fas fa-search"></i><input type="text" name="search" placeholder="Cari..." value="{{ request('search') }}"></div>
        <select name="kategori" class="filter-select" onchange="this.form.submit()"><option value="">Semua Kategori</option>@foreach(['umum','akademik','kegiatan','penting'] as $k)<option value="{{ $k }}" {{ request('kategori')==$k?'selected':'' }}>{{ ucfirst($k) }}</option>@endforeach</select>
        <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-filter"></i></button></form>
        <div class="announcement-list">
            @forelse($pengumuman as $p)
            <div class="announcement-item">
                <div class="announcement-icon">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <div class="announcement-content">
                    <div style="display:flex;justify-content:space-between;align-items:start">
                        <div style="flex:1;min-width:0">
                            <div class="announcement-title">{{ $p->judul }}</div>
                            <div class="announcement-brief">{{ $p->konten }}</div>
                            <div class="announcement-meta">
                                <span class="badge badge-{{ $p->kategori }}">{{ ucfirst($p->kategori) }}</span>
                                <span><i class="far fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($p->tanggal_publish)->format('d M Y') }}</span>
                                <span><i class="far fa-user"></i> {{ ucfirst($p->target) }}</span>
                            </div>
                        </div>
                        <div class="action-btns" style="margin-left:12px">
                            <a href="{{ route('pengumuman.show', $p) }}" class="btn btn-secondary btn-icon btn-sm"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('pengumuman.edit', $p) }}" class="btn btn-warning btn-icon btn-sm"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('pengumuman.destroy', $p) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-danger btn-icon btn-sm"><i class="fas fa-trash"></i></button></form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="empty-state"><i class="fas fa-bullhorn"></i><p>Belum ada pengumuman</p></div>
            @endforelse
        </div>
        <div class="pagination-wrapper">{{ $pengumuman->links() }}</div>
    </div>
</div>
@endsection
