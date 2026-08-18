<?php

/** @var string $title */
/** @var string $action */
/** @var array|null $pelanggan */
$pl = $pelanggan ?? [];
$isEdit = ($action === 'edit');
?>
<div class="page-head d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-person-plus text-success"></i> <?= esc($title) ?></h2>
    <a href="<?= base_url('pelanggan') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>
<form action="<?= base_url($isEdit ? "pelanggan/update/{$pl['id_pelanggan']}" : 'pelanggan/store') ?>" method="POST" class="card shadow-sm border-0 fade-in" style="max-width:760px;">
    <?= csrf_field() ?>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Nama Pelanggan *</label><input type="text" name="nama_pelanggan" class="form-control" value="<?= old('nama_pelanggan', $pl['nama_pelanggan'] ?? '') ?>" required></div>
            <div class="col-md-6"><label class="form-label">No. Telepon *</label><input type="text" name="no_telepon" class="form-control" value="<?= old('no_telepon', $pl['no_telepon'] ?? '') ?>" required></div>
            <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= old('email', $pl['email'] ?? '') ?>"></div>
            <div class="col-md-3"><label class="form-label">No. KTP</label><input type="text" name="no_ktp" class="form-control" value="<?= old('no_ktp', $pl['no_ktp'] ?? '') ?>"></div>
            <div class="col-md-3"><label class="form-label">No. SIM</label><input type="text" name="no_sim" class="form-control" value="<?= old('no_sim', $pl['no_sim'] ?? '') ?>"></div>
            <div class="col-12"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control" rows="2"><?= old('alamat', $pl['alamat'] ?? '') ?></textarea></div>
        </div>
    </div>
    <div class="card-footer bg-white"><button class="btn btn-success btn-lg lift"><i class="bi bi-save"></i> Simpan</button></div>
</form>