<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class JenisMobilSeeder extends Seeder
{
    public function run()
    {
        $jenis = [
            ['nama_jenis' => 'City Car', 'deskripsi' => 'Mobil kecil untuk dalam kota', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['nama_jenis' => 'MPV', 'deskripsi' => 'Multi Purpose Vehicle', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['nama_jenis' => 'SUV', 'deskripsi' => 'Sport Utility Vehicle', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['nama_jenis' => 'Sedan', 'deskripsi' => 'Mobil sedan premium', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['nama_jenis' => 'Pickup', 'deskripsi' => 'Mobil angkutan barang', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
        ];

        $this->db->table('jenis_mobil')->insertBatch($jenis);
    }
}
