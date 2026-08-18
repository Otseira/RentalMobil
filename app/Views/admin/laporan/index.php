<?php

/** @var string $title */ ?>
<div class="page-head mb-4">
    <h2 class="fw-bold mb-1"><i class="bi bi-graph-up text-primary"></i> <?= esc($title) ?></h2>
    <p class="text-muted mb-0 small">Pilih jenis laporan yang ingin ditampilkan.</p>
</div>
<div class="row g-4">
    <a href="<?= base_url('laporan/pemesanan') ?>" class="col-md-6 text-decoration-none">
        <div class="card shadow-sm border-0 h-100 lift">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="fs-1 text-primary"><i class="bi bi-journal-bookmark"></i></div>
                <div>
                    <h5 class="fw-bold mb-1 text-dark">Laporan Pemesanan</h5>
                    <p class="text-muted mb-0 small">Rekap pemesanan per periode, lengkap dengan total biaya.</p>
                </div>
            </div>
        </div>
    </a>
    <a href="<?= base_url('laporan/pendapatan') ?>" class="col-md-6 text-decoration-none">
        <div class="card shadow-sm border-0 h-100 lift">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="fs-1 text-success"><i class="bi bi-cash-stack"></i></div>
                <div>
                    <h5 class="fw-bold mb-1 text-dark">Laporan Pendapatan</h5>
                    <p class="text-muted mb-0 small">Total pemasukan per bulan dari pembayaran lunas.</p>
                </div>
            </div>
        </div>
    </a>
</div>