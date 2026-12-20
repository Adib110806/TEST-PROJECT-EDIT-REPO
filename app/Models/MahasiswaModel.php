<?php

namespace App\Models;

use CodeIgniter\Model;
use Throwable;

/**
 * Model data mahasiswa + jadwal kuliah.
 * Jika database belum dibuat / tidak tersambung, otomatis memakai data cadangan
 * (fallback) supaya halaman tetap tampil dan tidak error.
 */
class MahasiswaModel extends Model
{
    protected $table         = 'mahasiswa';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nim', 'nama', 'prodi', 'instansi', 'semester', 'email', 'kota', 'tugas_selesai', 'ipk'];

    /** Apakah data terakhir berasal dari database (true) atau fallback (false). */
    public bool $dariDatabase = false;

    public function getProfil(): array
    {
        try {
            $row = $this->orderBy('id', 'ASC')->first();
            if ($row) {
                $this->dariDatabase = true;
                return $row;
            }
        } catch (Throwable $e) {
            log_message('error', 'DB mahasiswa: ' . $e->getMessage());
        }

        $this->dariDatabase = false;
        return [
            'id'            => 1,
            'nim'           => '25.240.0022',
            'nama'          => 'Muhammad Saeful Romadhona',
            'prodi'         => 'Teknik Informatika',
            'instansi'      => 'Institut Widya Pratama Pekalongan',
            'semester'      => 3,
            'email'         => 'saeful@example.ac.id',
            'kota'          => 'Pekalongan, Jawa Tengah',
            'tugas_selesai' => 14,
            'ipk'           => '3.85',
        ];
    }

    public function getJadwal(int $mahasiswaId): array
    {
        try {
            $rows = $this->db->table('jadwal')
                ->where('mahasiswa_id', $mahasiswaId)
                ->orderBy('FIELD(hari, "Senin","Selasa","Rabu","Kamis","Jumat","Sabtu")', '', false)
                ->orderBy('jam_mulai', 'ASC')
                ->get()->getResultArray();
            if ($rows) {
                return $rows;
            }
        } catch (Throwable $e) {
            log_message('error', 'DB jadwal: ' . $e->getMessage());
        }

        return [
            ['mata_kuliah' => 'Pemrograman Web Framework', 'hari' => 'Senin',  'jam_mulai' => '08:00:00', 'jam_selesai' => '10:30:00', 'ruang' => 'Lab 2',  'sks' => 3],
            ['mata_kuliah' => 'Basis Data Lanjut',         'hari' => 'Selasa', 'jam_mulai' => '10:30:00', 'jam_selesai' => '12:10:00', 'ruang' => 'R. 204', 'sks' => 3],
            ['mata_kuliah' => 'Rekayasa Perangkat Lunak',  'hari' => 'Rabu',   'jam_mulai' => '13:00:00', 'jam_selesai' => '15:30:00', 'ruang' => 'R. 301', 'sks' => 3],
            ['mata_kuliah' => 'Jaringan Komputer',         'hari' => 'Kamis',  'jam_mulai' => '08:00:00', 'jam_selesai' => '10:30:00', 'ruang' => 'Lab 1',  'sks' => 3],
        ];
    }
}
