<?php

/** @var string $title */
/** @var string $action */
/** @var array|null $jenis */
$j = $jenis ?? [];
$isEdit = ($action === 'edit');
?>
<div class="page-head d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-tag text-primary"></i> <?= esc($title) ?></h2>
    <a href="<?= base_url('jenis-mobil') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>
<form action="<?= base_url($isEdit ? "jenis-mobil/update/{$j['id_jenis']}" : 'jenis-mobil/store') ?>" method="POST" class="card shadow-sm border-0 fade-in" style="max-width:600px;">
    <?= csrf_field() ?>
    <div class="card-body">
        <div class="mb-3"><label class="form-label">Nama Jenis *</label><input type="text" name="nama_jenis" class="form-control" value="<?= old('nama_jenis', $j['nama_jenis'] ?? '') ?>" required></div>
        <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="deskripsi" class="form-control" rows="3"><?= old('deskripsi', $j['deskripsi'] ?? '') ?></textarea></div>
    </div>
    <div class="card-footer bg-white"><button class="btn btn-primary btn-lg lift"><i class="bi bi-save"></i> Simpan</button></div>
</form>