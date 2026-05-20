<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use App\Models\Guru;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $query = MataPelajaran::with('guru');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('kode', 'like', "%{$search}%");
            });
        }

        $mapel = $query->orderBy('nama')->paginate(10)->withQueryString();
        return view('mapel.index', compact('mapel'));
    }

    public function create()
    {
        $guruList = Guru::orderBy('nama_lengkap')->get();
        return view('mapel.create', compact('guruList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:mata_pelajaran,kode',
            'nama' => 'required|max:255',
            'kkm' => 'required|integer|min:0|max:100',
        ]);

        MataPelajaran::create($request->only(['kode', 'nama', 'guru_id', 'kkm']));
        return redirect()->route('mapel.index')->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function show(MataPelajaran $mapel)
    {
        $mapel->load('guru', 'nilai.siswa');
        return view('mapel.show', compact('mapel'));
    }

    public function edit(MataPelajaran $mapel)
    {
        $guruList = Guru::orderBy('nama_lengkap')->get();
        return view('mapel.edit', compact('mapel', 'guruList'));
    }

    public function update(Request $request, MataPelajaran $mapel)
    {
        $request->validate([
            'kode' => 'required|unique:mata_pelajaran,kode,' . $mapel->id,
            'nama' => 'required|max:255',
            'kkm' => 'required|integer|min:0|max:100',
        ]);

        $mapel->update($request->only(['kode', 'nama', 'guru_id', 'kkm']));
        return redirect()->route('mapel.index')->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(MataPelajaran $mapel)
    {
        $mapel->delete();
        return redirect()->route('mapel.index')->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}
