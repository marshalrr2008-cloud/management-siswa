<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $query = Absensi::with('siswa.kelas');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('siswa', function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        if ($request->filled('tanggal')) {
            $query->where('tanggal', $request->tanggal);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kelas')) {
            $query->whereHas('siswa', function ($q) use ($request) {
                $q->where('kelas_id', $request->kelas);
            });
        }

        $absensi = $query->orderBy('tanggal', 'desc')->paginate(15)->withQueryString();
        $kelasList = Kelas::orderBy('nama_kelas')->get();

        // Statistik absensi hari ini
        $today = now()->toDateString();
        $statsHariIni = DB::table('absensi')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->where('tanggal', $today)
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status');

        return view('absensi.index', compact('absensi', 'kelasList', 'statsHariIni'));
    }

    public function create()
    {
        $kelasList = Kelas::with('siswa')->orderBy('nama_kelas')->get();
        return view('absensi.create', compact('kelasList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'kelas_id' => 'required|exists:kelas,id',
            'absensi' => 'required|array',
            'absensi.*.siswa_id' => 'required|exists:siswa,id',
            'absensi.*.status' => 'required|in:hadir,izin,sakit,alpha',
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->absensi as $data) {
                Absensi::updateOrCreate(
                    [
                        'siswa_id' => $data['siswa_id'],
                        'tanggal' => $request->tanggal,
                    ],
                    [
                        'status' => $data['status'],
                        'keterangan' => $data['keterangan'] ?? null,
                    ]
                );
            }
            DB::commit();
            return redirect()->route('absensi.index')->with('success', 'Absensi berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan absensi: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Absensi $absensi)
    {
        $absensi->load('siswa.kelas');
        return view('absensi.show', compact('absensi'));
    }

    public function edit(Absensi $absensi)
    {
        return view('absensi.edit', compact('absensi'));
    }

    public function update(Request $request, Absensi $absensi)
    {
        $request->validate([
            'status' => 'required|in:hadir,izin,sakit,alpha',
        ]);

        $absensi->update([
            'status' => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil diperbarui.');
    }

    public function destroy(Absensi $absensi)
    {
        $absensi->delete();
        return redirect()->route('absensi.index')->with('success', 'Data absensi berhasil dihapus.');
    }
}
