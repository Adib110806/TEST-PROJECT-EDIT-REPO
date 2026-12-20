<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTabelJadwal extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'mahasiswa_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'mata_kuliah'  => ['type' => 'VARCHAR', 'constraint' => 120],
            'hari'         => ['type' => 'VARCHAR', 'constraint' => 10],
            'jam_mulai'    => ['type' => 'TIME'],
            'jam_selesai'  => ['type' => 'TIME'],
            'ruang'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'sks'          => ['type' => 'TINYINT', 'constraint' => 2, 'unsigned' => true, 'default' => 3],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('mahasiswa_id', 'mahasiswa', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('jadwal', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('jadwal', true);
    }
}
