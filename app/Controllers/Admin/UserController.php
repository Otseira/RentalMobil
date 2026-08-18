<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class UserController extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index(): string
    {
        $perPage = 15;
        $users = $this->userModel->orderBy('created_at', 'DESC')->paginate($perPage);
        $pager = $this->userModel->pager;

        return $this->renderView('admin/users/index', [
            'title' => 'Manajemen User',
            'users' => $users,
            'pager' => $pager,
        ]);
    }

    public function create(): string
    {
        return $this->renderView('admin/users/form', [
            'title'  => 'Tambah User',
            'action' => 'create',
            'user'   => null,
        ]);
    }

    public function store()
    {
        $rules = [
            'username'     => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'email'        => 'required|valid_email|is_unique[users.email]',
            'password'     => 'required|min_length[6]',
            'nama_lengkap' => 'required|min_length[3]',
            'role'         => 'required|in_list[admin,operator,pelanggan,sopir]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->insert([
            'username'     => $this->request->getPost('username'),
            'email'        => $this->request->getPost('email'),
            'password'     => $this->request->getPost('password'),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'no_telepon'   => $this->request->getPost('no_telepon'),
            'alamat'       => $this->request->getPost('alamat'),
            'role'         => $this->request->getPost('role'),
            'is_active'    => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return $this->redirectWithMessage('users', 'success', 'User berhasil ditambahkan.');
    }

    public function edit(int $id): string|ResponseInterface
    {
        $user = $this->userModel->find($id);

        if (!$user) {
            return $this->redirectWithMessage('users', 'error', 'User tidak ditemukan.');
        }

        unset($user['password']); // Jangan tampilkan password

        return $this->renderView('admin/users/form', [
            'title'  => 'Edit User',
            'action' => 'edit',
            'user'   => $user,
        ]);
    }

    public function update(int $id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return $this->redirectWithMessage('users', 'error', 'User tidak ditemukan.');
        }

        $rules = [
            'username'     => "required|min_length[3]|is_unique[users.username,id_user,{$id}]",
            'email'        => "required|valid_email|is_unique[users.email,id_user,{$id}]",
            'nama_lengkap' => 'required|min_length[3]',
            'role'         => 'required|in_list[admin,operator,pelanggan,sopir]',
        ];

        // Password opsional saat edit
        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'username'     => $this->request->getPost('username'),
            'email'        => $this->request->getPost('email'),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'no_telepon'   => $this->request->getPost('no_telepon'),
            'alamat'       => $this->request->getPost('alamat'),
            'role'         => $this->request->getPost('role'),
            'is_active'    => $this->request->getPost('is_active') ? 1 : 0,
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = $this->request->getPost('password');
        }

        $this->userModel->update($id, $data);

        return $this->redirectWithMessage('users', 'success', 'User berhasil diupdate.');
    }

    public function delete(int $id)
    {
        // Jangan hapus diri sendiri
        if ($id === $this->userId) {
            return $this->redirectWithMessage('users', 'error', 'Tidak bisa menghapus akun sendiri.');
        }

        $this->userModel->delete($id); // Soft delete

        return $this->redirectWithMessage('users', 'success', 'User berhasil dihapus.');
    }

    /**
     * Halaman profil
     */
    public function profil(): string
    {
        $user = $this->userModel->find($this->userId);
        unset($user['password']);

        return $this->renderView('admin/users/profil', [
            'title' => 'Profil Saya',
            'user'  => $user,
        ]);
    }

    public function updateProfil()
    {
        $rules = [
            'nama_lengkap' => 'required|min_length[3]',
            'no_telepon'   => 'permit_empty|max_length[20]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->update($this->userId, [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'no_telepon'   => $this->request->getPost('no_telepon'),
            'alamat'       => $this->request->getPost('alamat'),
        ]);

        // Update session
        session()->set('nama', $this->request->getPost('nama_lengkap'));

        return $this->redirectWithMessage('profil', 'success', 'Profil berhasil diupdate.');
    }

    public function gantiPassword()
    {
        $rules = [
            'password_lama' => 'required',
            'password_baru' => 'required|min_length[6]',
            'password_konfirmasi' => 'required|matches[password_baru]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $user = $this->userModel->find($this->userId);

        if (!password_verify($this->request->getPost('password_lama'), $user['password'])) {
            return redirect()->back()->with('error', 'Password lama salah.');
        }

        $this->userModel->update($this->userId, [
            'password' => $this->request->getPost('password_baru'),
        ]);

        return $this->redirectWithMessage('profil', 'success', 'Password berhasil diganti.');
    }
}
