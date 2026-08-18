<?php $this->extend('layouts/auth'); ?>

<?php $this->section('content'); ?>
<div class="card shadow-lg border-0">
    <div class="card-body p-5">
        <div class="text-center mb-4">
            <i class="bi bi-car-front display-3 text-primary"></i>
            <h3 class="mt-2">Rental Mobil</h3>
            <p class="text-muted">Silakan login untuk melanjutkan</p>
        </div>

        <form action="<?= base_url('auth/login') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Username / Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="login" class="form-control" value="<?= old('login') ?>" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </button>
        </form>

        <hr>
        <p class="text-center mb-0">
            Belum punya akun? <a href="<?= base_url('auth/register') ?>">Daftar di sini</a>
        </p>
    </div>
</div>
<?php $this->endSection(); ?>