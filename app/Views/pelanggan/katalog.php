<?php

/** @var string $title */
/** @var array<int, array<string, mixed>> $mobil */
?>
<div class="page-head mb-4 fade-in">
    <h2 class="fw-bold mb-1"><i class="bi bi-grid-3x3-gap-fill text-primary"></i> <?= esc($title) ?></h2>
    <p class="text-muted mb-0">Pilih armada yang tersedia, lalu tentukan tanggal sewa Anda.</p>
</div>

<?php if (empty($mobil)): ?>
    <div class="card shadow-sm border-0 fade-in">
        <div class="card-body">
            <div class="empty-state">
                <i class="bi bi-car-front"></i>
                <h5 class="mt-2">Belum ada mobil tersedia</h5>
                <p class="text-muted mb-0">Silakan cek kembali nanti atau hubungi admin.</p>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($mobil as $i => $m): ?>
            <div class="col-md-6 col-lg-4" style="animation-delay:<?= $i * 60 ?>ms">
                <div class="card shadow-sm border-0 h-100 lift overflow-hidden fade-in">
                    <?php if (!empty($m['foto'])): ?>
                        <img src="<?= base_url('uploads/mobil/' . $m['foto']) ?>" class="card-img-top" style="height:190px;object-fit:cover;" alt="<?= esc($m['nama_mobil']) ?>">
                    <?php else: ?>
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height:190px;">
                            <i class="bi bi-car-front-fill fs-1 text-muted"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-light text-dark border"><?= esc($m['nama_jenis']) ?></span>
                            <span class="badge bg-success-subtle text-success"><i class="bi bi-check-circle"></i> Tersedia</span>
                        </div>
                        <h5 class="fw-bold mb-1"><?= esc($m['nama_mobil']) ?></h5>
                        <p class="text-muted small mb-3">
                            <i class="bi bi-signpost-2"></i> <?= esc($m['plat_nomor']) ?>
                            <?php if (!empty($m['warna'])): ?> · <i class="bi bi-palette"></i> <?= esc($m['warna']) ?><?php endif; ?>
                                <?php if (!empty($m['kapasitas'])): ?> · <i class="bi bi-people"></i> <?= esc($m['kapasitas']) ?> seat<?php endif; ?>
                        </p>
                        <div class="mt-auto d-flex justify-content-between align-items-end pt-3 border-top">
                            <div>
                                <small class="text-muted d-block">per hari</small>
                                <strong class="fs-5 text-primary"><?= rupiah($m['tarif_harian']) ?></strong>
                            </div>
                            <a href="<?= base_url("pelanggan/pemesanan/create/{$m['id_mobil']}") ?>" class="btn btn-primary lift">
                                <i class="bi bi-cart-plus"></i> Pesan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>