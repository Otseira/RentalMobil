<?php

/** @var string $title */
/** @var array<int, array<string, mixed>> $mobil */
?>
<div class="page-head mb-4">
    <h2 class="fw-bold mb-1"><i class="bi bi-grid text-primary"></i> <?= esc($title) ?></h2>
    <p class="text-muted mb-0 small">Pilih mobil yang tersedia untuk Anda pesan.</p>
</div>
<?php if (empty($mobil)): ?>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="empty-state"><i class="bi bi-car-front"></i>
                <h5 class="mt-2">Belum ada mobil tersedia</h5>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($mobil as $m): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm border-0 h-100 lift overflow-hidden fade-in">
                    <?php if (!empty($m['foto'])): ?><img src="<?= base_url('uploads/mobil/' . $m['foto']) ?>" class="card-img-top" style="height:180px;object-fit:cover;">
                    <?php else: ?><div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height:180px;"><i class="bi bi-car-front fs-1 text-muted"></i></div><?php endif; ?>
                    <div class="card-body">
                        <span class="badge bg-light text-dark border mb-2"><?= esc($m['nama_jenis']) ?></span>
                        <h5 class="fw-bold mb-1"><?= esc($m['nama_mobil']) ?></h5>
                        <p class="text-muted small mb-2"><?= esc($m['plat_nomor']) ?> · <?= esc($m['warna'] ?? '-') ?> · <?= esc($m['kapasitas'] ?? '-') ?> seat</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div><small class="text-muted d-block">per hari</small><strong class="fs-5 text-primary"><?= rupiah($m['tarif_harian']) ?></strong></div>
                            <a href="<?= base_url("pelanggan/pemesanan/create/{$m['id_mobil']}") ?>" class="btn btn-primary lift"><i class="bi bi-cart-plus"></i> Pesan</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>