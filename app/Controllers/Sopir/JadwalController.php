<?php

namespace App\Controllers\Sopir;

use App\Controllers\BaseController;
use App\Models\PemesananModel;
use CodeIgniter\HTTP\ResponseInterface;

class JadwalController extends BaseController
{
    public function index(): string|ResponseInterface
    {
        if ($this->userRole !== 'sopir') {
            return $this->redirectWithMessage('dashboard', 'error', 'Halaman hanya untuk sopir.');
        }

        $pemesananModel = new PemesananModel();

        $jadwal = $pemesananModel
            ->select('
                pemesanan.*,
                pelanggan.nama_pelanggan,
                pelanggan.no_telepon as telepon_pelanggan,
                mobil.nama_mobil,
                mobil.plat_nomor
            ')
            ->join('pelanggan', 'pelanggan.id_pelanggan = pemesanan.id_pelanggan', 'left')
            ->join('mobil', 'mobil.id_mobil = pemesanan.id_mobil', 'left')
            ->where('pemesanan.id_sopir', $this->userId)
            ->whereIn('pemesanan.status_pemesanan', ['dibayar', 'berangkat', 'berlangsung'])
            ->orderBy('pemesanan.tanggal_mulai', 'ASC')
            ->findAll();

        return $this->renderView('sopir/jadwal', [
            'title'  => 'Jadwal Saya',
            'jadwal' => $jadwal,
        ]);
    }

    public function detail(int $id): string|ResponseInterface
    {
        $pemesananModel = new PemesananModel();
        $pemesanan = $pemesananModel->getDetailWithRelations($id);

        if (!$pemesanan || $pemesanan['id_sopir'] != $this->userId) {
            return $this->redirectWithMessage('sopir/jadwal', 'error', 'Akses ditolak.');
        }

        return $this->renderView('sopir/jadwal_detail', [
            'title'     => 'Detail Jadwal',
            'pemesanan' => $pemesanan,
        ]);
    }
}
