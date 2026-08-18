<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Services\AuthService;

class LoginController extends BaseController
{
    protected AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function index(): string
    {
        return view('auth/login', [
            'title' => 'Login - Rental Mobil',
        ]);
    }

    public function login()
    {
        // Validasi input
        $rules = config('Validation')->login;

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $login    = $this->request->getPost('login');
        $password = $this->request->getPost('password');

        // Attempt login via service
        $result = $this->authService->attemptLogin($login, $password);

        if (!$result['success']) {
            return redirect()->back()
                ->withInput()
                ->with('error', $result['message']);
        }

        // Set session
        $this->authService->setSession($result['user']);

        // Redirect berdasarkan role
        $role = $result['user']['role'];
        $redirectMap = [
            'admin'     => 'dashboard',
            'operator'  => 'dashboard',
            'pelanggan' => 'pelanggan/katalog',
            'sopir'     => 'sopir/jadwal',
        ];

        $redirectTo = $redirectMap[$role] ?? 'dashboard';

        return redirect()->to($redirectTo)
            ->with('success', 'Selamat datang, ' . $result['user']['nama_lengkap'] . '!');
    }

    public function logout()
    {
        $this->authService->logout();

        return redirect()->to('auth/login')
            ->with('success', 'Anda berhasil logout.');
    }
}
