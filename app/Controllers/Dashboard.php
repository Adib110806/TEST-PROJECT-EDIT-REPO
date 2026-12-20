<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $data = $this->dataDasar('Dashboard', 'dashboard');

        $data['ringkasan'] = [
            'mata_kuliah'   => count($data['jadwal']),
            'sks_aktif'     => array_sum(array_column($data['jadwal'], 'sks')),
            'tugas_selesai' => $data['mahasiswa']['tugas_selesai'],
            'ipk'           => $data['mahasiswa']['ipk'],
        ];

        return view('dashboard/index', $data);
    }
}
