<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PemesananModel;
use App\Models\PelangganModel;
use App\Models\MobilModel;
use App\Models\UserModel;
use App\Services\PemesananService;
use CodeIgniter\HTTP\ResponseInterface;

class PemesananController extends BaseController
{
    protected PemesananModel $pemesananModel;
    protected PemesananService $service;

    public function __construct()
    {
        $this->pemesananModel = new PemesananModel();
        $this->service = new PemesananService();
    }

    /**
     * Listing dengan pagination
     */
    public function index(): string
    {
        $perPage = 15;
        $page = $this->request->getGet('page') ?? 1;
        $status = $this->request->getGet('status');

        $builder = $this->pemesananModel
            ->select('
                pemesanan.*,
                pelanggan.nama_pelanggan,
                mobil.nama_mobil,
                mobil.plat_nomor,
                jenis_mobil.nama_jenis
            ')
            ->join('pelanggan', 'pelanggan.id_pelanggan = pemesanan.id_pelanggan', 'left')
            ->join('mobil', 'mobil.id_mobil = pemesanan.id_mobil', 'left')
            ->join('jenis_mobil', 'jenis_mobil.id_jenis = mobil.id_jenis', 'left');

        if ($status) {
            $builder->where('pemesanan.status_pemesanan', $status);
        }

        $pemesanan = $builder->orderBy('pemesanan.created_at', 'DESC')
            ->paginate($perPage, 'pemesanan');

        $pager = $this->pemesananModel->pager;

        return $this->renderView('admin/pemesanan/index', [
            'title'     => 'Data Pemesanan',
            'pemesanan' => $pemesanan,
            'pager'     => $pager,
            'status'    => $status,
        ]);
    }

    /**
     * Form create
     */
    public function create(): string
    {
        $pelangganModel = new PelangganModel();
        $mobilModel = new MobilModel();
        $userModel = new UserModel();

        return $this->renderView('admin/pemesanan/form', [
            'title'     => 'Tambah Pemesanan',
            'pelanggan' => $pelangganModel->orderBy('nama_pelanggan', 'ASC')->findAll(),
            'mobil'     => $mobilModel->where('status', 'tersedia')->findAll(),
            'sopir'     => $userModel->getSopirTersedia(),
            'action'    => 'create',
        ]);
    }

    /**
     * Store pemesanan baru
     */
    public function store()
    {
        $rules = config('Validation')->pemesanan;

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id_pelanggan'    => $this->request->getPost('id_pelanggan'),
            'id_mobil'        => $this->request->getPost('id_mobil'),
            'id_sopir'        => $this->request->getPost('id_sopir'),
            'tanggal_mulai'   => $this->request->getPost('tanggal_mulai'),
            'tanggal_selesai' => $this->request->getPost('tanggal_selesai'),
            'catatan'         => $this->request->getPost('catatan'),
        ];

        // Cek ketersediaan mobil
        if (!$this->service->isMobilTersedia($data['id_mobil'], $data['tanggal_mulai'], $data['tanggal_selesai'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Mobil tidak tersedia pada rentang tanggal tersebut.');
        }

        $result = $this->service->createPemesanan($data, $this->userId);

        if (!$result['success']) {
            return redirect()->back()
                ->withInput()
                ->with('error', $result['message']);
        }

        return $this->redirectWithMessage('pemesanan', 'success', $result['message']);
    }

    /**
     * Detail pemesanan
     */
    public function detail(int $id): string|ResponseInterface
    {
        $pemesanan = $this->pemesananModel->getDetailWithRelations($id);

        if (!$pemesanan) {
            return $this->redirectWithMessage('pemesanan', 'error', 'Pemesanan tidak ditemukan.');
        }

        return $this->renderView('admin/pemesanan/detail', [
            'title'     => 'Detail Pemesanan - ' . $pemesanan['kode_pemesanan'],
            'pemesanan' => $pemesanan,
        ]);
    }
    /**
     * Form edit pemesanan (hanya status menunggu_pembayaran)
     */
    public function edit(int $id)
    {
        $pemesanan = $this->pemesananModel->getDetailWithRelations($id);

        if (!$pemesanan) {
            return $this->redirectWithMessage('pemesanan', 'error', 'Pemesanan tidak ditemukan.');
        }
        if ($pemesanan['status_pemesanan'] !== 'menunggu_pembayaran') {
            return $this->redirectWithMessage('pemesanan', 'error', 'Hanya pemesanan "Menunggu Pembayaran" yang dapat diubah.');
        }

        $pelangganModel = new PelangganModel();
        $mobilModel = new MobilModel();
        $userModel = new UserModel();

        return $this->renderView('admin/pemesanan/form', [
            'title'     => 'Edit Pemesanan',
            'pelanggan' => $pelangganModel->orderBy('nama_pelanggan', 'ASC')->findAll(),
            'mobil'     => $mobilModel->where('status', 'tersedia')->findAll(),
            'sopir'     => $userModel->getSopirTersedia(),
            'pemesanan' => $pemesanan,
            'action'    => 'edit',
        ]);
    }

    /**
     * Update pemesanan (hitung ulang biaya, dalam transaction)
     */
    public function update(int $id)
    {
        $pemesanan = $this->pemesananModel->find($id);
        if (!$pemesanan || $pemesanan['status_pemesanan'] !== 'menunggu_pembayaran') {
            return $this->redirectWithMessage('pemesanan', 'error', 'Pemesanan tidak dapat diubah.');
        }

        $rules = config('Validation')->pemesanan;
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id_pelanggan'    => $this->request->getPost('id_pelanggan'),
            'id_mobil'        => $this->request->getPost('id_mobil'),
            'id_sopir'        => $this->request->getPost('id_sopir') ?: null,
            'tanggal_mulai'   => $this->request->getPost('tanggal_mulai'),
            'tanggal_selesai' => $this->request->getPost('tanggal_selesai'),
            'catatan'         => $this->request->getPost('catatan'),
        ];

        if (!$this->service->isMobilTersedia($data['id_mobil'], $data['tanggal_mulai'], $data['tanggal_selesai'], $id)) {
            return redirect()->back()->withInput()->with('error', 'Mobil tidak tersedia pada rentang tanggal tersebut.');
        }

        $db = \Config\Database::connect();
        $db->transStart();
        try {
            $mobilModel = new MobilModel();
            $mobil = $mobilModel->find($data['id_mobil']);
            if (!$mobil) throw new \RuntimeException('Mobil tidak ditemukan.');

            $lama = $this->service->hitungLamaSewa($data['tanggal_mulai'], $data['tanggal_selesai']);
            $biayaMobil = $mobil['tarif_harian'] * $lama;
            $biayaSopir = $data['id_sopir'] ? 150000 * $lama : 0;

            $this->pemesananModel->update($id, [
                'id_pelanggan'    => $data['id_pelanggan'],
                'id_mobil'        => $data['id_mobil'],
                'id_sopir'        => $data['id_sopir'],
                'tanggal_mulai'   => $data['tanggal_mulai'],
                'tanggal_selesai' => $data['tanggal_selesai'],
                'lama_sewa'       => $lama,
                'biaya_mobil'     => $biayaMobil,
                'biaya_sopir'     => $biayaSopir,
                'total_biaya'     => $biayaMobil + $biayaSopir,
                'catatan'         => $data['catatan'],
            ]);
            $db->transComplete();
            if ($db->transStatus() === false) throw new \RuntimeException('DB gagal.');

            return $this->redirectWithMessage('pemesanan', 'success', 'Pemesanan berhasil diperbarui.');
        } catch (\Exception $e) {
            $db->transRollback();
            return $this->redirectWithMessage('pemesanan', 'error', 'Gagal memperbarui pemesanan.');
        }
    }

    /**
     * Batalkan pemesanan
     */
    public function batalkan(int $id)
    {
        $alasan = $this->request->getPost('alasan_batal') ?? 'Dibatalkan oleh ' . $this->userName;

        $result = $this->service->batalkanPemesanan($id, $alasan, $this->userId);

        return $this->redirectWithMessage(
            'pemesanan',
            $result['success'] ? 'success' : 'error',
            $result['message']
        );
    }

    /**
     * Surat Jalan (HTML)
     */
    public function suratJalan(int $id): string|ResponseInterface
    {
        $data = $this->getSuratJalanData($id);

        if (!$data) {
            return $this->redirectWithMessage('pemesanan', 'error', 'Data tidak ditemukan.');
        }

        return view('admin/pemesanan/surat_jalan', [
            'title'     => 'Surat Jalan - ' . $data['kode_pemesanan'],
            'pemesanan' => $data,
        ]);
    }

    /**
     * Export Surat Jalan (PDF)
     */
    public function exportSuratJalan(int $id)
    {
        $data = $this->getSuratJalanData($id);

        if (!$data) {
            return $this->redirectWithMessage('pemesanan', 'error', 'Data tidak ditemukan.');
        }

        $html = view('admin/pemesanan/surat_jalan', [
            'title'     => 'Surat Jalan',
            'pemesanan' => $data,
            'isPdf'     => true,
        ]);

        $pdfGenerator = new \App\Libraries\PdfGenerator();
        return $pdfGenerator->generate($html, "Surat_Jalan_{$data['kode_pemesanan']}.pdf");
    }

    /**
     * Shared method untuk ambil data surat jalan (DRY)
     */
    private function getSuratJalanData(int $id): ?array
    {
        return $this->pemesananModel->getDetailWithRelations($id);
    }

    /**
     * AJAX: Mobil tersedia
     */
    public function getMobilTersedia()
    {
        $tglMulai   = $this->request->getGet('tanggal_mulai');
        $tglSelesai = $this->request->getGet('tanggal_selesai');

        if (!$tglMulai || !$tglSelesai) {
            return $this->jsonResponse(['success' => false, 'message' => 'Parameter tidak lengkap.'], 400);
        }

        // Validasi format tanggal
        if (!strtotime($tglMulai) || !strtotime($tglSelesai)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Format tanggal tidak valid.'], 400);
        }

        $mobilModel = new MobilModel();
        $mobil = $mobilModel->getMobilTersedia($tglMulai, $tglSelesai);

        return $this->jsonResponse([
            'success' => true,
            'data'    => $mobil,
        ]);
    }

    /**
     * AJAX: Sopir tersedia
     */
    public function getSopirTersedia()
    {
        $tglMulai   = $this->request->getGet('tanggal_mulai');
        $tglSelesai = $this->request->getGet('tanggal_selesai');

        if (!$tglMulai || !$tglSelesai) {
            return $this->jsonResponse(['success' => false, 'message' => 'Parameter tidak lengkap.'], 400);
        }

        $userModel = new UserModel();
        $sopir = $userModel->getSopirTersedia();

        // Filter sopir yang sudah ada jadwal pada rentang tersebut
        $sopirTerpakai = $this->pemesananModel
            ->select('id_sopir')
            ->where('status_pemesanan !=', 'dibatalkan')
            ->where('status_pemesanan !=', 'expired')
            ->where('status_pemesanan !=', 'selesai')
            ->where('id_sopir IS NOT NULL')
            ->groupStart()
            ->where('tanggal_mulai <=', $tglSelesai)
            ->where('tanggal_selesai >=', $tglMulai)
            ->groupEnd()
            ->findAll();

        $idsTerpakai = array_column($sopirTerpakai, 'id_sopir');
        $sopirTersedia = array_filter($sopir, fn($s) => !in_array($s['id_user'], $idsTerpakai));

        return $this->jsonResponse([
            'success' => true,
            'data'    => array_values($sopirTersedia),
        ]);
    }
}
