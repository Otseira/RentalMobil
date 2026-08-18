<?php

namespace App\Controllers\Pelanggan;

use App\Controllers\BaseController;
use App\Models\PemesananModel;
use App\Models\PelangganModel;
use App\Services\PembayaranService;

class PembayaranController extends BaseController
{
    protected PemesananModel $pemesananModel;
    protected PembayaranService $service;

    public function __construct()
    {
        $this->pemesananModel = new PemesananModel();
        $this->service = new PembayaranService();
    }

    private function milikku(int $idPemesanan): ?array
    {
        if ($this->userRole !== 'pelanggan') return null;
        $pelanggan = (new PelangganModel())->where('id_user', $this->userId)->first();
        if (!$pelanggan) return null;
        $p = $this->pemesananModel->getDetailWithRelations($idPemesanan);
        return ($p && $p['id_pelanggan'] == $pelanggan['id_pelanggan']) ? $p : null;
    }

    public function create(int $idPemesanan)
    {
        $p = $this->milikku($idPemesanan);
        if (!$p) return $this->redirectWithMessage('pelanggan/pemesanan', 'error', 'Akses ditolak.');
        if ($p['status_pemesanan'] !== 'menunggu_pembayaran') {
            return $this->redirectWithMessage('pelanggan/pemesanan', 'error', 'Pembayaran tidak tersedia untuk status ini.');
        }
        return $this->renderView('pelanggan/pembayaran/form', [
            'title'     => 'Pembayaran Pemesanan',
            'pemesanan' => $p,
        ]);
    }

    public function store(int $idPemesanan)
    {
        $p = $this->milikku($idPemesanan);
        if (!$p) return $this->redirectWithMessage('pelanggan/pemesanan', 'error', 'Akses ditolak.');

        $rules = [
            'jumlah_bayar'      => 'required|numeric|greater_than[0]',
            'metode_pembayaran' => 'required|in_list[transfer,qris]',
            'bukti_bayar'       => 'uploaded[bukti_bayar]|is_image[bukti_bayar]|mime_in[bukti_bayar,image/jpg,image/jpeg,image/png]|max_size[bukti_bayar,2048]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = [
            'jumlah_bayar'      => $this->request->getPost('jumlah_bayar'),
            'metode_pembayaran' => $this->request->getPost('metode_pembayaran'),
            'keterangan'        => $this->request->getPost('keterangan'),
            'bukti_bayar'       => $this->request->getFile('bukti_bayar'),
        ];
        $result = $this->service->prosesPembayaranPelanggan($idPemesanan, $data, $this->userId);
        return $this->redirectWithMessage('pelanggan/pemesanan', $result['success'] ? 'success' : 'error', $result['message']);
    }
}
