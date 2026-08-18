<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\CLI\CLI;

class MobilSeeder extends Seeder
{
    public function run()
    {
        // 1) Ambil pemetaan nama_jenis -> id_jenis dari tabel yang sudah di-seed
        $jenisList = $this->db->table('jenis_mobil')->get()->getResultArray();
        $mapJenis  = array_column($jenisList, 'id_jenis', 'nama_jenis');

        if (empty($mapJenis)) {
            CLI::error('Tabel jenis_mobil masih kosong. Jalankan JenisMobilSeeder terlebih dahulu.');
            return;
        }

        // 2) Daftar mobil, dikelompokkan MENGIKUTI nama jenis yang ada di DB
        //    (tarif dalam Rupiah, kapasitas = jumlah penumpang, foto = null agar tampil ikon fallback)
        $daftar = [
            // ---- City Car ----
            ['jenis' => 'City Car', 'nama_mobil' => 'Toyota Agya',             'plat_nomor' => 'BA 1001 AA', 'tahun' => 2022, 'warna' => 'Putih',    'kapasitas' => 5, 'tarif_harian' => 250000, 'status' => 'tersedia',  'keterangan' => 'Irit BBM, cocok untuk dalam kota.'],
            ['jenis' => 'City Car', 'nama_mobil' => 'Honda Brio',              'plat_nomor' => 'BA 1002 AA', 'tahun' => 2023, 'warna' => 'Merah',    'kapasitas' => 5, 'tarif_harian' => 275000, 'status' => 'tersedia',  'keterangan' => 'Lincah & hemat bahan bakar.'],
            ['jenis' => 'City Car', 'nama_mobil' => 'Daihatsu Ayla',           'plat_nomor' => 'BA 1003 AA', 'tahun' => 2021, 'warna' => 'Silver',   'kapasitas' => 5, 'tarif_harian' => 230000, 'status' => 'tersedia',  'keterangan' => 'Ekonomis untuk perjalanan singkat.'],

            // ---- MPV ----
            ['jenis' => 'MPV',      'nama_mobil' => 'Toyota Avanza',           'plat_nomor' => 'BA 2001 AA', 'tahun' => 2022, 'warna' => 'Putih',    'kapasitas' => 7, 'tarif_harian' => 350000, 'status' => 'tersedia',  'keterangan' => 'MPV keluarga 7 penumpang.'],
            ['jenis' => 'MPV',      'nama_mobil' => 'Toyota Innova Reborn',    'plat_nomor' => 'BA 2002 AA', 'tahun' => 2023, 'warna' => 'Hitam',    'kapasitas' => 7, 'tarif_harian' => 500000, 'status' => 'tersedia',  'keterangan' => 'Nyaman untuk perjalanan jauh.'],
            ['jenis' => 'MPV',      'nama_mobil' => 'Mitsubishi Xpander',      'plat_nomor' => 'BA 2003 AA', 'tahun' => 2022, 'warna' => 'Abu-abu',  'kapasitas' => 7, 'tarif_harian' => 400000, 'status' => 'tersedia',  'keterangan' => 'Desain modern & kabin lega.'],

            // ---- SUV ----
            ['jenis' => 'SUV',      'nama_mobil' => 'Toyota Rush',             'plat_nomor' => 'BA 3001 AA', 'tahun' => 2023, 'warna' => 'Putih',    'kapasitas' => 7, 'tarif_harian' => 450000, 'status' => 'tersedia',  'keterangan' => 'SUV tangguh 7 seater.'],
            ['jenis' => 'SUV',      'nama_mobil' => 'Honda HR-V',              'plat_nomor' => 'BA 3002 AA', 'tahun' => 2024, 'warna' => 'Hitam',    'kapasitas' => 5, 'tarif_harian' => 550000, 'status' => 'tersedia',  'keterangan' => 'SUV premium & stylish.'],
            ['jenis' => 'SUV',      'nama_mobil' => 'Mitsubishi Pajero Sport', 'plat_nomor' => 'BA 3003 AA', 'tahun' => 2023, 'warna' => 'Putih',    'kapasitas' => 7, 'tarif_harian' => 750000, 'status' => 'tersedia',  'keterangan' => 'SUV bertenaga untuk segala medan.'],

            // ---- Sedan ----
            ['jenis' => 'Sedan',    'nama_mobil' => 'Honda Civic',             'plat_nomor' => 'BA 4001 AA', 'tahun' => 2022, 'warna' => 'Hitam',    'kapasitas' => 5, 'tarif_harian' => 600000, 'status' => 'tersedia',  'keterangan' => 'Sedan sporty & elegan.'],
            ['jenis' => 'Sedan',    'nama_mobil' => 'Toyota Camry',            'plat_nomor' => 'BA 4002 AA', 'tahun' => 2021, 'warna' => 'Putih',    'kapasitas' => 5, 'tarif_harian' => 800000, 'status' => 'maintenance', 'keterangan' => 'Sedan eksekutif (sedang servis berkala).'],

            // ---- Pickup ----
            ['jenis' => 'Pickup',   'nama_mobil' => 'Toyota Hilux',            'plat_nomor' => 'BA 5001 AA', 'tahun' => 2022, 'warna' => 'Putih',    'kapasitas' => 2, 'tarif_harian' => 300000, 'status' => 'tersedia',  'keterangan' => 'Pickup double cabin 4x4.'],
            ['jenis' => 'Pickup',   'nama_mobil' => 'Daihatsu Gran Max Pickup', 'plat_nomor' => 'BA 5002 AA', 'tahun' => 2021, 'warna' => 'Silver',   'kapasitas' => 2, 'tarif_harian' => 280000, 'status' => 'tersedia',  'keterangan' => 'Pickup bak terbuka untuk angkut barang.'],
        ];

        // 3) Susun baris: resolve id_jenis, lewati jenis yang tidak dikenal
        $now  = date('Y-m-d H:i:s');
        $rows = [];
        foreach ($daftar as $m) {
            if (!isset($mapJenis[$m['jenis']])) {
                CLI::write("⚠ Jenis '{$m['jenis']}' tidak ditemukan di tabel jenis_mobil → dilewati.", 'yellow');
                continue;
            }
            $rows[] = [
                'id_jenis'     => $mapJenis[$m['jenis']],
                'nama_mobil'   => $m['nama_mobil'],
                'plat_nomor'   => $m['plat_nomor'],
                'tahun'        => $m['tahun'],
                'warna'        => $m['warna'],
                'kapasitas'    => $m['kapasitas'],
                'tarif_harian' => $m['tarif_harian'],
                'status'       => $m['status'],
                'foto'         => null,                 // kosong → tampil ikon fallback di katalog
                'keterangan'   => $m['keterangan'],
                'created_at'   => $now,
                'updated_at'   => $now,
            ];
        }

        if (empty($rows)) {
            CLI::error('Tidak ada data mobil yang valid untuk di-insert.');
            return;
        }

        // 4) Idempoten: hanya insert plat_nomor yang BELUM ada (aman dijalankan berulang)
        $existing = array_column(
            $this->db->table('mobil')->select('plat_nomor')->get()->getResultArray(),
            'plat_nomor'
        );
        $rows = array_values(array_filter($rows, fn($r) => !in_array($r['plat_nomor'], $existing, true)));

        if (empty($rows)) {
            CLI::write('Semua mobil seed sudah ada di tabel → tidak ada yang ditambahkan.', 'yellow');
            return;
        }

        $this->db->table('mobil')->insertBatch($rows);
        CLI::write('✓ ' . count($rows) . ' data mobil berhasil di-seed.', 'green');
    }
}
