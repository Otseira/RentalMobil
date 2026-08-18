<?php

/** @var string $title */
/** @var array $pemesanan */
$p = $pemesanan;
?>
<div class="page-head d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-box-arrow-in-left text-info"></i> <?= esc($title) ?></h2>
    <a href="<?= base_url('pengembalian') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>
<div class="row g-4">
    <div class="col-lg-7">
        <form action="<?= base_url("pengembalian/store/{$p['id_pemesanan']}") ?>" method="POST" enctype="multipart/form-data" class="card shadow-sm border-0 fade-in">
            <?= csrf_field() ?>
            <div class="card-body">
                <div class="mb-3"><label class="form-label">Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali" class="form-control" value="<?= old('tanggal_kembali', date('Y-m-d')) ?>">
                </div>
                <div class="mb-3"><label class="form-label">Kondisi Mobil Saat Kembali</label>
                    <textarea name="kondisi_mobil" class="form-control" rows="2"><?= old('kondisi_mobil') ?></textarea>
                </div>
                <div class="mb-3"><label class="form-label">Foto Kondisi</label>
                    <input type="file" name="foto_kembali" class="form-control" accept="image/*">
                </div>
                <div class="mb-3"><label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2"><?= old('keterangan') ?></textarea>
                </div>
            </div>
            <div class="card-footer bg-white"><button class="btn btn-info text-white w-100 btn-lg lift"><i class="bi bi-check2-circle"></i> Simpan & Selesaikan</button></div>
        </form>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm border-0 fade-in">
            <div class="card-body">
                <p class="mb-1"><strong><?= esc($p['kode_pemesanan']) ?></strong></p>
                <p class="mb-1 text-muted">Seharusnya kembali: <strong><?= tgl_indo($p['tanggal_selesai']) ?></strong></p>
                <p class="mb-0 text-muted">Tarif/hari: <?= rupiah($p['biaya_mobil'] / max(1, $p['lama_sewa'])) ?> <small>(denda 50%/hari terlambat)</small></p>
            </div>
        </div>
    </div>
</div>