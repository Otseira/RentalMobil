<?php

namespace App\Models;

use CodeIgniter\Model;

class JenisMobilModel extends Model
{
    protected $table            = 'jenis_mobil';
    protected $primaryKey       = 'id_jenis';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields = ['nama_jenis', 'deskripsi'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'nama_jenis' => 'required|min_length[2]|max_length[50]|is_unique[jenis_mobil.nama_jenis]',
    ];

    /**
     * Cek apakah jenis mobil masih memiliki mobil
     */
    public function hasMobil(int $idJenis): bool
    {
        $mobilModel = new MobilModel();
        return $mobilModel->where('id_jenis', $idJenis)->countAllResults() > 0;
    }
}
