<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTabelMahasiswa extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nim'           => ['type' => 'VARCHAR', 'constraint' => 20],
            'nama'          => ['type' => 'VARCHAR', 'constraint' => 100],
            'prodi'         => ['type' => 'VARCHAR', 'constraint' => 100],
            'instansi'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'semester'      => ['type' => 'TINYINT', 'constraint' => 2, 'unsigned' => true, 'default' => 1],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 100],
            'kota'          => ['type' => 'VARCHAR', 'constraint' => 100],
            'tugas_selesai' => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
            'ipk'           => ['type' => 'DECIMAL', 'constraint' => '3,2', 'default' => 0.00],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nim');
        $this->forge->createTable('mahasiswa', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('mahasiswa', true);
    }
}
