<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePengembalianTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_pengembalian' => [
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
            'tanggal_kembali' => [
                'type' => 'DATETIME',
            ],
            'tanggal_kembali_seharusnya' => [
                'type' => 'DATE',
            ],
            'terlambat_hari' => [
                'type'       => 'INT',
                'constraint' => 5,
                'default'    => 0,
            ],
            'denda' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 0,
            ],
            'refund' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 0,
            ],
            'kondisi_mobil' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'foto_kembali' => [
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

        $this->forge->addKey('id_pengembalian', true);
        $this->forge->addUniqueKey('id_pemesanan');
        $this->forge->addForeignKey('id_pemesanan', 'pemesanan', 'id_pemesanan', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('dicatat_oleh', 'users', 'id_user', 'SET NULL', 'CASCADE');
        $this->forge->createTable('pengembalian', true);
    }

    public function down()
    {
        $this->forge->dropTable('pengembalian', true);
    }
}
