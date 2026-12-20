<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $this->db->table('mahasiswa')->insert([
            'nim'           => '25.240.0022',   // NIM mahasiswa
            'nama'          => 'Muhammad Saeful Romadhona',
            'prodi'         => 'Teknik Informatika',
            'instansi'      => 'Institut Widya Pratama Pekalongan',
            'semester'      => 3,
            'email'         => 'saeful@example.ac.id',
            'kota'          => 'Pekalongan, Jawa Tengah',
            'tugas_selesai' => 14,
            'ipk'           => 3.85,
        ]);
        $id = $this->db->insertID();

        $this->db->table('jadwal')->insertBatch([
            ['mahasiswa_id' => $id, 'mata_kuliah' => 'Pemrograman Web Framework', 'hari' => 'Senin',  'jam_mulai' => '08:00:00', 'jam_selesai' => '10:30:00', 'ruang' => 'Lab 2',  'sks' => 3],
            ['mahasiswa_id' => $id, 'mata_kuliah' => 'Basis Data Lanjut',         'hari' => 'Selasa', 'jam_mulai' => '10:30:00', 'jam_selesai' => '12:10:00', 'ruang' => 'R. 204', 'sks' => 3],
            ['mahasiswa_id' => $id, 'mata_kuliah' => 'Rekayasa Perangkat Lunak',  'hari' => 'Rabu',   'jam_mulai' => '13:00:00', 'jam_selesai' => '15:30:00', 'ruang' => 'R. 301', 'sks' => 3],
            ['mahasiswa_id' => $id, 'mata_kuliah' => 'Jaringan Komputer',         'hari' => 'Kamis',  'jam_mulai' => '08:00:00', 'jam_selesai' => '10:30:00', 'ruang' => 'Lab 1',  'sks' => 3],
            ['mahasiswa_id' => $id, 'mata_kuliah' => 'Kecerdasan Buatan',         'hari' => 'Jumat',  'jam_mulai' => '09:00:00', 'jam_selesai' => '11:30:00', 'ruang' => 'R. 105', 'sks' => 3],
            ['mahasiswa_id' => $id, 'mata_kuliah' => 'Etika Profesi',             'hari' => 'Jumat',  'jam_mulai' => '13:00:00', 'jam_selesai' => '14:40:00', 'ruang' => 'R. 202', 'sks' => 2],
        ]);
    }
}
