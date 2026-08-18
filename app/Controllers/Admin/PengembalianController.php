<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PengembalianModel;
use App\Models\PemesananModel;
use App\Services\PengembalianService;
use CodeIgniter\HTTP\ResponseInterface;

class PengembalianController extends BaseController
{
    protected PengembalianModel $pengembalianModel;
    protected PengembalianService $service;

    public function __construct()
    {
        $this->pengembalianModel = new PengembalianModel();
        $this->service = new PengembalianService();
    }

    public function index(): string
    {
        $pengembalian = $this->pengembalianModel->getAllWithRelations();

        return $this->renderView('admin/pengembalian/index', [
            'title'        => 'Data Pengembalian',
            'pengembalian' => $pengembalian,
        ]);
    }

    public function create(int $idPemesanan): string|ResponseInterface
    {
        $pemesananModel = new PemesananModel();
        $pemesanan = $pemesananModel->getDetailWithRelations($idPemesanan);

        if (!$pemesanan || !in_array($pemesanan['status_pemesanan'], ['berangkat', 'berlangsung'])) {
            return $this->redirectWithMessage('pengembalian', 'error', 'Pemesanan harus dalam status berangkat/berlangsung.');
        }

        return $this->renderView('admin/pengembalian/form', [
            'title'     => 'Proses Pengembalian',
            'pemesanan' => $pemesanan,
        ]);
    }

    public function store(int $idPemesanan)
    {
        $data = [
            'tanggal_kembali' => $this->request->getPost('tanggal_kembali') ?: date('Y-m-d'),
            'kondisi_mobil'   => $this->request->getPost('kondisi_mobil'),
            'keterangan'      => $this->request->getPost('keterangan'),
            'foto_kembali'    => $this->request->getFile('foto_kembali'),
        ];

        $result = $this->service->prosesPengembalian($idPemesanan, $data, $this->userId);

        return $this->redirectWithMessage(
            'pengembalian',
            $result['success'] ? 'success' : 'error',
            $result['message']
        );
    }
}
