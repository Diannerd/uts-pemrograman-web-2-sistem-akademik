<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jurusan;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat user admin untuk login
        User::create([
            'name'     => 'Admin UTB',
            'email'    => 'admin@utb.ac.id',
            'password' => Hash::make('password'),
        ]);

        // Seed Jurusan
        $jurusanData = [
            ['nama_jurusan' => 'Teknik Informatika',       'akreditasi' => 'A'],
            ['nama_jurusan' => 'Sistem Informasi',         'akreditasi' => 'B'],
            ['nama_jurusan' => 'Teknik Elektro',           'akreditasi' => 'A'],
            ['nama_jurusan' => 'Manajemen Informatika',    'akreditasi' => 'B'],
        ];

        foreach ($jurusanData as $jd) {
            Jurusan::create($jd);
        }

        // Seed Mahasiswa
        $mahasiswaData = [
            ['nim' => '2300001001', 'nama' => 'Budi Santoso',     'id_jurusan' => 1],
            ['nim' => '2300001002', 'nama' => 'Siti Rahayu',      'id_jurusan' => 1],
            ['nim' => '2300001003', 'nama' => 'Ahmad Fauzi',      'id_jurusan' => 2],
            ['nim' => '2300001004', 'nama' => 'Dewi Lestari',     'id_jurusan' => 2],
            ['nim' => '2300001005', 'nama' => 'Rizky Pratama',    'id_jurusan' => 3],
        ];

        foreach ($mahasiswaData as $md) {
            Mahasiswa::create($md);
        }

        // Seed Matakuliah
        $matakuliahData = [
            ['nama_matakuliah' => 'Pemrograman Web',        'sks' => 3, 'id_jurusan' => 1],
            ['nama_matakuliah' => 'Basis Data',             'sks' => 3, 'id_jurusan' => 1],
            ['nama_matakuliah' => 'Jaringan Komputer',      'sks' => 3, 'id_jurusan' => 1],
            ['nama_matakuliah' => 'Sistem Informasi Manajemen', 'sks' => 3, 'id_jurusan' => 2],
            ['nama_matakuliah' => 'Rangkaian Listrik',      'sks' => 4, 'id_jurusan' => 3],
        ];

        foreach ($matakuliahData as $mk) {
            Matakuliah::create($mk);
        }
    }
}