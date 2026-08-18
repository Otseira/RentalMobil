<?php

namespace App\Models;

use CodeIgniter\Model;

class PelangganModel extends Model
{
    protected $table            = 'pelanggan';
    protected $primaryKey       = 'id_pelanggan';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;

    protected $allowedFields = [
        'id_user',
        'nama_pelanggan',
        'no_telepon',
        'email',
        'alamat',
        'no_ktp',
        'no_sim',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'nama_pelanggan' => 'required|min_length[3]|max_length[100]',
        'no_telepon'     => 'required|max_length[20]',
    ];

    /**
     * Ambil semua pelanggan dengan data user (jika ada)
     */
    public function getAllWithUser(): array
    {
        return $this->select('pelanggan.*, users.username, users.email as user_email')
            ->join('users', 'users.id_user = pelanggan.id_user', 'left')
            ->orderBy('pelanggan.nama_pelanggan', 'ASC')
            ->findAll();
    }
}
