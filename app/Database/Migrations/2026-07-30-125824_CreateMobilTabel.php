<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMobilTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_mobil' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_jenis' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'nama_mobil' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'plat_nomor' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'tahun' => [
                'type'       => 'YEAR',
                'null'       => true,
            ],
            'warna' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
            ],
            'kapasitas' => [
                'type'       => 'INT',
                'constraint' => 3,
                'null'       => true,
            ],
            'tarif_harian' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 0,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['tersedia', 'disewa', 'maintenance'],
                'default'    => 'tersedia',
            ],
            'foto' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'keterangan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id_mobil', true);
        $this->forge->addUniqueKey('plat_nomor');
        $this->forge->addKey('id_jenis');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('id_jenis', 'jenis_mobil', 'id_jenis', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('mobil', true);
    }

    public function down()
    {
        $this->forge->dropTable('mobil', true);
    }
}
