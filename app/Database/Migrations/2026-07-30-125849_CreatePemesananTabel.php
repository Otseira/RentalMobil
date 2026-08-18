<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePemesananTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_pemesanan' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'kode_pemesanan' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'id_pelanggan' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'id_mobil' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'id_sopir' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'tanggal_mulai' => [
                'type' => 'DATE',
            ],
            'tanggal_selesai' => [
                'type' => 'DATE',
            ],
            'lama_sewa' => [
                'type'       => 'INT',
                'constraint' => 5,
                'default'    => 1,
            ],
            'biaya_mobil' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 0,
            ],
            'biaya_sopir' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 0,
            ],
            'total_biaya' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 0,
            ],
            'status_pemesanan' => [
                'type'       => 'ENUM',
                'constraint' => ['menunggu_pembayaran', 'dibayar', 'berangkat', 'berlangsung', 'selesai', 'dibatalkan', 'expired'],
                'default'    => 'menunggu_pembayaran',
            ],
            'catatan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'expired_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'dibatalkan_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'alasan_batal' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id_pemesanan', true);
        $this->forge->addUniqueKey('kode_pemesanan');
        $this->forge->addKey('id_pelanggan');
        $this->forge->addKey('id_mobil');
        $this->forge->addKey('id_sopir');
        $this->forge->addKey('status_pemesanan');
        $this->forge->addKey('tanggal_mulai');
        $this->forge->addKey('expired_at');
        $this->forge->addForeignKey('id_pelanggan', 'pelanggan', 'id_pelanggan', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('id_mobil', 'mobil', 'id_mobil', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('id_sopir', 'users', 'id_user', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('created_by', 'users', 'id_user', 'SET NULL', 'CASCADE');
        $this->forge->createTable('pemesanan', true);
    }

    public function down()
    {
        $this->forge->dropTable('pemesanan', true);
    }
}
