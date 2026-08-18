<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKeberangkatanTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_keberangkatan' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_pemesanan' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'tanggal_berangkat' => [
                'type' => 'DATETIME',
            ],
            'lokasi_berangkat' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'kondisi_mobil' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'foto_berangkat' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'keterangan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'dicatat_oleh' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id_keberangkatan', true);
        $this->forge->addUniqueKey('id_pemesanan');
        $this->forge->addForeignKey('id_pemesanan', 'pemesanan', 'id_pemesanan', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('dicatat_oleh', 'users', 'id_user', 'SET NULL', 'CASCADE');
        $this->forge->createTable('keberangkatan', true);
    }

    public function down()
    {
        $this->forge->dropTable('keberangkatan', true);
    }
}
