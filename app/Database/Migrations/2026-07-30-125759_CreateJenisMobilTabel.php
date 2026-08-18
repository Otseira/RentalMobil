<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateJenisMobilTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_jenis' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_jenis' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'deskripsi' => [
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
        ]);

        $this->forge->addKey('id_jenis', true);
        $this->forge->addUniqueKey('nama_jenis');
        $this->forge->createTable('jenis_mobil', true);
    }

    public function down()
    {
        $this->forge->dropTable('jenis_mobil', true);
    }
}
