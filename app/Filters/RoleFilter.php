<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    /**
     * Usage: 'filter' => 'role:admin,operator'
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('auth/login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $userRole = session()->get('role');

        // Jika tidak ada argument, hanya cek login
        if (empty($arguments)) {
            return;
        }

        // Cek apakah role user ada dalam daftar yang diizinkan
        if (!in_array($userRole, $arguments)) {
            return redirect()->to('dashboard')
                ->with('error', 'Akses ditolak. Anda tidak memiliki izin untuk halaman ini.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No action needed
    }
}
