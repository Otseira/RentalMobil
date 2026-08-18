<?php

/** @var string $title */
/** @var string $action */
/** @var array|null $mobil */
/** @var array $jenisMobil */
$m = $mobil ?? [];
$isEdit = ($action === 'edit');
$isAdmin = (session()->get('role') === 'admin');
?>
<div class="page-head d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-car-front-fill text-primary"></i> <?= esc($title) ?></h2>
    <a href="<?= base_url('mobil') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>
<form action="<?= base_url($isEdit ? "mobil/update/{$m['id_mobil']}" : 'mobil/store') ?>" method="POST" enctype="multipart/form-data" class="card shadow-sm border-0 fade-in" style="max-width:820px;">
    <?= csrf_field() ?>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Nama Mobil *</label><input type="text" name="nama_mobil" class="form-control" value="<?= old('nama_mobil', $m['nama_mobil'] ?? '') ?>" required></div>
            <div class="col-md-6"><label class="form-label">Plat Nomor *</label><input type="text" name="plat_nomor" class="form-control" value="<?= old('plat_nomor', $m['plat_nomor'] ?? '') ?>" required></div>
            <div class="col-md-6"><label class="form-label">Jenis Mobil *</label>
                <select name="id_jenis" class="form-select" required>
                    <option value="">-- Pilih --</option>
                    <?php foreach ($jenisMobil as $j): ?>
                        <option value="<?= $j['id_jenis'] ?>" <?= old('id_jenis', $m['id_jenis'] ?? '') == $j['id_jenis'] ? 'selected' : '' ?>><?= esc($j['nama_jenis']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2"><label class="form-label">Tahun</label><input type="number" name="tahun" class="form-control" value="<?= old('tahun', $m['tahun'] ?? '') ?>"></div>
            <div class="col-md-2"><label class="form-label">Warna</label><input type="text" name="warna" class="form-control" value="<?= old('warna', $m['warna'] ?? '') ?>"></div>
            <div class="col-md-2"><label class="form-label">Kapasitas</label><input type="number" name="kapasitas" class="form-control" value="<?= old('kapasitas', $m['kapasitas'] ?? '') ?>"></div>
            <div class="col-md-6">
                <label class="form-label">Tarif Harian * <?= $isAdmin ? '' : '<small class="text-muted">(hanya admin yang dapat mengubah)</small>' ?></label>
                <div class="input-group"><span class="input-group-text">Rp</span>
                    <input type="number" name="tarif_harian" class="form-control"
                        value="<?= old('tarif_harian', $m['tarif_harian'] ?? '') ?>"
                        <?= $isAdmin ? 'required' : 'readonly' ?>>
                </div>
            </div>
            <div class="col-md-6"><label class="form-label">Foto <?= $isEdit && !empty($m['foto']) ? '<small class="text-muted">(kosongkan jika tidak diganti)</small>' : '' ?></label>
                <input type="file" name="foto" class="form-control" accept="image/*">
                <?php if ($isEdit && !empty($m['foto'])): ?><img src="<?= base_url('uploads/mobil/' . $m['foto']) ?>" class="mt-2 rounded" style="max-height:90px;"><?php endif; ?>
            </div>
            <div class="col-12"><label class="form-label">Keterangan</label><textarea name="keterangan" class="form-control" rows="2"><?= old('keterangan', $m['keterangan'] ?? '') ?></textarea></div>
        </div>
    </div>
    <div class="card-footer bg-white"><button class="btn btn-primary btn-lg lift"><i class="bi bi-save"></i> Simpan</button></div>
</form>