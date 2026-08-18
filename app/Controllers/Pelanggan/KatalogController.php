<?php

namespace App\Controllers\Pelanggan;

use App\Controllers\BaseController;
use App\Models\MobilModel;
use CodeIgniter\HTTP\ResponseInterface;

class KatalogController extends BaseController
{
    public function index(): string|ResponseInterface
    {
        // Pastikan hanya pelanggan
        if ($this->userRole !== 'pelanggan') {
            return $this->redirectWithMessage('dashboard', 'error', 'Halaman hanya untuk pelanggan.');
        }

        $mobilModel = new MobilModel();
        $mobil = $mobilModel
            ->select('mobil.*, jenis_mobil.nama_jenis')
            ->join('jenis_mobil', 'jenis_mobil.id_jenis = mobil.id_jenis', 'left')
            ->where('mobil.status', 'tersedia')
            ->orderBy('mobil.tarif_harian', 'ASC')
            ->findAll();

        return $this->renderView('pelanggan/katalog', [
            'title' => 'Katalog Mobil',
            'mobil' => $mobil,
        ]);
    }
}
