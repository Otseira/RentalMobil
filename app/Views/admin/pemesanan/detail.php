<?php
/** @var string $title */
/** @var array $pemesanan */
$p = $pemesanan; $st = $p['status_pemesanan'];
?>
<div class="page-head d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold mb-1"><?= esc($title) ?></h2>
        <span class="badge bg-secondary fs-6"><?= esc($p['kode_pemesanan']) ?></span> <?= status_badge($st) ?>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <?php if ($st === 'menunggu_pembayaran'): ?>
            <a href="<?= base_url("pembayaran/create/{$p['id_pemesanan']}") ?>" class="btn btn-success lift"><i class="bi bi-cash"></i> Bayar Onsite</a>
        <?php endif; ?>
        <?php if ($st === 'menunggu_verifikasi'): ?>
            <a href="<?= base_url('pembayaran') ?>" class="btn btn-info text-white lift"><i class="bi bi-patch-check"></i> Verifikasi Pembayaran</a>
        <?php endif; ?>
        <?php if ($st === 'dibayar' && empty($p['id_sopir'])): ?>
            <a href="<?= base_url("pemesanan/assign-sopir/{$p['id_pemesanan']}") ?>" class="btn btn-primary lift"><i class="bi bi-person-check"></i> Tentukan Sopir</a>
        <?php endif; ?>
        <?php if ($st === 'dibayar' && !empty($p['id_sopir'])): ?>
            <a href="<?= base_url("keberangkatan/create/{$p['id_pemesanan']}") ?>" class="btn btn-primary lift"><i class="bi bi-box-arrow-right"></i> Catat Keberangkatan</a>
        <?php endif; ?>
        <?php if (!empty($p['id_sopir'])): ?>
            <a href="<?= base_url("pemesanan/surat-jalan/{$p['id_pemesanan']}") ?>" class="btn btn-outline-primary lift" target="_blank"><i class="bi bi-printer"></i> Surat Jalan</a>
        <?php endif; ?>
        <a href="<?= base_url('pemesanan') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6"><div class="card shadow-sm border-0 fade-in h-100"><div class="card-header bg-white fw-semibold"><i class="bi bi-person-vcard"></i> Pelanggan</div><div class="card-body">
        <p class="mb-1"><strong><?= esc($p['nama_pelanggan']) ?></strong></p>
        <p class="mb-1 text-muted"><i class="bi bi-telephone"></i> <?= esc($p['telepon_pelanggan']) ?></p>
        <p class="mb-1 text-muted"><i class="bi bi-geo-alt"></i> <?= esc($p['alamat_pelanggan'] ?? '-') ?></p>
        <p class="mb-0 text-muted"><i class="bi bi-card-text"></i> KTP: <?= esc($p['no_ktp'] ?? '-') ?></p>
    </div></div></div>
    <div class="col-md-6"><div class="card shadow-sm border-0 fade-in h-100"><div class="card-header bg-white fw-semibold"><i class="bi bi-car-front"></i> Armada & Sopir</div><div class="card-body">
        <p class="mb-1"><strong><?= esc($p['nama_mobil']) ?></strong> — <?= esc($p['plat_nomor']) ?></p>
        <p class="mb-1 text-muted"><?= esc($p['nama_jenis']) ?> · <?= esc($p['warna'] ?? '-') ?> · <?= esc($p['tahun'] ?? '-') ?></p>
        <p class="mb-0 text-muted"><i class="bi bi-person"></i> Sopir: <strong><?= esc($p['nama_sopir'] ?? 'Belum ditentukan') ?></strong></p>
    </div></div></div>
    <div class="col-md-6"><div class="card shadow-sm border-0 fade-in h-100"><div class="card-header bg-white fw-semibold"><i class="bi bi-calendar-range"></i> Jadwal Sewa</div><div class="card-body">
        <div class="d-flex justify-content-between mb-2"><span class="text-muted">Mulai</span><strong><?= tgl_indo($p['tanggal_mulai']) ?></strong></div>
        <div class="d-flex justify-content-between mb-2"><span class="text-muted">Selesai</span><strong><?= tgl_indo($p['tanggal_selesai']) ?></strong></div>
        <div class="d-flex justify-content-between"><span class="text-muted">Lama</span><strong><?= $p['lama_sewa'] ?> hari</strong></div>
    </div></div></div>
    <div class="col-md-6"><div class="card shadow-sm border-0 fade-in h-100"><div class="card-header bg-white fw-semibold"><i class="bi bi-receipt"></i> Rincian Biaya</div><div class="card-body">
        <div class="d-flex justify-content-between mb-2"><span class="text-muted">Biaya Mobil</span><span><?= rupiah($p['biaya_mobil']) ?></span></div>
        <div class="d-flex justify-content-between mb-2"><span class="text-muted">Biaya Sopir</span><span><?= rupiah($p['biaya_sopir']) ?></span></div>
        <hr>
        <div class="d-flex justify-content-between mb-2"><span class="fw-semibold">Total</span><span class="fw-bold text-primary fs-5"><?= rupiah($p['total_biaya']) ?></span></div>
        <div class="d-flex justify-content-between mb-2"><span class="text-muted">Terbayar</span><span class="text-success"><?= rupiah($p['total_bayar'] ?? 0) ?></span></div>
        <div class="d-flex justify-content-between"><span class="text-muted">Sisa</span><span class="text-danger fw-semibold"><?= rupiah($p['sisa_bayar'] ?? 0) ?></span></div>
    </div></div></div>
    <?php if (!empty($p['catatan'])): ?><div class="col-12"><div class="card shadow-sm border-0 fade-in"><div class="card-body"><strong><i class="bi bi-sticky"></i> Catatan:</strong><p class="mb-0 mt-1"><?= nl2br(esc($p['catatan'])) ?></p></div></div></div><?php endif; ?>
</div>