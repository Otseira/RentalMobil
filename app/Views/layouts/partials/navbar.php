<?php
$nama = session()->get('nama') ?? 'User';
$role = session()->get('role') ?? '';
?>
<nav class="navbar navbar-expand navbar-light bg-white shadow-sm px-3 px-md-4 sticky-top">
    <div class="container-fluid">
        <button class="navbar-toggler d-md-none me-2 border-0" type="button" id="sidebarToggle" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <span class="navbar-brand d-md-none fw-bold mb-0">
            <i class="bi bi-car-front-fill text-primary"></i> RentalMobil
        </span>

        <div class="ms-auto d-flex align-items-center">
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width:38px;height:38px;">
                        <?= esc(strtoupper(substr($nama, 0, 1))) ?>
                    </div>
                    <div class="ms-2 d-none d-sm-block text-start">
                        <div class="fw-semibold small mb-0"><?= esc($nama) ?></div>
                        <div class="text-muted" style="font-size:.7rem;"><?= esc(ucfirst($role)) ?></div>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li><a class="dropdown-item" href="<?= base_url('profil') ?>"><i class="bi bi-person-circle me-1"></i> Profil Saya</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item text-danger" href="<?= base_url('logout') ?>" onclick="return confirm('Yakin ingin logout?')"><i class="bi bi-box-arrow-left me-1"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>