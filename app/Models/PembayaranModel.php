<?php

namespace App\Models;

use CodeIgniter\Model;

class PembayaranModel extends Model
{
    protected $table            = 'pembayaran';
    protected $primaryKey       = 'id_pembayaran';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields = [
        'id_pemesanan',
        'jumlah_bayar',
        'metode_pembayaran',
        'bukti_bayar',
        'status_pembayaran',
        'keterangan',
        'dibayar_oleh',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'id_pemesanan'      => 'required|integer',
        'jumlah_bayar'      => 'required|numeric|greater_than[0]',
        'metode_pembayaran' => 'required|in_list[tunai,transfer,qris]',
    ];

    /**
     * Total pembayaran per pemesanan (single query)
     */
    public function getTotalByPemesanan(int $idPemesanan): float
    {
        $result = $this->selectSum('jumlah_bayar')
            ->where('id_pemesanan', $idPemesanan)
            ->where('status_pembayaran', 'lunas')
            ->first();

        return (float)($result['jumlah_bayar'] ?? 0);
    }

    /**
     * Ambil semua pembayaran dengan relasi (untuk listing)
     */
    public function getAllWithRelations(): array
    {
        return $this->select('
                pembayaran.*,
                pemesanan.kode_pemesanan,
                pemesanan.total_biaya,
                pemesanan.tanggal_mulai,
                pemesanan.tanggal_selesai,
                pelanggan.nama_pelanggan,
                mobil.nama_mobil,
                mobil.plat_nomor,
                payer.nama_lengkap as nama_pembayar
            ')
            ->join('pemesanan', 'pemesanan.id_pemesanan = pembayaran.id_pemesanan', 'left')
            ->join('pelanggan', 'pelanggan.id_pelanggan = pemesanan.id_pelanggan', 'left')
            ->join('mobil', 'mobil.id_mobil = pemesanan.id_mobil', 'left')
            ->join('users as payer', 'payer.id_user = pembayaran.dibayar_oleh', 'left')
            ->orderBy('pembayaran.created_at', 'DESC')
            ->findAll();
    }
}
