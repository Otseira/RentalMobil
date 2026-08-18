<?php

/** @var string $title */
/** @var string $action */
/** @var array|null $user */
$u = $user ?? [];
$isEdit = ($action === 'edit');
?>
<div class="page-head d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-person-<?= $isEdit ? 'fill-dash' : 'plus' ?> text-primary"></i> <?= esc($title) ?></h2>
    <a href="<?= base_url('users') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>
<form action="<?= base_url($isEdit ? "users/update/{$u['id_user']}" : 'users/store') ?>" method="POST" class="card shadow-sm border-0 fade-in" style="max-width:760px;">
    <?= csrf_field() ?>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Nama Lengkap *</label><input type="text" name="nama_lengkap" class="form-control" value="<?= old('nama_lengkap', $u['nama_lengkap'] ?? '') ?>" required></div>
            <div class="col-md-6"><label class="form-label">Username *</label><input type="text" name="username" class="form-control" value="<?= old('username', $u['username'] ?? '') ?>" required></div>
            <div class="col-md-6"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" value="<?= old('email', $u['email'] ?? '') ?>" required></div>
            <div class="col-md-6"><label class="form-label">No. Telepon</label><input type="text" name="no_telepon" class="form-control" value="<?= old('no_telepon', $u['no_telepon'] ?? '') ?>"></div>
            <div class="col-md-6"><label class="form-label">Password <?= $isEdit ? '<small class="text-muted">(kosongkan jika tidak diubah)</small>' : '*' ?></label>
                <input type="password" name="password" class="form-control" <?= $isEdit ? '' : 'required' ?>>
            </div>
            <div class="col-md-6"><label class="form-label">Role *</label>
                <select name="role" class="form-select" required>
                    <?php foreach (['admin', 'operator', 'pelanggan', 'sopir'] as $r): ?>
                        <option value="<?= $r ?>" <?= old('role', $u['role'] ?? '') === $r ? 'selected' : '' ?> class="text-capitalize"><?= ucfirst($r) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control" rows="2"><?= old('alamat', $u['alamat'] ?? '') ?></textarea></div>
            <div class="col-12">
                <div class="form-check">
                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="act" <?= old('is_active', $u['is_active'] ?? 1) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="act">Akun aktif</label>
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer bg-white"><button class="btn btn-primary btn-lg lift"><i class="bi bi-save"></i> Simpan</button></div>
</form>