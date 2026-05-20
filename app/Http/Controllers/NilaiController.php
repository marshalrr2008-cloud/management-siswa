<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use App\Events\RealtimeNotification;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $query = Nilai::with(['siswa.kelas', 'mataPelajaran']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('siswa', function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        if ($request->filled('mata_pelajaran')) {
            $query->where('mata_pelajaran_id', $request->mata_pelajaran);
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        $nilai = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
        $mapelList = MataPelajaran::orderBy('nama')->get();

        return view('nilai.index', compact('nilai', 'mapelList'));
    }

    public function create()
    {
        $siswaList = Siswa::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        $mapelList = MataPelajaran::orderBy('nama')->get();
        return view('nilai.create', compact('siswaList', 'mapelList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'semester' => 'required|in:1,2',
            'tahun_ajaran' => 'required',
            'tugas' => 'nullable|numeric|min:0|max:100',
            'uts' => 'nullable|numeric|min:0|max:100',
            'uas' => 'nullable|numeric|min:0|max:100',
        ]);

        $tugas = $request->tugas ?? 0;
        $uts = $request->uts ?? 0;
        $uas = $request->uas ?? 0;
        $nilaiAkhir = round(($tugas * 0.3) + ($uts * 0.3) + ($uas * 0.4), 2);

        $predikat = match (true) {
            $nilaiAkhir >= 90 => 'A',
            $nilaiAkhir >= 80 => 'B',
            $nilaiAkhir >= 70 => 'C',
            $nilaiAkhir >= 60 => 'D',
            default => 'E',
        };

        $nilai = Nilai::create([
            'siswa_id' => $request->siswa_id,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'semester' => $request->semester,
            'tahun_ajaran' => $request->tahun_ajaran,
            'tugas' => $tugas,
            'uts' => $uts,
            'uas' => $uas,
            'nilai_akhir' => $nilaiAkhir,
            'predikat' => $predikat,
        ]);

        $siswa = Siswa::find($request->siswa_id);
        $mapel = MataPelajaran::find($request->mata_pelajaran_id);
            // Kirim notifikasi realtime (Abaikan jika Pusher belum dikonfigurasi)
            try {
                event(new \App\Events\RealtimeNotification('nilai', "Nilai baru ditambahkan untuk " . ($siswa->nama_lengkap ?? 'Siswa')));
            } catch (\Exception $e) {
                // Abaikan error pusher
            }

            return redirect()->route('nilai.index')->with('success', 'Data nilai berhasil ditambahkan!');
    }

    public function show(Nilai $nilai)
    {
        $nilai->load('siswa.kelas', 'mataPelajaran');
        return view('nilai.show', compact('nilai'));
    }

    public function edit(Nilai $nilai)
    {
        $siswaList = Siswa::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        $mapelList = MataPelajaran::orderBy('nama')->get();
        return view('nilai.edit', compact('nilai', 'siswaList', 'mapelList'));
    }

    public function update(Request $request, Nilai $nilai)
    {
        $request->validate([
            'tugas' => 'nullable|numeric|min:0|max:100',
            'uts' => 'nullable|numeric|min:0|max:100',
            'uas' => 'nullable|numeric|min:0|max:100',
        ]);

        $tugas = $request->tugas ?? 0;
        $uts = $request->uts ?? 0;
        $uas = $request->uas ?? 0;
        $nilaiAkhir = round(($tugas * 0.3) + ($uts * 0.3) + ($uas * 0.4), 2);

        $predikat = match (true) {
            $nilaiAkhir >= 90 => 'A',
            $nilaiAkhir >= 80 => 'B',
            $nilaiAkhir >= 70 => 'C',
            $nilaiAkhir >= 60 => 'D',
            default => 'E',
        };

        $nilai->update([
            'tugas' => $tugas,
            'uts' => $uts,
            'uas' => $uas,
            'nilai_akhir' => $nilaiAkhir,
            'predikat' => $predikat,
        ]);

        $siswa = $nilai->siswa;
        $mapel = $nilai->mataPelajaran;
        event(new RealtimeNotification("Nilai {$mapel->nama} untuk {$siswa->nama_lengkap} telah diperbarui", 'nilai', $nilai->toArray()));

        return redirect()->route('nilai.index')->with('success', 'Nilai berhasil diperbarui.');
    }

    public function destroy(Nilai $nilai)
    {
        $nilai->delete();
        return redirect()->route('nilai.index')->with('success', 'Nilai berhasil dihapus.');
    }
}
