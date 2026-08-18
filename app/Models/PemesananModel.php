<?php

namespace App\Models;

use CodeIgniter\Model;

class PemesananModel extends Model
{
    protected $table            = 'pemesanan';
    protected $primaryKey       = 'id_pemesanan';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields = [
        'kode_pemesanan',
        'id_pelanggan',
        'id_mobil',
        'id_sopir',
        'tanggal_mulai',
        'tanggal_selesai',
        'lama_sewa',
        'biaya_mobil',
        'biaya_sopir',
        'total_biaya',
        'status_pemesanan',
        'catatan',
        'expired_at',
        'dibatalkan_at',
        'alasan_batal',
        'created_by',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Ambil semua pemesanan dengan relasi lengkap (single query)
     */
    public function getAllWithRelations(): array
    {
        return $this->select('
                pemesanan.*,
                pelanggan.nama_pelanggan,
                pelanggan.no_telepon as telepon_pelanggan,
                mobil.nama_mobil,
                mobil.plat_nomor,
                jenis_mobil.nama_jenis,
                sopir.nama_lengkap as nama_sopir,
                creator.nama_lengkap as nama_pembuat
            ')
            ->join('pelanggan', 'pelanggan.id_pelanggan = pemesanan.id_pelanggan', 'left')
            ->join('mobil', 'mobil.id_mobil = pemesanan.id_mobil', 'left')
            ->join('jenis_mobil', 'jenis_mobil.id_jenis = mobil.id_jenis', 'left')
            ->join('users as sopir', 'sopir.id_user = pemesanan.id_sopir', 'left')
            ->join('users as creator', 'creator.id_user = pemesanan.created_by', 'left')
            ->orderBy('pemesanan.created_at', 'DESC')
            ->findAll();
    }

    /**
     * Ambil detail pemesanan dengan relasi + total pembayaran
     */
    public function getDetailWithRelations(int $id): ?array
    {
        $result = $this->select('
                pemesanan.*,
                pelanggan.nama_pelanggan,
                pelanggan.no_telepon as telepon_pelanggan,
                pelanggan.alamat as alamat_pelanggan,
                pelanggan.no_ktp,
                mobil.nama_mobil,
                mobil.plat_nomor,
                mobil.tahun,
                mobil.warna,
                jenis_mobil.nama_jenis,
                sopir.nama_lengkap as nama_sopir,
                sopir.no_telepon as telepon_sopir
            ')
            ->join('pelanggan', 'pelanggan.id_pelanggan = pemesanan.id_pelanggan', 'left')
            ->join('mobil', 'mobil.id_mobil = pemesanan.id_mobil', 'left')
            ->join('jenis_mobil', 'jenis_mobil.id_jenis = mobil.id_jenis', 'left')
            ->join('users as sopir', 'sopir.id_user = pemesanan.id_sopir', 'left')
            ->where('pemesanan.id_pemesanan', $id)
            ->first();

        if ($result) {
            $pembayaranModel = new PembayaranModel();
            $result['total_bayar'] = $pembayaranModel->getTotalByPemesanan($id);
            $result['sisa_bayar'] = $result['total_biaya'] - $result['total_bayar'];
        }

        return $result;
    }

    /**
     * Generate kode pemesanan unik
     */
    public function generateKode(): string
    {
        do {
            $kode = 'RNT-' . date('Ymd') . '-' . strtoupper(random_int(1000, 9999));
        } while ($this->where('kode_pemesanan', $kode)->countAllResults() > 0);

        return $kode;
    }

    /**
     * Expire pemesanan yang belum dibayar (untuk cron job)
     */
    public function expireUnpaidBookings(): int
    {
        $now = date('Y-m-d H:i:s');

        $expired = $this->where('status_pemesanan', 'menunggu_pembayaran')
            ->where('expired_at <=', $now)
            ->findAll();

        $count = 0;
        foreach ($expired as $item) {
            $this->update($item['id_pemesanan'], [
                'status_pemesanan' => 'expired',
            ]);

            // Kembalikan status mobil
            $mobilModel = new MobilModel();
            $mobilModel->updateStatus($item['id_mobil'], 'tersedia');

            $count++;
        }

        return $count;
    }

    /**
     * Auto-cancel pemesanan yang sudah dibayar tapi tidak berangkat (untuk cron job)
     */
    public function autoCancelNoDepart(): int
    {
        $yesterday = date('Y-m-d', strtotime('-1 day'));

        $toCancel = $this->where('status_pemesanan', 'dibayar')
            ->where('tanggal_mulai <', $yesterday)
            ->findAll();

        $count = 0;
        foreach ($toCancel as $item) {
            $this->update($item['id_pemesanan'], [
                'status_pemesanan' => 'dibatalkan',
                'dibatalkan_at'    => date('Y-m-d H:i:s'),
                'alasan_batal'     => 'Auto-cancel: Tidak ada keberangkatan setelah tanggal mulai.',
            ]);

            $mobilModel = new MobilModel();
            $mobilModel->updateStatus($item['id_mobil'], 'tersedia');

            $count++;
        }

        return $count;
    }

    /**
     * Ambil pemesanan berdasarkan status dengan pagination
     */
    public function getByStatus(string $status, int $perPage = 15): array
    {
        return $this->where('status_pemesanan', $status)
            ->orderBy('created_at', 'DESC')
            ->paginate($perPage);
    }
}
