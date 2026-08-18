<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddVerifikasiStatus extends Migration
{
    public function up()
    {
        $this->db->query("ALTER TABLE pemesanan MODIFY status_pemesanan ENUM('menunggu_pembayaran','menunggu_verifikasi','dibayar','berangkat','berlangsung','selesai','dibatalkan','expired') NOT NULL DEFAULT 'menunggu_pembayaran'");
        $this->db->query("ALTER TABLE pembayaran MODIFY status_pembayaran ENUM('lunas','pending','ditolak') NOT NULL DEFAULT 'pending'");
    }
    public function down()
    {
        $this->db->query("ALTER TABLE pemesanan MODIFY status_pemesanan ENUM('menunggu_pembayaran','dibayar','berangkat','berlangsung','selesai','dibatalkan','expired') NOT NULL DEFAULT 'menunggu_pembayaran'");
        $this->db->query("ALTER TABLE pembayaran MODIFY status_pembayaran ENUM('lunas','pending') NOT NULL DEFAULT 'lunas'");
    }
}
