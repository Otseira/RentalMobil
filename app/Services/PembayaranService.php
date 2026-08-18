<?php

namespace App\Services;

use App\Models\PembayaranModel;
use App\Models\PemesananModel;
use App\Models\MobilModel;

class PembayaranService
{
    protected PembayaranModel $pembayaranModel;
    protected PemesananModel $pemesananModel;

    public function __construct()
    {
        $this->pembayaranModel = new PembayaranModel();
        $this->pemesananModel = new PemesananModel();
    }

    /**
     * Proses pembayaran (dengan transaction)
     */
    public function prosesPembayaran(int $idPemesanan, array $data, int $userId): array
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $pemesanan = $this->pemesananModel->find($idPemesanan);

            if (!$pemesanan) {
                return ['success' => false, 'message' => 'Pemesanan tidak ditemukan.'];
            }

            if ($pemesanan['status_pemesanan'] !== 'menunggu_pembayaran') {
                return ['success' => false, 'message' => 'Pemesanan sudah dibayar atau tidak valid.'];
            }

            // Handle file upload bukti bayar
            $buktiBayar = null;
            if (!empty($data['bukti_bayar']) && $data['bukti_bayar']->isValid()) {
                $buktiBayar = $this->uploadBukti($data['bukti_bayar']);
            }

            // Insert pembayaran
            $this->pembayaranModel->insert([
                'id_pemesanan'      => $idPemesanan,
                'jumlah_bayar'      => $data['jumlah_bayar'],
                'metode_pembayaran' => $data['metode_pembayaran'],
                'bukti_bayar'       => $buktiBayar,
                'status_pembayaran' => 'lunas',
                'keterangan'        => $data['keterangan'] ?? null,
                'dibayar_oleh'      => $userId,
            ]);

            // Update status pemesanan
            $this->pemesananModel->update($idPemesanan, [
                'status_pemesanan' => 'dibayar',
            ]);

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi database gagal.');
            }

            return ['success' => true, 'message' => 'Pembayaran berhasil dicatat.'];
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Pembayaran error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Gagal memproses pembayaran.'];
        }
    }

    /**
     * Upload bukti pembayaran
     */
    private function uploadBukti($file): ?string
    {
        $validationRule = [
            'bukti_bayar' => [
                'label' => 'Bukti Bayar',
                'rules' => 'uploaded[bukti_bayar]|is_image[bukti_bayar]|mime_in[bukti_bayar,image/jpg,image/jpeg,image/png]|max_size[bukti_bayar,2048]',
            ],
        ];

        if (!$this->validate($validationRule)) {
            return null;
        }

        $fileName = $file->getRandomName();
        $uploadPath = WRITEPATH . '../public/uploads/pembayaran/';

        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $file->move($uploadPath, $fileName);

        return $fileName;
    }

    private function validate(array $rules): bool
    {
        $validation = \Config\Services::validation();
        $validation->setRules($rules);
        return $validation->withRequest(service('request'))->run();
    }
}
