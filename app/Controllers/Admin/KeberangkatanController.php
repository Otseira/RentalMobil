<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KeberangkatanModel;
use App\Models\PemesananModel;
use CodeIgniter\HTTP\ResponseInterface;

class KeberangkatanController extends BaseController
{
    protected KeberangkatanModel $keberangkatanModel;

    public function __construct()
    {
        $this->keberangkatanModel = new KeberangkatanModel();
    }

    public function index(): string
    {
        $keberangkatan = $this->keberangkatanModel->getAllWithRelations();

        return $this->renderView('admin/keberangkatan/index', [
            'title'         => 'Data Keberangkatan',
            'keberangkatan' => $keberangkatan,
        ]);
    }

    public function create(int $idPemesanan): string|ResponseInterface
    {
        $pemesananModel = new PemesananModel();
        $pemesanan = $pemesananModel->getDetailWithRelations($idPemesanan);

        if (!$pemesanan || $pemesanan['status_pemesanan'] !== 'dibayar') {
            return $this->redirectWithMessage('keberangkatan', 'error', 'Pemesanan harus dalam status "Dibayar".');
        }

        return $this->renderView('admin/keberangkatan/form', [
            'title'     => 'Catat Keberangkatan',
            'pemesanan' => $pemesanan,
        ]);
    }

    public function store(int $idPemesanan)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $pemesananModel = new PemesananModel();
            $pemesanan = $pemesananModel->find($idPemesanan);

            if (!$pemesanan || $pemesanan['status_pemesanan'] !== 'dibayar') {
                return $this->redirectWithMessage('keberangkatan', 'error', 'Pemesanan tidak valid.');
            }

            if ($this->keberangkatanModel->existsForPemesanan($idPemesanan)) {
                return $this->redirectWithMessage('keberangkatan', 'error', 'Keberangkatan sudah dicatat.');
            }

            // Handle foto
            $fotoBerangkat = null;
            $foto = $this->request->getFile('foto_berangkat');
            if ($foto && $foto->isValid() && !$foto->hasMoved()) {
                $fotoBerangkat = $foto->getRandomName();
                $foto->move(WRITEPATH . '../public/uploads/keberangkatan/', $fotoBerangkat);
            }

            $this->keberangkatanModel->insert([
                'id_pemesanan'      => $idPemesanan,
                'tanggal_berangkat' => $this->request->getPost('tanggal_berangkat') ?: date('Y-m-d H:i:s'),
                'lokasi_berangkat'  => $this->request->getPost('lokasi_berangkat'),
                'kondisi_mobil'     => $this->request->getPost('kondisi_mobil'),
                'foto_berangkat'    => $fotoBerangkat,
                'keterangan'        => $this->request->getPost('keterangan'),
                'dicatat_oleh'      => $this->userId,
            ]);

            // Update status pemesanan
            $pemesananModel->update($idPemesanan, [
                'status_pemesanan' => 'berangkat',
            ]);

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('DB Error');
            }

            return $this->redirectWithMessage('keberangkatan', 'success', 'Keberangkatan berhasil dicatat.');
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Keberangkatan error: ' . $e->getMessage());
            return $this->redirectWithMessage('keberangkatan', 'error', 'Gagal mencatat keberangkatan.');
        }
    }
}
