<?php

namespace App\Services;

use App\Models\UserModel;
use CodeIgniter\I18n\Time;

class AuthService
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Proses login dengan rate limiting
     */
    public function attemptLogin(string $login, string $password): array
    {
        $user = $this->userModel->getByUsernameOrEmail($login);

        // User tidak ditemukan
        if (!$user) {
            return [
                'success' => false,
                'message' => 'Username/Email atau password salah.',
            ];
        }

        // Cek apakah akun terkunci
        if ($this->userModel->isLocked($user)) {
            $lockedUntil = date('H:i', strtotime($user['locked_until']));
            return [
                'success' => false,
                'message' => "Akun terkunci. Coba lagi setelah {$lockedUntil}.",
            ];
        }

        // Verifikasi password
        if (!password_verify($password, $user['password'])) {
            $this->userModel->recordFailedLogin($user['id_user']);

            $remaining = 5 - (($user['login_attempts'] ?? 0) + 1);
            $msg = 'Username/Email atau password salah.';
            if ($remaining > 0 && $remaining <= 3) {
                $msg .= " Sisa percobaan: {$remaining}.";
            }

            return ['success' => false, 'message' => $msg];
        }

        // Cek akun aktif
        if (!$user['is_active']) {
            return [
                'success' => false,
                'message' => 'Akun Anda tidak aktif. Hubungi administrator.',
            ];
        }

        // Login berhasil
        $this->userModel->recordSuccessfulLogin($user['id_user']);

        return [
            'success' => true,
            'user'    => $user,
        ];
    }

    /**
     * Set session data setelah login berhasil
     */
    public function setSession(array $user): void
    {
        session()->set([
            'logged_in'  => true,
            'id_user'    => $user['id_user'],
            'username'   => $user['username'],
            'nama'       => $user['nama_lengkap'],
            'email'      => $user['email'],
            'role'       => $user['role'],
            'foto'       => $user['foto_profil'],
        ]);
    }

    /**
     * Destroy session (logout)
     */
    public function logout(): void
    {
        session()->destroy();
    }

    /**
     * Register user baru
     */
    public function register(array $data): array
    {
        try {
            $userId = $this->userModel->insert([
                'username'     => $data['username'],
                'email'        => $data['email'],
                'password'     => $data['password'],
                'nama_lengkap' => $data['nama_lengkap'],
                'no_telepon'   => $data['no_telepon'] ?? null,
                'role'         => 'pelanggan',
                'is_active'    => 1,
            ]);

            if (!$userId) {
                return [
                    'success' => false,
                    'message' => 'Gagal mendaftar. Silakan coba lagi.',
                    'errors'  => $this->userModel->errors(),
                ];
            }

            // Buat data pelanggan otomatis
            $pelangganModel = new \App\Models\PelangganModel();
            $pelangganModel->insert([
                'id_user'        => $userId,
                'nama_pelanggan' => $data['nama_lengkap'],
                'no_telepon'     => $data['no_telepon'] ?? '',
                'email'          => $data['email'],
            ]);

            return ['success' => true, 'message' => 'Registrasi berhasil! Silakan login.'];
        } catch (\Exception $e) {
            log_message('error', 'Register error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan. Silakan coba lagi.',
            ];
        }
    }
}
