<?php

/** @var string $title */
/** @var array $bayar */
$b = $bayar;
$selisih = $b['total_biaya'] - $b['jumlah_bayar'];
?>
<div class="page-head d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-patch-check text-primary"></i> <?= esc($title) ?></h2>
    <a href="<?= base_url('pembayaran') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card shadow-sm border-0 fade-in">
            <div class="card-header bg-white fw-semibold">Bukti Pembayaran</div>
            <div class="card-body text-center">
                <?php if (!empty($b['bukti_bayar'])): ?>
                    <a href="<?= base_url('uploads/pembayaran/' . $b['bukti_bayar']) ?>" target="_blank">
                        <img src="<?= base_url('uploads/pembayaran/' . $b['bukti_bayar']) ?>" class="img-fluid rounded border" style="max-height:340px;">
                    </a>
                <?php else: ?><p class="text-muted py-5">Tidak ada bukti.</p><?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card shadow-sm border-0 fade-in">
            <div class="card-header bg-white fw-semibold">Detail Transaksi</div>
            <div class="card-body">
                <p class="mb-1"><strong><?= esc($b['kode_pemesanan']) ?></strong> — <?= esc($b['nama_pelanggan']) ?></p>
                <p class="mb-1 text-muted"><?= esc($b['nama_mobil']) ?> (<?= esc($b['plat_nomor']) ?>)</p>
                <hr>
                <div class="d-flex justify-content-between mb-1"><span class="text-muted">Total tagihan</span><strong><?= rupiah($b['total_biaya']) ?></strong></div>
                <div class="d-flex justify-content-between mb-1"><span class="text-muted">Jumlah di bukti</span><strong class="text-primary"><?= rupiah($b['jumlah_bayar']) ?></strong></div>
                <div class="d-flex justify-content-between mb-1"><span class="text-muted">Metode</span><span class="text-capitalize"><?= esc($b['metode_pembayaran']) ?></span></div>
                <div class="d-flex justify-content-between mb-1"><span class="text-muted">Diunggah oleh</span><span><?= esc($b['nama_pengunggah'] ?? 'Pelanggan') ?></span></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Selisih</span><strong class="<?= $selisih > 0 ? 'text-danger' : 'text-success' ?>"><?= rupiah($selisih) ?></strong></div>
                <?php if (!empty($b['keterangan'])): ?><p class="mt-2 mb-0 text-muted small"><i class="bi bi-chat-left-text"></i> <?= esc($b['keterangan']) ?></p><?php endif; ?>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <form action="<?= base_url("pembayaran/verifikasi/{$b['id_pembayaran']}") ?>" method="POST" class="flex-grow-1">
                    <?= csrf_field() ?>
                    <button class="btn btn-success w-100 btn-lg lift" onclick="return confirm('Verifikasi pembayaran ini?')"><i class="bi bi-check2-circle"></i> Verifikasi & Lanjut Tentukan Sopir</button>
                </form>
                <form action="<?= base_url("pembayaran/tolak/{$b['id_pembayaran']}") ?>" method="POST" onsubmit="return confirm('Tolak bukti pembayaran ini?')">
                    <?= csrf_field() ?>
                    <button class="btn btn-outline-danger btn-lg lift"><i class="bi bi-x-circle"></i> Tolak</button>
                </form>
            </div>
        </div>
    </div>
</div>