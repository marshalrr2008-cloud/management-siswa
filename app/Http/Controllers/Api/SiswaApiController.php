<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LkpdSiswa;
use Illuminate\Http\Request;

class SiswaApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            // Mengambil semua data siswa LKPD
            $siswa = LkpdSiswa::orderBy('created_at', 'desc')->get();
            
            return response()->json([
                'success' => true,
                'message' => 'Data Siswa Berhasil Diambil',
                'data' => $siswa
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Simulasi validasi untuk LKPD
        $request->validate([
            'nis' => 'required|unique:lkpd_siswa,nis',
            'nama_lengkap' => 'required|max:255',
            'kelas' => 'required|max:255',
        ]);

        try {
            $siswa = LkpdSiswa::create([
                'nis' => $request->nis,
                'nama_lengkap' => $request->nama_lengkap,
                'kelas' => $request->kelas,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data Siswa Berhasil Ditambahkan',
                'data' => $siswa
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $siswa = LkpdSiswa::find($id);

        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data Siswa Tidak Ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail Data Siswa',
            'data' => $siswa
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $siswa = LkpdSiswa::find($id);

        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data Siswa Tidak Ditemukan'
            ], 404);
        }

        $request->validate([
            'nis' => 'required|unique:lkpd_siswa,nis,' . $siswa->id,
            'nama_lengkap' => 'required|max:255',
            'kelas' => 'required|max:255',
        ]);

        try {
            $siswa->update([
                'nis' => $request->nis,
                'nama_lengkap' => $request->nama_lengkap,
                'kelas' => $request->kelas,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data Siswa Berhasil Diupdate',
                'data' => $siswa
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $siswa = LkpdSiswa::find($id);

        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data Siswa Tidak Ditemukan'
            ], 404);
        }

        try {
            $siswa->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data Siswa Berhasil Dihapus'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }

    // Fungsi tambahan untuk mensimulasikan error 500
    public function simulateError()
    {
        return response()->json([
            'success' => false,
            'message' => 'Simulasi Internal Server Error'
        ], 500);
    }
}
