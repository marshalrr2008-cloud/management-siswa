<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class ImportSiswaSeeder extends Seeder
{
    public function run()
    {
        // Hapus data siswa lama agar tidak duplikat
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        $siswaUsers = User::where('role', 'siswa')->get();
        foreach ($siswaUsers as $user) {
            $user->delete(); // Ini akan menghapus data di tabel 'siswa' karena ON DELETE CASCADE
        }
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Ambil ID kelas pertama sebagai default (misal X-A)
        $kelasId = Kelas::first()->id ?? null;

        $dataSiswa = [
            ['ABIYYA HAMDAN NURWANDHA', '2425120672'],
            ['ALIYYI AKBAR EL KHOMEINI', '2425120673'],
            ['AQBIL RASHIF ANSHARI', '2425120674'],
            ['BAGAS BIMA PRADANA', '2425120675'],
            ['BINTANG PUTRA SUGIATNO', '2425120676'],
            ['DESTIA RAHMA', '2425120677'],
            ['DHAFIN NAUFAL RIDHWAN', '2425120678'],
            ['FACHMIE FIRMANSYAH', '2425120679'],
            ['FAQIH AUNILLAH', '2425120680'],
            ['FITHRI KHAIRUNNISSA AGUSTINA', '2425120681'],
            ['GIANNI ZIDANE RIVANNO SETIAWAN', '2425120682'],
            ['IKHSAN TRI SAPUTRA', '2425120683'],
            ['ILHAM FATTAHILLAH ELANDI', '2425120684'],
            ['KHALIFAH SAYID LATHIF', '2425120685'],
            ['KRYSA PUTRI HIDAYAH', '2425120686'],
            ['MARSHAL RAISYAN REVANALDI', '2425120687'],
            ['MOCHAMAD ILHAM KAUTSAR PRATAMA', '2425120688'],
            ['MOZA NANDA WIJAYA', '2425120689'],
            ['MUHAMAD KEYSAN ARIF', '2425120690'],
            ['MUHAMMAD ARI GILANG RAMADHAN', '2425120691'],
            ['MUHAMMAD RIFQI ARYA FIRDAUS', '2425120695'],
            ['MUHAMMAD FAARIS ADZIKRA', '2425120692'],
            ['MUHAMMAD KHOERUDIN', '2425120694'],
            ['MUHAMMAD HAIKAL AFWAN', '2425120693'],
            ['NAURAH SALSABILA', '2425120696'],
            ['RADEN DINDA NASYWATUNNISA', '2425120697'],
            ['RADITYA NURAKMAL IRSYAD', '2425120698'],
            ['RAFIF AKBAR MALIQ FIRDAUS', '2425120699'],
            ['RAKA AUGUSTA SYA\'BANI', '2425120700'],
            ['RASYA ARSHAVIN LEKSMAWAN', '2425120701'],
            ['RESHAD AZHAR FADLURRAHMAN KALSAN', '2425120702'],
            ['SITI SHAFA ZHARFAN ARIANI', '2425120703'],
            ['WANDA NAZRA', '2425120704'],
            ['YASER ALFONSO', '2425120705'],
            ['ZAENAL ARIFIN', '2425120706'],
            ['ZIVEN LARENDRA', '2425120707'],
        ];

        foreach ($dataSiswa as $item) {
            $name = $item[0];
            $nis = $item[1];
            $email = strtolower(str_replace(' ', '', $name)) . '@siswa.com';

            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make('password123'),
                'role' => 'siswa',
            ]);

            Siswa::create([
                'user_id' => $user->id,
                'nis' => $nis,
                'nama_lengkap' => $name,
                'jenis_kelamin' => 'L', // Default, bisa diubah manual nanti
                'kelas_id' => $kelasId,
                'status' => 'aktif',
            ]);
        }
    }
}
