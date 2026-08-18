<?php

namespace App\Models;

use CodeIgniter\Model;

class MobilModel extends Model
{
    protected $table            = 'mobil';
    protected $primaryKey       = 'id_mobil';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;

    protected $allowedFields = [
        'id_jenis',
        'nama_mobil',
        'plat_nomor',
        'tahun',
        'warna',
        'kapasitas',
        'tarif_harian',
        'status',
        'foto',
        'keterangan',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'nama_mobil'   => 'required|min_length[2]|max_length[100]',
        'plat_nomor'   => 'required|max_length[20]',
        'id_jenis'     => 'required|integer',
        'tarif_harian' => 'required|numeric|greater_than[0]',
    ];

    /**
     * Ambil semua mobil dengan nama jenis
     */
    public function getAllWithJenis(): array
    {
        return $this->select('mobil.*, jenis_mobil.nama_jenis')
            ->join('jenis_mobil', 'jenis_mobil.id_jenis = mobil.id_jenis', 'left')
            ->orderBy('mobil.nama_mobil', 'ASC')
            ->findAll();
    }

    /**
     * Ambil mobil yang tersedia pada rentang tanggal tertentu
     */
    public function getMobilTersedia(string $tglMulai, string $tglSelesai): array
    {
        $subQuery = $this->db->table('pemesanan')
            ->select('id_mobil')
            ->where('status_pemesanan !=', 'dibatalkan')
            ->where('status_pemesanan !=', 'expired')
            ->where('status_pemesanan !=', 'selesai')
            ->groupStart()
            ->where('tanggal_mulai <=', $tglSelesai)
            ->where('tanggal_selesai >=', $tglMulai)
            ->groupEnd()
            ->getCompiledSelect();

        return $this->select('mobil.*, jenis_mobil.nama_jenis')
            ->join('jenis_mobil', 'jenis_mobil.id_jenis = mobil.id_jenis', 'left')
            ->where('mobil.status', 'tersedia')
            ->where("mobil.id_mobil NOT IN ($subQuery)", null, false)
            ->orderBy('mobil.nama_mobil', 'ASC')
            ->findAll();
    }

    /**
     * Update status mobil
     */
    public function updateStatus(int $idMobil, string $status): bool
    {
        return $this->update($idMobil, ['status' => $status]);
    }
}
