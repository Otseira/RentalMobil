<?php

/** @var string $title */
/** @var array<string, int|string> $stats */
/** @var array<int, array<string, mixed>> $pemesananTerbaru */
?>
<h2 class="mb-4"><i class="bi bi-speedometer2"></i> <?= esc($title) ?></h2>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Total Mobil</h6>
                        <h2><?= $stats['total_mobil'] ?></h2>
                    </div>
                    <i class="bi bi-car-front display-4 opacity-50"></i>
                </div>
                <small><?= $stats['mobil_tersedia'] ?> tersedia | <?= $stats['mobil_disewa'] ?> disewa</small>
            </div>
        </div>
    </div>
    <!-- ... kartu lainnya tetap sama ... -->
    <h2 class="mb-4"><i class="bi bi-speedometer2"></i> <?= esc($title) ?></h2>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6>Total Mobil</h6>
                            <h2><?= $stats['total_mobil'] ?></h2>
                        </div>
                        <i class="bi bi-car-front display-4 opacity-50"></i>
                    </div>
                    <small><?= $stats['mobil_tersedia'] ?> tersedia | <?= $stats['mobil_disewa'] ?> disewa</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6>Pelanggan</h6>
                            <h2><?= $stats['total_pelanggan'] ?></h2>
                        </div>
                        <i class="bi bi-people display-4 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6>Pemesanan Aktif</h6>
                            <h2><?= $stats['pemesanan_aktif'] ?></h2>
                        </div>
                        <i class="bi bi-journal-bookmark display-4 opacity-50"></i>
                    </div>
                    <small><?= $stats['menunggu_bayar'] ?> menunggu bayar</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6>Pendapatan Bulan Ini</h6>
                            <h2><?= rupiah($stats['pendapatan_bulan_ini']) ?></h2>
                        </div>
                        <i class="bi bi-cash-stack display-4 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pemesanan Terbaru -->
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Pemesanan Terbaru</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pelanggan</th>
                            <th>Mobil</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pemesananTerbaru as $p): ?>
                            <tr>
                                <td><strong><?= esc($p['kode_pemesanan']) ?></strong></td>
                                <td><?= esc($p['nama_pelanggan']) ?></td>
                                <td><?= esc($p['nama_mobil']) ?></td>
                                <td><?= tgl_indo_short($p['tanggal_mulai']) ?> - <?= tgl_indo_short($p['tanggal_selesai']) ?></td>
                                <td><?= rupiah($p['total_biaya']) ?></td>
                                <td><?= status_badge($p['status_pemesanan']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <a href="<?= base_url('pemesanan') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua →</a>
        </div>
    </div>