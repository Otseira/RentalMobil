<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PelangganModel;
use CodeIgniter\HTTP\ResponseInterface;

class PelangganController extends BaseController
{
    protected PelangganModel $pelangganModel;

    public function __construct()
    {
        $this->pelangganModel = new PelangganModel();
    }

    public function index(): string
    {
        $perPage = 15;
        $pelanggan = $this->pelangganModel->orderBy('nama_pelanggan', 'ASC')->paginate($perPage);
        $pager = $this->pelangganModel->pager;

        return $this->renderView('admin/pelanggan/index', [
            'title'     => 'Data Pelanggan',
            'pelanggan' => $pelanggan,
            'pager'     => $pager,
        ]);
    }

    public function create(): string
    {
        return $this->renderView('admin/pelanggan/form', [
            'title'     => 'Tambah Pelanggan',
            'action'    => 'create',
            'pelanggan' => null,
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_pelanggan' => 'required|min_length[3]|max_length[100]',
            'no_telepon'     => 'required|max_length[20]',
            'email'          => 'permit_empty|valid_email',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->pelangganModel->insert([
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
            'no_telepon'     => $this->request->getPost('no_telepon'),
            'email'          => $this->request->getPost('email'),
            'alamat'         => $this->request->getPost('alamat'),
            'no_ktp'         => $this->request->getPost('no_ktp'),
            'no_sim'         => $this->request->getPost('no_sim'),
        ]);

        return $this->redirectWithMessage('pelanggan', 'success', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(int $id): string|ResponseInterface
    {
        $pelanggan = $this->pelangganModel->find($id);

        if (!$pelanggan) {
            return $this->redirectWithMessage('pelanggan', 'error', 'Pelanggan tidak ditemukan.');
        }

        return $this->renderView('admin/pelanggan/form', [
            'title'     => 'Edit Pelanggan',
            'action'    => 'edit',
            'pelanggan' => $pelanggan,
        ]);
    }

    public function update(int $id)
    {
        $rules = [
            'nama_pelanggan' => 'required|min_length[3]|max_length[100]',
            'no_telepon'     => 'required|max_length[20]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->pelangganModel->update($id, [
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
            'no_telepon'     => $this->request->getPost('no_telepon'),
            'email'          => $this->request->getPost('email'),
            'alamat'         => $this->request->getPost('alamat'),
            'no_ktp'         => $this->request->getPost('no_ktp'),
            'no_sim'         => $this->request->getPost('no_sim'),
        ]);

        return $this->redirectWithMessage('pelanggan', 'success', 'Pelanggan berhasil diupdate.');
    }

    public function delete(int $id)
    {
        $this->pelangganModel->delete($id);
        return $this->redirectWithMessage('pelanggan', 'success', 'Pelanggan berhasil dihapus.');
    }
}
