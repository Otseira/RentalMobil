<?php

/** @var string $title */
/** @var array $pemesanan */
$p = $pemesanan;
?>
<div class="page-head d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2 fade-in">
    <div>
        <h2 class="fw-bold mb-0"><?= esc($title) ?> — <?= esc($p['kode_pemesanan']) ?></h2><?= status_badge($p['status_pemesanan']) ?>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url("sopir/surat-jalan/{$p['id_pemesanan']}") ?>" class="btn btn-primary lift" target="_blank"><i class="bi bi-printer"></i> Surat Jalan</a>
        <a href="<?= base_url("sopir/surat-jalan/{$p['id_pemesanan']}/pdf") ?>" class="btn btn-outline-danger lift"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
        <a href="<?= base_url('sopir/jadwal') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>
</div>
<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 fade-in">
            <div class="card-header bg-white fw-semibold">Pelanggan</div>
            <div class="card-body">
                <p class="mb-1 fs-5 fw-bold"><?= esc($p['nama_pelanggan']) ?></p>
                <p class="mb-1 text-muted"><i class="bi bi-telephone"></i> <?= esc($p['telepon_pelanggan']) ?></p>
                <p class="mb-0 text-muted"><i class="bi bi-geo-alt"></i> <?= esc($p['alamat_pelanggan'] ?? '-') ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm border-0 fade-in">
            <div class="card-header bg-white fw-semibold">Armada & Jadwal</div>
            <div class="card-body">
                <p class="mb-1 fs-5 fw-bold"><?= esc($p['nama_mobil']) ?> <small class="text-muted fw-normal">(<?= esc($p['plat_nomor']) ?>)</small></p>
                <p class="mb-1 text-muted"><i class="bi bi-calendar-event"></i> Mulai: <strong class="text-dark"><?= tgl_indo($p['tanggal_mulai']) ?></strong></p>
                <p class="mb-0 text-muted"><i class="bi bi-calendar-check"></i> Selesai: <strong class="text-dark"><?= tgl_indo($p['tanggal_selesai']) ?></strong></p>
            </div>
        </div>
    </div>
    <?php if (!empty($p['catatan'])): ?><div class="col-12">
            <div class="card shadow-sm border-0 fade-in">
                <div class="card-body"><strong><i class="bi bi-sticky"></i> Catatan</strong>
                    <p class="mb-0 mt-1"><?= nl2br(esc($p['catatan'])) ?></p>
                </div>
            </div>
        </div><?php endif; ?>
</div>