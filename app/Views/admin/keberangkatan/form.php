<?php

/** @var string $title */
/** @var array $pemesanan */
$p = $pemesanan;
?>
<div class="page-head d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-box-arrow-right text-primary"></i> <?= esc($title) ?></h2>
    <a href="<?= base_url('keberangkatan') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>
<div class="row g-4">
    <div class="col-lg-7">
        <form action="<?= base_url("keberangkatan/store/{$p['id_pemesanan']}") ?>" method="POST" enctype="multipart/form-data" class="card shadow-sm border-0 fade-in">
            <?= csrf_field() ?>
            <div class="card-body">
                <div class="mb-3"><label class="form-label">Tanggal & Waktu Berangkat</label>
                    <input type="datetime-local" name="tanggal_berangkat" class="form-control" value="<?= old('tanggal_berangkat', date('Y-m-d\TH:i')) ?>">
                </div>
                <div class="mb-3"><label class="form-label">Lokasi Berangkat</label>
                    <input type="text" name="lokasi_berangkat" class="form-control" value="<?= old('lokasi_berangkat') ?>">
                </div>
                <div class="mb-3"><label class="form-label">Kondisi Mobil</label>
                    <textarea name="kondisi_mobil" class="form-control" rows="2"><?= old('kondisi_mobil') ?></textarea>
                </div>
                <div class="mb-3"><label class="form-label">Foto Kondisi</label>
                    <input type="file" name="foto_berangkat" class="form-control" accept="image/*">
                </div>
                <div class="mb-3"><label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2"><?= old('keterangan') ?></textarea>
                </div>
            </div>
            <div class="card-footer bg-white"><button class="btn btn-primary w-100 btn-lg lift"><i class="bi bi-check2-circle"></i> Simpan & Tandai Berangkat</button></div>
        </form>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm border-0 fade-in">
            <div class="card-body">
                <p class="mb-1"><strong><?= esc($p['kode_pemesanan']) ?></strong></p>
                <p class="mb-1 text-muted"><?= esc($p['nama_pelanggan']) ?></p>
                <p class="mb-1 text-muted"><?= esc($p['nama_mobil']) ?> (<?= esc($p['plat_nomor']) ?>)</p>
                <p class="mb-0 text-muted">Sopir: <?= esc($p['nama_sopir'] ?? 'Lepas Kunci') ?></p>
            </div>
        </div>
    </div>
</div>