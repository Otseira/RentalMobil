<?php

namespace App\Services;

use App\Models\PengembalianModel;
use App\Models\PemesananModel;
use App\Models\MobilModel;

class PengembalianService
{
    protected PengembalianModel $pengembalianModel;
    protected PemesananModel $pemesananModel;
    protected MobilModel $mobilModel;
    protected PemesananService $pemesananService;

    public function __construct()
    {
        $this->pengembalianModel = new PengembalianModel();
        $this->pemesananModel = new PemesananModel();
        $this->mobilModel = new MobilModel();
        $this->pemesananService = new PemesananService();
    }

    /**
     * Proses pengembalian mobil (dengan transaction)
     */
    public function prosesPengembalian(int $idPemesanan, array $data, int $userId): array
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $pemesanan = $this->pemesananModel->getDetailWithRelations($idPemesanan);

            if (!$pemesanan) {
                return ['success' => false, 'message' => 'Pemesanan tidak ditemukan.'];
            }

            if (!in_array($pemesanan['status_pemesanan'], ['berangkat', 'berlangsung'])) {
                return ['success' => false, 'message' => 'Pemesanan belum dalam status berangkat/berlangsung.'];
            }

            // Cek apakah sudah dikembalikan
            if ($this->pengembalianModel->existsForPemesanan($idPemesanan)) {
                return ['success' => false, 'message' => 'Mobil sudah dikembalikan sebelumnya.'];
            }

            // Hitung denda
            $tanggalKembali = $data['tanggal_kembali'] ?? date('Y-m-d');
            $dendaData = $this->pemesananService->hitungDenda(
                $pemesanan['tanggal_selesai'],
                $tanggalKembali,
                $pemesanan['biaya_mobil'] / $pemesanan['lama_sewa'] // tarif harian
            );

            // Handle foto
            $fotoKembali = null;
            if (!empty($data['foto_kembali']) && $data['foto_kembali']->isValid()) {
                $fotoKembali = $this->uploadFoto($data['foto_kembali']);
            }

            // Insert pengembalian
            $this->pengembalianModel->insert([
                'id_pemesanan'               => $idPemesanan,
                'tanggal_kembali'            => $tanggalKembali,
                'tanggal_kembali_seharusnya' => $pemesanan['tanggal_selesai'],
                'terlambat_hari'             => $dendaData['terlambat_hari'],
                'denda'                      => $dendaData['denda'],
                'refund'                     => 0,
                'kondisi_mobil'              => $data['kondisi_mobil'] ?? null,
                'foto_kembali'               => $fotoKembali,
                'keterangan'                 => $data['keterangan'] ?? null,
                'dicatat_oleh'               => $userId,
            ]);

            // Update status pemesanan
            $this->pemesananModel->update($idPemesanan, [
                'status_pemesanan' => 'selesai',
            ]);

            // Kembalikan status mobil
            $this->mobilModel->updateStatus($pemesanan['id_mobil'], 'tersedia');

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi database gagal.');
            }

            $msg = 'Pengembalian berhasil dicatat.';
            if ($dendaData['denda'] > 0) {
                $msg .= ' Denda keterlambatan: Rp ' . number_format($dendaData['denda'], 0, ',', '.');
            }

            return ['success' => true, 'message' => $msg];

        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Pengembalian error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Gagal memproses pengembalian.'];
        }
    }

    private function uploadFoto($file): ?string
    {
        $fileName = $file->getRandomName();
        $uploadPath = WRITEPATH . '../public/uploads/pengembalian/';

        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $file->move($uploadPath, $fileName);
        return $fileName;
    }
}