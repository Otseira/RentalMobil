<?php

/** @var string $title */
/** @var array $pembayaran */
$b = $pembayaran;
?>
<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <h3 class="fw-bold mb-0"><i class="bi bi-receipt"></i> Kwitansi</h3>
    <button onclick="window.print()" class="btn btn-primary lift"><i class="bi bi-printer"></i> Cetak</button>
</div>
<div class="print-area p-4 bg-white border rounded mx-auto" style="max-width:600px;">
    <div class="text-center mb-3">
        <h3 class="fw-bold mb-0">RENTAL MOBIL SSP</h3>
        <hr>
        <h4 class="fw-bold">KWITANSI PEMBAYARAN</h4>
    </div>
    <table class="table table-bordered">
        <tr>
            <th width="35%">No. Kwitansi</th>
            <td>#<?= $b['id_pembayaran'] ?></td>
        </tr>
        <tr>
            <th>Kode Pemesanan</th>
            <td><?= esc($b['kode_pemesanan']) ?></td>
        </tr>
        <tr>
            <th>Nama Pelanggan</th>
            <td><?= esc($b['nama_pelanggan']) ?></td>
        </tr>
        <tr>
            <th>Tanggal</th>
            <td><?= tgl_indo($b['created_at']) ?></td>
        </tr>
        <tr>
            <th>Metode</th>
            <td class="text-capitalize"><?= esc($b['metode_pembayaran']) ?></td>
        </tr>
        <tr>
            <th>Jumlah</th>
            <td class="fw-bold fs-5"><?= rupiah($b['jumlah_bayar']) ?></td>
        </tr>
    </table>
    <p class="text-center mt-4">Terima kasih atas pembayaran Anda.</p>
</div>