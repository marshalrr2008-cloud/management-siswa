<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Absensi;
use App\Models\Nilai;
use App\Models\Pengumuman;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        switch ($user->role) {
            case 'admin':
                return $this->adminDashboard();
            case 'guru':
                return $this->guruDashboard();
            case 'siswa':
                return $this->siswaDashboard();
            default:
                abort(403);
        }
    }

    private function adminDashboard()
    {
        $totalSiswa = Siswa::count();
        $totalGuru = Guru::count();
        $totalKelas = Kelas::count();

        $siswaAktif = Siswa::where('status', 'aktif')->count();
        $siswaLaki = Siswa::where('jenis_kelamin', 'L')->count();
        $siswaPerempuan = Siswa::where('jenis_kelamin', 'P')->count();

        // Distribusi siswa per kelas
        $distribusiKelas = DB::table('kelas')
            ->leftJoin('siswa', 'kelas.id', '=', 'siswa.kelas_id')
            ->select('kelas.nama_kelas', DB::raw('COUNT(siswa.id) as total'))
            ->groupBy('kelas.id', 'kelas.nama_kelas')
            ->get();

        // Absensi hari ini
        $today = now()->toDateString();
        $absensiHariIni = DB::table('absensi')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->where('tanggal', $today)
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status');

        // Rata-rata nilai
        $rataRataNilai = Nilai::avg('nilai_akhir');

        // Pengumuman terbaru
        $pengumuman = Pengumuman::where('is_active', 1)
            ->orderBy('tanggal_publish', 'desc')
            ->limit(5)
            ->get();

        // Siswa terbaru
        $siswaTerbaru = Siswa::with('kelas')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Distribusi per tingkat
        $distribusiTingkat = DB::table('kelas')
            ->leftJoin('siswa', 'kelas.id', '=', 'siswa.kelas_id')
            ->select('kelas.tingkat', DB::raw('COUNT(siswa.id) as total'))
            ->groupBy('kelas.tingkat')
            ->get();

        return view('dashboard.admin', compact(
            'totalSiswa', 'totalGuru', 'totalKelas', 'siswaAktif',
            'siswaLaki', 'siswaPerempuan', 'distribusiKelas',
            'absensiHariIni', 'rataRataNilai', 'pengumuman',
            'siswaTerbaru', 'distribusiTingkat'
        ));
    }

    private function guruDashboard()
    {
        $user = auth()->user();
        $guru = Guru::where('user_id', $user->id)->first();

        $kelasWali = [];
        $mataPelajaran = [];
        $totalSiswaAjar = 0;

        if ($guru) {
            $kelasWali = Kelas::where('wali_kelas_id', $guru->id)->with('siswa')->get();
            $mataPelajaran = \App\Models\MataPelajaran::where('guru_id', $guru->id)->get();

            // Total siswa yang diajar (dari kelas wali)
            foreach ($kelasWali as $k) {
                $totalSiswaAjar += $k->siswa->count();
            }
        }

        $pengumuman = Pengumuman::where('is_active', 1)
            ->whereIn('target', ['semua', 'guru'])
            ->orderBy('tanggal_publish', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.guru', compact(
            'guru', 'kelasWali', 'mataPelajaran', 'totalSiswaAjar', 'pengumuman'
        ));
    }

    private function siswaDashboard()
    {
        $user = auth()->user();
        $siswa = Siswa::where('user_id', $user->id)->with('kelas')->first();

        $nilai = [];
        $absensi = [];
        $rataRata = 0;

        if ($siswa) {
            $nilai = Nilai::where('siswa_id', $siswa->id)
                ->with('mataPelajaran')
                ->get();

            $rataRata = $nilai->avg('nilai_akhir') ?? 0;

            $absensi = DB::table('absensi')
                ->select('status', DB::raw('COUNT(*) as total'))
                ->where('siswa_id', $siswa->id)
                ->groupBy('status')
                ->get()
                ->pluck('total', 'status');
        }

        $pengumuman = Pengumuman::where('is_active', 1)
            ->whereIn('target', ['semua', 'siswa'])
            ->orderBy('tanggal_publish', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.siswa', compact(
            'siswa', 'nilai', 'absensi', 'rataRata', 'pengumuman'
        ));
    }
}
