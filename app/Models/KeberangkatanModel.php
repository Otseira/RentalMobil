<?php

namespace App\Models;

use CodeIgniter\Model;

class KeberangkatanModel extends Model
{
    protected $table            = 'keberangkatan';
    protected $primaryKey       = 'id_keberangkatan';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields = [
        'id_pemesanan',
        'tanggal_berangkat',
        'lokasi_berangkat',
        'kondisi_mobil',
        'foto_berangkat',
        'keterangan',
        'dicatat_oleh',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    protected $validationRules = [
        'id_pemesanan'      => 'required|integer',
        'tanggal_berangkat' => 'required|valid_date',
    ];

    /**
     * Ambil semua keberangkatan dengan relasi
     */
    public function getAllWithRelations(): array
    {
        return $this->select('
                keberangkatan.*,
                pemesanan.kode_pemesanan,
                pemesanan.tanggal_mulai,
                pemesanan.tanggal_selesai,
                pelanggan.nama_pelanggan,
                mobil.nama_mobil,
                mobil.plat_nomor,
                sopir.nama_lengkap as nama_sopir,
                recorder.nama_lengkap as nama_pencatat
            ')
            ->join('pemesanan', 'pemesanan.id_pemesanan = keberangkatan.id_pemesanan', 'left')
            ->join('pelanggan', 'pelanggan.id_pelanggan = pemesanan.id_pelanggan', 'left')
            ->join('mobil', 'mobil.id_mobil = pemesanan.id_mobil', 'left')
            ->join('users as sopir', 'sopir.id_user = pemesanan.id_sopir', 'left')
            ->join('users as recorder', 'recorder.id_user = keberangkatan.dicatat_oleh', 'left')
            ->orderBy('keberangkatan.tanggal_berangkat', 'DESC')
            ->findAll();
    }

    /**
     * Cek apakah pemesanan sudah memiliki catatan keberangkatan
     */
    public function existsForPemesanan(int $idPemesanan): bool
    {
        return $this->where('id_pemesanan', $idPemesanan)->countAllResults() > 0;
    }
}
