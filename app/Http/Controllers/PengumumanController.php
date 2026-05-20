<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\Request;
use App\Events\RealtimeNotification;

class PengumumanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengumuman::with('author');

        if ($request->filled('search')) {
            $query->where('judul', 'like', "%{$request->search}%");
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $pengumuman = $query->orderBy('tanggal_publish', 'desc')->paginate(10)->withQueryString();
        return view('pengumuman.index', compact('pengumuman'));
    }

    public function create()
    {
        return view('pengumuman.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'konten' => 'required',
            'kategori' => 'required|in:umum,akademik,kegiatan,penting',
            'target' => 'required|in:semua,guru,siswa',
            'tanggal_publish' => 'required|date',
        ]);

        $pengumuman = Pengumuman::create([
            'judul' => $request->judul,
            'konten' => $request->konten,
            'kategori' => $request->kategori,
            'target' => $request->target,
            'author_id' => auth()->id(),
            'is_active' => $request->boolean('is_active', true),
            'tanggal_publish' => $request->tanggal_publish,
        ]);

        try {
            event(new RealtimeNotification("Pengumuman baru: {$pengumuman->judul}", 'pengumuman', $pengumuman->toArray()));
        } catch (\Exception $e) {
            // Abaikan jika Pusher belum dikonfigurasi
        }

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil dibuat.');
    }

    public function show(Pengumuman $pengumuman)
    {
        return view('pengumuman.show', compact('pengumuman'));
    }

    public function edit(Pengumuman $pengumuman)
    {
        return view('pengumuman.edit', compact('pengumuman'));
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'konten' => 'required',
            'kategori' => 'required|in:umum,akademik,kegiatan,penting',
            'target' => 'required|in:semua,guru,siswa',
            'tanggal_publish' => 'required|date',
        ]);

        $pengumuman->update($request->only([
            'judul', 'konten', 'kategori', 'target', 'tanggal_publish',
        ]) + ['is_active' => $request->boolean('is_active', true)]);

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();
        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
}
