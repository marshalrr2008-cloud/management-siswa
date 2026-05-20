<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Guru;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $query = Kelas::with(['waliKelas', 'siswa']);

        if ($request->filled('search')) {
            $query->where('nama_kelas', 'like', "%{$request->search}%");
        }

        if ($request->filled('tingkat')) {
            $query->where('tingkat', $request->tingkat);
        }

        $kelas = $query->orderBy('tingkat')->orderBy('nama_kelas')->paginate(10)->withQueryString();
        return view('kelas.index', compact('kelas'));
    }

    public function create()
    {
        $guruList = Guru::orderBy('nama_lengkap')->get();
        return view('kelas.create', compact('guruList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|max:50',
            'tingkat' => 'required|in:10,11,12',
            'tahun_ajaran' => 'required',
        ]);

        Kelas::create($request->only([
            'nama_kelas', 'tingkat', 'jurusan', 'tahun_ajaran', 'wali_kelas_id',
        ]));

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function show(Kelas $kela)
    {
        $kela->load('waliKelas', 'siswa');
        return view('kelas.show', ['kelas' => $kela]);
    }

    public function edit(Kelas $kela)
    {
        $guruList = Guru::orderBy('nama_lengkap')->get();
        return view('kelas.edit', ['kelas' => $kela, 'guruList' => $guruList]);
    }

    public function update(Request $request, Kelas $kela)
    {
        $request->validate([
            'nama_kelas' => 'required|max:50',
            'tingkat' => 'required|in:10,11,12',
            'tahun_ajaran' => 'required',
        ]);

        $kela->update($request->only([
            'nama_kelas', 'tingkat', 'jurusan', 'tahun_ajaran', 'wali_kelas_id',
        ]));

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kela)
    {
        if ($kela->siswa()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus kelas yang masih memiliki siswa.');
        }

        $kela->delete();
        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil dihapus.');
    }
}
