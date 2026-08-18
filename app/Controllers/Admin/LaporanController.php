<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PemesananModel;
use App\Models\PembayaranModel;

class LaporanController extends BaseController
{
    public function index(): string
    {
        return $this->renderView('admin/laporan/index', [
            'title' => 'Laporan',
        ]);
    }

    public function pemesanan()
    {
        $tglMulai   = $this->request->getGet('tanggal_mulai') ?? date('Y-m-01');
        $tglSelesai = $this->request->getGet('tanggal_selesai') ?? date('Y-m-d');
        $status     = $this->request->getGet('status');

        $pemesananModel = new PemesananModel();

        $builder = $pemesananModel
            ->select('
                pemesanan.*,
                pelanggan.nama_pelanggan,
                mobil.nama_mobil,
                mobil.plat_nomor
            ')
            ->join('pelanggan', 'pelanggan.id_pelanggan = pemesanan.id_pelanggan', 'left')
            ->join('mobil', 'mobil.id_mobil = pemesanan.id_mobil', 'left')
            ->where('pemesanan.tanggal_mulai >=', $tglMulai)
            ->where('pemesanan.tanggal_selesai <=', $tglSelesai);

        if ($status) {
            $builder->where('pemesanan.status_pemesanan', $status);
        }

        $data = $builder->orderBy('pemesanan.created_at', 'DESC')->findAll();

        // Summary
        $summary = [
            'total'      => count($data),
            'total_biaya' => array_sum(array_column($data, 'total_biaya')),
        ];

        if ($this->request->getGet('export') === 'csv') {
            return $this->exportCsv($data, 'laporan_pemesanan');
        }

        return $this->renderView('admin/laporan/pemesanan', [
            'title'      => 'Laporan Pemesanan',
            'data'       => $data,
            'summary'    => $summary,
            'filter'     => compact('tglMulai', 'tglSelesai', 'status'),
        ]);
    }

    public function pendapatan()
    {
        $bulan = $this->request->getGet('bulan') ?? date('Y-m');

        $pembayaranModel = new PembayaranModel();
        $data = $pembayaranModel
            ->select('
                pembayaran.*,
                pemesanan.kode_pemesanan,
                pelanggan.nama_pelanggan
            ')
            ->join('pemesanan', 'pemesanan.id_pemesanan = pembayaran.id_pemesanan', 'left')
            ->join('pelanggan', 'pelanggan.id_pelanggan = pemesanan.id_pelanggan', 'left')
            ->where('pembayaran.status_pembayaran', 'lunas')
            ->like('pembayaran.created_at', $bulan, 'after')
            ->orderBy('pembayaran.created_at', 'DESC')
            ->findAll();

        $totalPendapatan = array_sum(array_column($data, 'jumlah_bayar'));

        return $this->renderView('admin/laporan/pendapatan', [
            'title'           => 'Laporan Pendapatan',
            'data'            => $data,
            'totalPendapatan' => $totalPendapatan,
            'bulan'           => $bulan,
        ]);
    }

    private function exportCsv(array $data, string $filename)
    {
        $headers = ['Kode', 'Pelanggan', 'Mobil', 'Tgl Mulai', 'Tgl Selesai', 'Total Biaya', 'Status'];
        $rows = array_map(fn($d) => [
            $d['kode_pemesanan'],
            $d['nama_pelanggan'],
            $d['nama_mobil'],
            $d['tanggal_mulai'],
            $d['tanggal_selesai'],
            $d['total_biaya'],
            $d['status_pemesanan'],
        ], $data);

        $csv = implode(',', $headers) . "\n";
        foreach ($rows as $row) {
            $csv .= implode(',', array_map(fn($v) => '"' . $v . '"', $row)) . "\n";
        }

        return $this->response
            ->setHeader('Content-Type', 'text/csv')
            ->setHeader('Content-Disposition', "attachment; filename={$filename}_" . date('Ymd') . ".csv")
            ->setBody($csv);
    }
}
