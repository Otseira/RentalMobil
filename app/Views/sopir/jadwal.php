<?php

/** @var string $title */
/** @var array<int, array<string, mixed>> $jadwal */
?>
<div class="page-head mb-4 fade-in">
    <h2 class="fw-bold mb-1"><i class="bi bi-calendar-check text-warning"></i> <?= esc($title) ?></h2>
    <p class="text-muted mb-0 small">Daftar tugas keberangkatan Anda. Surat jalan tersedia begitu Anda ditugaskan.</p>
</div>
<div class="row g-4">
    <?php if (empty($jadwal)): ?>
        <div class="col-12">
            <div class="card shadow-sm border-0 fade-in">
                <div class="card-body">
                    <div class="empty-state"><i class="bi bi-calendar-x"></i>
                        <h5 class="mt-2">Belum ada jadwal</h5>
                    </div>
                </div>
            </div>
        </div>
        <?php else: foreach ($jadwal as $i => $j): ?>
            <div class="col-md-6 col-xl-4" style="animation-delay:<?= $i * 60 ?>ms">
                <div class="card shadow-sm border-0 h-100 lift fade-in">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2"><strong class="fs-6"><?= esc($j['kode_pemesanan']) ?></strong><?= status_badge($j['status_pemesanan']) ?></div>
                        <p class="mb-1"><i class="bi bi-car-front text-primary"></i> <strong><?= esc($j['nama_mobil']) ?></strong> (<?= esc($j['plat_nomor']) ?>)</p>
                        <p class="mb-1 text-muted small"><i class="bi bi-person"></i> <?= esc($j['nama_pelanggan']) ?> · <i class="bi bi-telephone"></i> <?= esc($j['telepon_pelanggan']) ?></p>
                        <p class="mb-3 text-muted small"><i class="bi bi-calendar-range"></i> <?= tgl_indo($j['tanggal_mulai']) ?> – <?= tgl_indo($j['tanggal_selesai']) ?></p>
                        <div class="d-flex gap-2">
                            <a href="<?= base_url("sopir/jadwal/detail/{$j['id_pemesanan']}") ?>" class="btn btn-sm btn-outline-primary lift flex-grow-1"><i class="bi bi-eye"></i> Detail</a>
                            <a href="<?= base_url("sopir/surat-jalan/{$j['id_pemesanan']}") ?>" target="_blank" class="btn btn-sm btn-primary lift flex-grow-1"><i class="bi bi-printer"></i> Surat Jalan</a>
                        </div>
                    </div>
                </div>
            </div>
    <?php endforeach;
    endif; ?>
</div>