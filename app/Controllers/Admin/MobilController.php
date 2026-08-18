<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MobilModel;
use App\Models\JenisMobilModel;
use CodeIgniter\HTTP\ResponseInterface;

class MobilController extends BaseController
{
    protected MobilModel $mobilModel;

    public function __construct()
    {
        $this->mobilModel = new MobilModel();
    }

    public function index(): string
    {
        $perPage = 15;
        $mobil = $this->mobilModel
            ->select('mobil.*, jenis_mobil.nama_jenis')
            ->join('jenis_mobil', 'jenis_mobil.id_jenis = mobil.id_jenis', 'left')
            ->orderBy('mobil.nama_mobil', 'ASC')
            ->paginate($perPage);

        $pager = $this->mobilModel->pager;

        return $this->renderView('admin/mobil/index', [
            'title' => 'Data Mobil',
            'mobil' => $mobil,
            'pager' => $pager,
        ]);
    }

    public function create(): string
    {
        $jenisModel = new JenisMobilModel();

        return $this->renderView('admin/mobil/form', [
            'title'      => 'Tambah Mobil',
            'action'     => 'create',
            'mobil'      => null,
            'jenisMobil' => $jenisModel->findAll(),
        ]);
    }

    public function store()
    {
        $rules = config('Validation')->mobil;

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Handle foto
        $fotoName = null;
        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $fotoName = $foto->getRandomName();
            $foto->move(WRITEPATH . '../public/uploads/mobil/', $fotoName);
        }

        $this->mobilModel->insert([
            'id_jenis'     => $this->request->getPost('id_jenis'),
            'nama_mobil'   => $this->request->getPost('nama_mobil'),
            'plat_nomor'   => $this->request->getPost('plat_nomor'),
            'tahun'        => $this->request->getPost('tahun'),
            'warna'        => $this->request->getPost('warna'),
            'kapasitas'    => $this->request->getPost('kapasitas'),
            'tarif_harian' => $this->request->getPost('tarif_harian'),
            'status'       => 'tersedia',
            'foto'         => $fotoName,
            'keterangan'   => $this->request->getPost('keterangan'),
        ]);

        return $this->redirectWithMessage('mobil', 'success', 'Mobil berhasil ditambahkan.');
    }

    public function edit(int $id): string|ResponseInterface
    {
        $mobil = $this->mobilModel->find($id);
        if (!$mobil) {
            return $this->redirectWithMessage('mobil', 'error', 'Mobil tidak ditemukan.');
        }

        $jenisModel = new JenisMobilModel();

        return $this->renderView('admin/mobil/form', [
            'title'      => 'Edit Mobil',
            'action'     => 'edit',
            'mobil'      => $mobil,
            'jenisMobil' => $jenisModel->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $isAdmin = ($this->userRole === 'admin');

        $rules = [
            'nama_mobil' => 'required|min_length[2]|max_length[100]',
            'plat_nomor' => "required|max_length[20]|is_unique[mobil.plat_nomor,id_mobil,{$id}]",
            'id_jenis'   => 'required|integer',
        ];
        // Tarif hanya divalidasi & diterima dari admin
        if ($isAdmin) {
            $rules['tarif_harian'] = 'required|numeric|greater_than[0]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id_jenis'   => $this->request->getPost('id_jenis'),
            'nama_mobil' => $this->request->getPost('nama_mobil'),
            'plat_nomor' => $this->request->getPost('plat_nomor'),
            'tahun'      => $this->request->getPost('tahun'),
            'warna'      => $this->request->getPost('warna'),
            'kapasitas'  => $this->request->getPost('kapasitas'),
            'keterangan' => $this->request->getPost('keterangan'),
        ];

        // 🔒 Operator tidak dapat mengubah tarif (abaikan input-nya)
        if ($isAdmin) {
            $data['tarif_harian'] = $this->request->getPost('tarif_harian');
        }

        // Handle foto baru
        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $mobilLama = $this->mobilModel->find($id);
            if ($mobilLama['foto'] && file_exists(WRITEPATH . '../public/uploads/mobil/' . $mobilLama['foto'])) {
                unlink(WRITEPATH . '../public/uploads/mobil/' . $mobilLama['foto']);
            }
            $data['foto'] = $foto->getRandomName();
            $foto->move(WRITEPATH . '../public/uploads/mobil/', $data['foto']);
        }

        $this->mobilModel->update($id, $data);

        return $this->redirectWithMessage('mobil', 'success', 'Mobil berhasil diupdate.');
    }

    public function delete(int $id)
    {
        $mobil = $this->mobilModel->find($id);
        if ($mobil && $mobil['status'] === 'disewa') {
            return $this->redirectWithMessage('mobil', 'error', 'Mobil sedang disewa, tidak bisa dihapus.');
        }

        $this->mobilModel->delete($id);
        return $this->redirectWithMessage('mobil', 'success', 'Mobil berhasil dihapus.');
    }
}
