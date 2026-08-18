<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id_user';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;

    protected $allowedFields = [
        'username',
        'email',
        'password',
        'nama_lengkap',
        'no_telepon',
        'alamat',
        'role',
        'foto_profil',
        'is_active',
        'last_login',
        'login_attempts',
        'locked_until',
    ];

    // Timestamps
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules = [
        'username'     => 'required|min_length[3]|max_length[50]',
        'email'        => 'required|valid_email|max_length[100]',
        'password'     => 'required|min_length[6]',
        'nama_lengkap' => 'required|min_length[3]|max_length[100]',
        'role'         => 'required|in_list[admin,operator,pelanggan,sopir]',
    ];

    protected $validationMessages = [
        'username' => [
            'required'   => 'Username harus diisi.',
            'min_length' => 'Username minimal 3 karakter.',
            'is_unique'  => 'Username sudah digunakan.',
        ],
        'email' => [
            'required'    => 'Email harus diisi.',
            'valid_email' => 'Format email tidak valid.',
            'is_unique'   => 'Email sudah terdaftar.',
        ],
    ];

    // Hashing
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    /**
     * Cari user berdasarkan username ATAU email
     */
    public function getByUsernameOrEmail(string $login): ?array
    {
        return $this->where('username', $login)
            ->orWhere('email', $login)
            ->where('is_active', 1)
            ->first();
    }

    /**
     * Cek apakah akun sedang terkunci
     */
    public function isLocked(array $user): bool
    {
        if (empty($user['locked_until'])) {
            return false;
        }
        return strtotime($user['locked_until']) > time();
    }

    /**
     * Increment login attempts, lock jika >= 5
     */
    public function recordFailedLogin(int $userId): void
    {
        $user = $this->find($userId);
        $attempts = ($user['login_attempts'] ?? 0) + 1;

        $data = ['login_attempts' => $attempts];

        if ($attempts >= 5) {
            $data['locked_until'] = date('Y-m-d H:i:s', strtotime('+15 minutes'));
            $data['login_attempts'] = 0;
        }

        $this->update($userId, $data);
    }

    /**
     * Reset login attempts setelah berhasil login
     */
    public function recordSuccessfulLogin(int $userId): void
    {
        $this->update($userId, [
            'login_attempts' => 0,
            'locked_until'   => null,
            'last_login'     => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Hash password sebelum insert/update
     */
    protected function hashPassword(array $data): array
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }

    /**
     * Dapatkan semua sopir yang tersedia
     */
    public function getSopirTersedia(): array
    {
        return $this->where('role', 'sopir')
            ->where('is_active', 1)
            ->findAll();
    }
}
