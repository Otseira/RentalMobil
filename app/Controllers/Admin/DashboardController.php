<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PemesananModel;
use App\Models\MobilModel;
use App\Models\PelangganModel;
use App\Models\PembayaranModel;

class DashboardController extends BaseController   // ✅ nama class HARUS = nama file
{
    public function index(): string
    {
        $pemesananModel = new PemesananModel();
        $mobilModel     = new MobilModel();
        $pelangganModel = new PelangganModel();
        $pembayaranModel = new PembayaranModel();

        // Statistik (single queries)
        $stats = [
            'total_mobil'     => $mobilModel->countAllResults(false),
            'mobil_tersedia'  => $mobilModel->where('status', 'tersedia')->countAllResults(),
            'mobil_disewa'    => $mobilModel->where('status', 'disewa')->countAllResults(),
            'total_pelanggan' => $pelangganModel->countAllResults(false),
            'total_pemesanan' => $pemesananModel->countAllResults(false),
            'pemesanan_aktif' => $pemesananModel->whereIn('status_pemesanan', ['dibayar', 'berangkat', 'berlangsung'])->countAllResults(),
            'menunggu_bayar'  => $pemesananModel->where('status_pemesanan', 'menunggu_pembayaran')->countAllResults(),
        ];

        // Pendapatan bulan ini
        $bulanIni   = date('Y-m');
        $pendapatan = $pembayaranModel
            ->selectSum('jumlah_bayar')
            ->where('status_pembayaran', 'lunas')
            ->like('created_at', $bulanIni, 'after')
            ->first();
        $stats['pendapatan_bulan_ini'] = $pendapatan['jumlah_bayar'] ?? 0;

        // 5 pemesanan terbaru
        $pemesananTerbaru = $pemesananModel
            ->select('pemesanan.*, pelanggan.nama_pelanggan, mobil.nama_mobil')
            ->join('pelanggan', 'pelanggan.id_pelanggan = pemesanan.id_pelanggan', 'left')
            ->join('mobil', 'mobil.id_mobil = pemesanan.id_mobil', 'left')
            ->orderBy('pemesanan.created_at', 'DESC')
            ->limit(5)
            ->findAll();

        return $this->renderView('admin/dashboard', [
            'title'            => 'Dashboard',
            'stats'            => $stats,
            'pemesananTerbaru' => $pemesananTerbaru,
        ]);
    }
}
