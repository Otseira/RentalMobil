<?php

/** @var string $title */
/** @var array $pemesanan */
/** @var array $sopir */
$p = $pemesanan;
?>
<div class="page-head d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-person-check text-primary"></i> <?= esc($title) ?></h2>
    <a href="<?= base_url("pemesanan/detail/{$p['id_pemesanan']}") ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Lewati</a>
</div>
<div class="alert alert-success fade-in"><i class="bi bi-check-circle"></i> Pembayaran sudah sah. Tentukan sopir agar <strong>surat jalan</strong> muncul di akun sopir.</div>
<div class="row g-4">
    <div class="col-lg-7">
        <form action="<?= base_url("pemesanan/assign-sopir/{$p['id_pemesanan']}") ?>" method="POST" class="card shadow-sm border-0 fade-in">
            <?= csrf_field() ?>
            <div class="card-body">
                <label class="form-label">Pilih Sopir <span class="text-danger">*</span></label>
                <select name="id_sopir" class="form-select" required>
                    <option value="">-- Pilih Sopir --</option>
                    <?php foreach ($sopir as $s): ?>
                        <option value="<?= $s['id_user'] ?>" <?= ($p['id_sopir'] ?? '') == $s['id_user'] ? 'selected' : '' ?>><?= esc($s['nama_lengkap']) ?> — <?= esc($s['no_telepon']) ?></option>
                    <?php endforeach; ?>
                </select>
                <small class="text-muted">Biaya sopir Rp 150.000/hari akan ditambahkan ke total.</small>
            </div>
            <div class="card-footer bg-white"><button class="btn btn-primary w-100 btn-lg lift"><i class="bi bi-save"></i> Simpan Sopir</button></div>
        </form>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm border-0 fade-in">
            <div class="card-body">
                <p class="mb-1"><strong><?= esc($p['kode_pemesanan']) ?></strong></p>
                <p class="mb-1 text-muted"><?= esc($p['nama_pelanggan']) ?> · <?= esc($p['nama_mobil']) ?></p>
                <p class="mb-0 text-muted"><?= tgl_indo($p['tanggal_mulai']) ?> – <?= tgl_indo($p['tanggal_selesai']) ?></p>
            </div>
        </div>
    </div>
</div>