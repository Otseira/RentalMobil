<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\JenisMobilModel;
use CodeIgniter\HTTP\ResponseInterface;

class JenisMobilController extends BaseController
{
    protected JenisMobilModel $jenisModel;

    public function __construct()
    {
        $this->jenisModel = new JenisMobilModel();
    }

    public function index(): string
    {
        $jenis = $this->jenisModel->orderBy('nama_jenis', 'ASC')->findAll();

        return $this->renderView('admin/jenis_mobil/index', [
            'title' => 'Jenis Mobil',
            'jenis' => $jenis,
        ]);
    }

    public function create(): string
    {
        return $this->renderView('admin/jenis_mobil/form', [
            'title'  => 'Tambah Jenis Mobil',
            'action' => 'create',
            'jenis'  => null,
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_jenis' => 'required|min_length[2]|max_length[50]|is_unique[jenis_mobil.nama_jenis]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->jenisModel->insert([
            'nama_jenis' => $this->request->getPost('nama_jenis'),
            'deskripsi'  => $this->request->getPost('deskripsi'),
        ]);

        return $this->redirectWithMessage('jenis-mobil', 'success', 'Jenis mobil berhasil ditambahkan.');
    }

    public function edit(int $id): string|ResponseInterface
    {
        $jenis = $this->jenisModel->find($id);
        if (!$jenis) {
            return $this->redirectWithMessage('jenis-mobil', 'error', 'Data tidak ditemukan.');
        }

        return $this->renderView('admin/jenis_mobil/form', [
            'title'  => 'Edit Jenis Mobil',
            'action' => 'edit',
            'jenis'  => $jenis,
        ]);
    }

    public function update(int $id)
    {
        $rules = [
            'nama_jenis' => "required|min_length[2]|is_unique[jenis_mobil.nama_jenis,id_jenis,{$id}]",
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->jenisModel->update($id, [
            'nama_jenis' => $this->request->getPost('nama_jenis'),
            'deskripsi'  => $this->request->getPost('deskripsi'),
        ]);

        return $this->redirectWithMessage('jenis-mobil', 'success', 'Jenis mobil berhasil diupdate.');
    }

    public function delete(int $id)
    {
        if ($this->jenisModel->hasMobil($id)) {
            return $this->redirectWithMessage('jenis-mobil', 'error', 'Tidak bisa dihapus, masih ada mobil dengan jenis ini.');
        }

        $this->jenisModel->delete($id);
        return $this->redirectWithMessage('jenis-mobil', 'success', 'Jenis mobil berhasil dihapus.');
    }
}
