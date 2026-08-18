<?php

namespace App\Services;

use App\Models\PemesananModel;
use App\Models\MobilModel;
use App\Models\PelangganModel;
use App\Models\UserModel;

class PemesananService
{
    protected PemesananModel $pemesananModel;
    protected MobilModel $mobilModel;

    // Konstanta bisnis
    private const BIAYA_SOPIR_HARIAN = 150000;
    private const EXPIRE_HOURS = 24;
    private const DENDA_PERSEN = 50; // 50% dari tarif harian per hari terlambat

    public function __construct()
    {
        $this->pemesananModel = new PemesananModel();
        $this->mobilModel = new MobilModel();
    }

    /**
     * Buat pemesanan baru (dengan transaction)
     */
    public function createPemesanan(array $data, int $createdBy): array
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            if ($data['tanggal_selesai'] < $data['tanggal_mulai']) {
                return ['success' => false, 'message' => 'Tanggal selesai harus sama atau setelah tanggal mulai.'];
            }
            // Validasi mobil tersedia
            $mobil = $this->mobilModel->find($data['id_mobil']);
            if (!$mobil) {
                return ['success' => false, 'message' => 'Mobil tidak ditemukan.'];
            }

            if ($mobil['status'] !== 'tersedia') {
                return ['success' => false, 'message' => 'Mobil sedang tidak tersedia.'];
            }

            // Validasi pelanggan
            $pelangganModel = new PelangganModel();
            $pelanggan = $pelangganModel->find($data['id_pelanggan']);
            if (!$pelanggan) {
                return ['success' => false, 'message' => 'Pelanggan tidak ditemukan.'];
            }

            // Hitung biaya
            $lamaSewa = $this->hitungLamaSewa($data['tanggal_mulai'], $data['tanggal_selesai']);
            $biayaMobil = $mobil['tarif_harian'] * $lamaSewa;
            $biayaSopir = !empty($data['id_sopir']) ? self::BIAYA_SOPIR_HARIAN * $lamaSewa : 0;
            $totalBiaya = $biayaMobil + $biayaSopir;

            // Insert pemesanan
            $idPemesanan = $this->pemesananModel->insert([
                'kode_pemesanan'   => $this->pemesananModel->generateKode(),
                'id_pelanggan'     => $data['id_pelanggan'],
                'id_mobil'         => $data['id_mobil'],
                'id_sopir'         => $data['id_sopir'] ?: null,
                'tanggal_mulai'    => $data['tanggal_mulai'],
                'tanggal_selesai'  => $data['tanggal_selesai'],
                'lama_sewa'        => $lamaSewa,
                'biaya_mobil'      => $biayaMobil,
                'biaya_sopir'      => $biayaSopir,
                'total_biaya'      => $totalBiaya,
                'status_pemesanan' => 'menunggu_pembayaran',
                'catatan'          => $data['catatan'] ?? null,
                'expired_at'       => date('Y-m-d H:i:s', strtotime('+' . self::EXPIRE_HOURS . ' hours')),
                'created_by'       => $createdBy,
            ]);

            if (!$idPemesanan) {
                throw new \RuntimeException('Gagal menyimpan pemesanan.');
            }

            // Update status mobil
            $this->mobilModel->updateStatus($data['id_mobil'], 'disewa');

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi database gagal.');
            }

            return [
                'success' => true,
                'message' => 'Pemesanan berhasil dibuat.',
                'id'      => $idPemesanan,
            ];
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Create pemesanan error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()];
        }
    }

    /**
     * Batalkan pemesanan (dengan transaction)
     */
    public function batalkanPemesanan(int $idPemesanan, string $alasan, int $userId): array
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $pemesanan = $this->pemesananModel->find($idPemesanan);

            if (!$pemesanan) {
                return ['success' => false, 'message' => 'Pemesanan tidak ditemukan.'];
            }

            $statusBisaBatal = ['menunggu_pembayaran', 'dibayar'];
            if (!in_array($pemesanan['status_pemesanan'], $statusBisaBatal)) {
                return ['success' => false, 'message' => 'Pemesanan tidak bisa dibatalkan pada status ini.'];
            }

            $this->pemesananModel->update($idPemesanan, [
                'status_pemesanan' => 'dibatalkan',
                'dibatalkan_at'    => date('Y-m-d H:i:s'),
                'alasan_batal'     => $alasan,
            ]);

            // Kembalikan status mobil
            $this->mobilModel->updateStatus($pemesanan['id_mobil'], 'tersedia');

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi database gagal.');
            }

            return ['success' => true, 'message' => 'Pemesanan berhasil dibatalkan.'];
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Batalkan pemesanan error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Gagal membatalkan pemesanan.'];
        }
    }

    /**
     * Hitung lama sewa dalam hari
     */
    public function hitungLamaSewa(string $mulai, string $selesai): int
    {
        $start = new \DateTime($mulai);
        $end = new \DateTime($selesai);
        $diff = $start->diff($end);

        return max(1, $diff->days + 1); // Minimal 1 hari, inklusif
    }

    /**
     * Hitung denda keterlambatan
     */
    public function hitungDenda(string $tglSeharusnya, string $tglAktual, float $tarifHarian): array
    {
        $seharusnya = new \DateTime($tglSeharusnya);
        $aktual = new \DateTime($tglAktual);
        $diff = $seharusnya->diff($aktual);

        $terlambatHari = max(0, $diff->days);
        $denda = $terlambatHari > 0
            ? $tarifHarian * (self::DENDA_PERSEN / 100) * $terlambatHari
            : 0;

        return [
            'terlambat_hari' => $terlambatHari,
            'denda'          => $denda,
        ];
    }

    /**
     * Cek ketersediaan mobil pada rentang tanggal
     */
    public function isMobilTersedia(int $idMobil, string $tglMulai, string $tglSelesai): bool
    {
        $conflict = $this->pemesananModel
            ->where('id_mobil', $idMobil)
            ->where('status_pemesanan !=', 'dibatalkan')
            ->where('status_pemesanan !=', 'expired')
            ->where('status_pemesanan !=', 'selesai')
            ->groupStart()
            ->where('tanggal_mulai <=', $tglSelesai)
            ->where('tanggal_selesai >=', $tglMulai)
            ->groupEnd()
            ->countAllResults();

        return $conflict === 0;
    }
}
