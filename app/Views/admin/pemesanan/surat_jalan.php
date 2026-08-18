<?php

/** @var string $title */
/** @var array $pemesanan */
/** @var bool $isPdf */
$p = $pemesanan;
$isPdf = $isPdf ?? false;
?>
<?php if (!$isPdf): ?>
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <h3 class="fw-bold mb-0"><i class="bi bi-printer"></i> Surat Jalan</h3>
        <div>
            <a href="<?= base_url("pemesanan/surat-jalan/{$p['id_pemesanan']}/pdf") ?>" class="btn btn-danger lift"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
            <button onclick="window.print()" class="btn btn-primary lift"><i class="bi bi-printer"></i> Cetak</button>
        </div>
    </div>
<?php endif; ?>

<div class="print-area p-4 bg-white border rounded">
    <div class="text-center mb-4">
        <h2 class="fw-bold mb-0">RENTAL MOBIL SSP</h2>
        <p class="mb-0 text-muted">Sistem Informasi Pemesanan Rental Mobil</p>
        <hr>
        <h4 class="fw-bold">SURAT JALAN</h4>
        <p class="mb-0">No: <strong><?= esc($p['kode_pemesanan']) ?></strong></p>
    </div>
    <table class="table table-bordered">
        <tr>
            <th width="30%">Nama Pelanggan</th>
            <td><?= esc($p['nama_pelanggan']) ?></td>
        </tr>
        <tr>
            <th>No. Telepon</th>
            <td><?= esc($p['telepon_pelanggan']) ?></td>
        </tr>
        <tr>
            <th>Alamat</th>
            <td><?= esc($p['alamat_pelanggan'] ?? '-') ?></td>
        </tr>
        <tr>
            <th>Mobil</th>
            <td><?= esc($p['nama_mobil']) ?> (<?= esc($p['plat_nomor']) ?>)</td>
        </tr>
        <tr>
            <th>Sopir</th>
            <td><?= esc($p['nama_sopir'] ?? 'Lepas Kunci') ?></td>
        </tr>
        <tr>
            <th>Tanggal Mulai</th>
            <td><?= tgl_indo($p['tanggal_mulai']) ?></td>
        </tr>
        <tr>
            <th>Tanggal Selesai</th>
            <td><?= tgl_indo($p['tanggal_selesai']) ?></td>
        </tr>
        <tr>
            <th>Lama Sewa</th>
            <td><?= $p['lama_sewa'] ?> hari</td>
        </tr>
    </table>
    <div class="row mt-5 text-center">
        <div class="col-6">
            <p class="mb-5">Hormat kami,<br><strong>( .................... )</strong></p>
        </div>
        <div class="col-6">
            <p class="mb-5">Pelanggan,<br><strong><?= esc($p['nama_pelanggan']) ?></strong></p>
        </div>
    </div>
</div>