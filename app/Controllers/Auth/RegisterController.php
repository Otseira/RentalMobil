<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Services\AuthService;

class RegisterController extends BaseController
{
    protected AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function index(): string
    {
        return view('auth/register', [
            'title' => 'Registrasi - Rental Mobil',
        ]);
    }

    public function store()
    {
        $rules = config('Validation')->register;

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'username'     => $this->request->getPost('username'),
            'email'        => $this->request->getPost('email'),
            'password'     => $this->request->getPost('password'),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'no_telepon'   => $this->request->getPost('no_telepon'),
        ];

        $result = $this->authService->register($data);

        if (!$result['success']) {
            return redirect()->back()
                ->withInput()
                ->with('error', $result['message']);
        }

        return redirect()->to('auth/login')
            ->with('success', $result['message']);
    }
}
