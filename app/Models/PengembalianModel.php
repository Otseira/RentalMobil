<?php

namespace App\Models;

use CodeIgniter\Model;

class PengembalianModel extends Model
{
    protected $table            = 'pengembalian';
    protected $primaryKey       = 'id_pengembalian';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields = [
        'id_pemesanan',
        'tanggal_kembali',
        'tanggal_kembali_seharusnya',
        'terlambat_hari',
        'denda',
        'refund',
        'kondisi_mobil',
        'foto_kembali',
        'keterangan',
        'dicatat_oleh',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    protected $validationRules = [
        'id_pemesanan'    => 'required|integer',
        'tanggal_kembali' => 'required|valid_date',
    ];

    /**
     * Ambil semua pengembalian dengan relasi
     */
    public function getAllWithRelations(): array
    {
        return $this->select('
                pengembalian.*,
                pemesanan.kode_pemesanan,
                pemesanan.total_biaya,
                pemesanan.tanggal_selesai as tgl_selesai_pesan,
                pelanggan.nama_pelanggan,
                mobil.nama_mobil,
                mobil.plat_nomor,
                recorder.nama_lengkap as nama_pencatat
            ')
            ->join('pemesanan', 'pemesanan.id_pemesanan = pengembalian.id_pemesanan', 'left')
            ->join('pelanggan', 'pelanggan.id_pelanggan = pemesanan.id_pelanggan', 'left')
            ->join('mobil', 'mobil.id_mobil = pemesanan.id_mobil', 'left')
            ->join('users as recorder', 'recorder.id_user = pengembalian.dicatat_oleh', 'left')
            ->orderBy('pengembalian.tanggal_kembali', 'DESC')
            ->findAll();
    }

    /**
     * Cek apakah pemesanan sudah dikembalikan
     */
    public function existsForPemesanan(int $idPemesanan): bool
    {
        return $this->where('id_pemesanan', $idPemesanan)->countAllResults() > 0;
    }
}
