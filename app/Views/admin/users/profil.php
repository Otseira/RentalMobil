<?php

/** @var string $title */
/** @var array $user */
$u = $user;
?>
<div class="page-head mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-person-circle text-primary"></i> <?= esc($title) ?></h2>
</div>
<div class="row g-4">
    <div class="col-lg-7">
        <form action="<?= base_url('profil/update') ?>" method="POST" class="card shadow-sm border-0 fade-in">
            <?= csrf_field() ?>
            <div class="card-header bg-white fw-semibold">Informasi Profil</div>
            <div class="card-body">
                <div class="mb-3"><label class="form-label">Nama Lengkap</label><input type="text" name="nama_lengkap" class="form-control" value="<?= old('nama_lengkap', $u['nama_lengkap']) ?>" required></div>
                <div class="mb-3"><label class="form-label">No. Telepon</label><input type="text" name="no_telepon" class="form-control" value="<?= old('no_telepon', $u['no_telepon']) ?>"></div>
                <div class="mb-3"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control" rows="2"><?= old('alamat', $u['alamat']) ?></textarea></div>
            </div>
            <div class="card-footer bg-white"><button class="btn btn-primary lift"><i class="bi bi-save"></i> Simpan Profil</button></div>
        </form>
    </div>
    <div class="col-lg-5">
        <form action="<?= base_url('profil/ganti-password') ?>" method="POST" class="card shadow-sm border-0 fade-in">
            <?= csrf_field() ?>
            <div class="card-header bg-white fw-semibold">Ganti Password</div>
            <div class="card-body">
                <div class="mb-3"><label class="form-label">Password Lama</label><input type="password" name="password_lama" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Password Baru</label><input type="password" name="password_baru" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Konfirmasi</label><input type="password" name="password_konfirmasi" class="form-control" required></div>
            </div>
            <div class="card-footer bg-white"><button class="btn btn-warning lift"><i class="bi bi-key"></i> Ganti Password</button></div>
        </form>
    </div>
</div>