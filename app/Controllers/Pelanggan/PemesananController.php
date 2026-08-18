<?php

namespace App\Controllers\Pelanggan;

use App\Controllers\BaseController;
use App\Models\PemesananModel;
use App\Models\PelangganModel;
use App\Models\MobilModel;
use App\Services\PemesananService;

class PemesananController extends BaseController
{
    protected PemesananModel $pemesananModel;
    protected PemesananService $service;

    public function __construct()
    {
        $this->pemesananModel = new PemesananModel();
        $this->service = new PemesananService();
    }

    public function index(): string
    {
        if ($this->userRole !== 'pelanggan') {
            return $this->redirectWithMessage('dashboard', 'error', 'Akses ditolak.');
        }

        $pelangganModel = new PelangganModel();
        $pelanggan = $pelangganModel->where('id_user', $this->userId)->first();

        if (!$pelanggan) {
            return $this->renderView('pelanggan/pemesanan', [
                'title'     => 'Pemesanan Saya',
                'pemesanan' => [],
            ]);
        }

        $pemesanan = $this->pemesananModel
            ->select('pemesanan.*, mobil.nama_mobil, mobil.plat_nomor')
            ->join('mobil', 'mobil.id_mobil = pemesanan.id_mobil', 'left')
            ->where('pemesanan.id_pelanggan', $pelanggan['id_pelanggan'])
            ->orderBy('pemesanan.created_at', 'DESC')
            ->findAll();

        return $this->renderView('pelanggan/pemesanan', [
            'title'     => 'Pemesanan Saya',
            'pemesanan' => $pemesanan,
        ]);
    }

    public function create(int $idMobil): string
    {
        $mobilModel = new MobilModel();
        $mobil = $mobilModel->find($idMobil);

        if (!$mobil || $mobil['status'] !== 'tersedia') {
            return $this->redirectWithMessage('pelanggan/katalog', 'error', 'Mobil tidak tersedia.');
        }

        return $this->renderView('pelanggan/pemesanan_form', [
            'title' => 'Booking Mobil',
            'mobil' => $mobil,
        ]);
    }

    /**
     * Store pemesanan pelanggan.
     * PERBAIKAN: validasi tanggal HANYA cek format di sini;
     * urutan tanggal divalidasi di Service (pesan bahasa Indonesia).
     */
    public function store()
    {
        $pelangganModel = new PelangganModel();
        $pelanggan = $pelangganModel->where('id_user', $this->userId)->first();

        if (!$pelanggan) {
            return $this->redirectWithMessage('pelanggan/katalog', 'error', 'Data pelanggan tidak ditemukan.');
        }

        // ✅ TANPA greater_than_equal_to (rule itu untuk angka, bukan tanggal)
        $rules = [
            'id_mobil'        => 'required|integer',
            'tanggal_mulai'   => 'required|valid_date[Y-m-d]',
            'tanggal_selesai' => 'required|valid_date[Y-m-d]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id_pelanggan'    => $pelanggan['id_pelanggan'],
            'id_mobil'        => $this->request->getPost('id_mobil'),
            'id_sopir'        => null,
            'tanggal_mulai'   => $this->request->getPost('tanggal_mulai'),
            'tanggal_selesai' => $this->request->getPost('tanggal_selesai'),
            'catatan'         => $this->request->getPost('catatan'),
        ];

        $result = $this->service->createPemesanan($data, $this->userId);

        if (!$result['success']) {
            // ✅ withInput() supaya tanggal tidak hilang saat pesan error tampil
            return redirect()->back()->withInput()->with('error', $result['message']);
        }

        return $this->redirectWithMessage(
            'pelanggan/pemesanan',
            'success',
            $result['message'] . ' Silakan tunggu konfirmasi pembayaran.'
        );
    }

    public function batalkan(int $id)
    {
        $pelangganModel = new PelangganModel();
        $pelanggan = $pelangganModel->where('id_user', $this->userId)->first();

        $pemesanan = $this->pemesananModel->find($id);
        if (!$pemesanan || !$pelanggan || $pemesanan['id_pelanggan'] !== $pelanggan['id_pelanggan']) {
            return $this->redirectWithMessage('pelanggan/pemesanan', 'error', 'Akses ditolak.');
        }

        $result = $this->service->batalkanPemesanan($id, 'Dibatalkan oleh pelanggan', $this->userId);

        return $this->redirectWithMessage(
            'pelanggan/pemesanan',
            $result['success'] ? 'success' : 'error',
            $result['message']
        );
    }
}
