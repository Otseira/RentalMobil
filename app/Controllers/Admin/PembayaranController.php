<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PembayaranModel;
use App\Models\PemesananModel;
use App\Services\PembayaranService;
use CodeIgniter\HTTP\ResponseInterface;

class PembayaranController extends BaseController
{
    protected PembayaranModel $pembayaranModel;
    protected PembayaranService $service;

    public function __construct()
    {
        $this->pembayaranModel = new PembayaranModel();
        $this->service = new PembayaranService();
    }

    public function index(): string
    {
        $perPage = 15;
        $pembayaran = $this->pembayaranModel->getAllWithRelations();

        return $this->renderView('admin/pembayaran/index', [
            'title'      => 'Data Pembayaran',
            'pembayaran' => $pembayaran,
        ]);
    }

    public function create(int $idPemesanan): string|ResponseInterface
    {
        $pemesananModel = new PemesananModel();
        $pemesanan = $pemesananModel->getDetailWithRelations($idPemesanan);

        if (!$pemesanan || $pemesanan['status_pemesanan'] !== 'menunggu_pembayaran') {
            return $this->redirectWithMessage('pembayaran', 'error', 'Pemesanan tidak valid untuk pembayaran.');
        }

        return $this->renderView('admin/pembayaran/form', [
            'title'     => 'Proses Pembayaran',
            'pemesanan' => $pemesanan,
        ]);
    }

    public function store(int $idPemesanan)
    {
        $rules = [
            'jumlah_bayar'      => 'required|numeric|greater_than[0]',
            'metode_pembayaran' => 'required|in_list[tunai,transfer,qris]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'jumlah_bayar'      => $this->request->getPost('jumlah_bayar'),
            'metode_pembayaran' => $this->request->getPost('metode_pembayaran'),
            'keterangan'        => $this->request->getPost('keterangan'),
            'bukti_bayar'       => $this->request->getFile('bukti_bayar'),
        ];

        $result = $this->service->prosesPembayaran($idPemesanan, $data, $this->userId);

        return $this->redirectWithMessage(
            'pembayaran',
            $result['success'] ? 'success' : 'error',
            $result['message']
        );
    }

    public function kwitansi(int $id)
    {
        $pembayaran = $this->pembayaranModel
            ->select('pembayaran.*, pemesanan.kode_pemesanan, pemesanan.total_biaya, pelanggan.nama_pelanggan')
            ->join('pemesanan', 'pemesanan.id_pemesanan = pembayaran.id_pemesanan', 'left')
            ->join('pelanggan', 'pelanggan.id_pelanggan = pemesanan.id_pelanggan', 'left')
            ->where('pembayaran.id_pembayaran', $id)
            ->first();

        if (!$pembayaran) {
            return $this->redirectWithMessage('pembayaran', 'error', 'Data tidak ditemukan.');
        }

        return view('admin/pembayaran/kwitansi', [
            'title'      => 'Kwitansi Pembayaran',
            'pembayaran' => $pembayaran,
        ]);
    }
}
