<?php
$role       = session()->get('role');
$currentUri = uri_string();
?>
<nav class="sidebar text-white" id="appSidebar">
    <div class="sidebar-brand d-flex align-items-center gap-2 px-3 py-3 border-bottom border-secondary">
        <i class="bi bi-car-front-fill fs-4"></i>
        <span class="fw-bold fs-5">RentalMobil</span>
        <button type="button" class="btn-close btn-close-white ms-auto d-md-none" id="sidebarClose" aria-label="Tutup"></button>
    </div>

    <div class="sidebar-menu px-2 py-2">
        <ul class="nav flex-column">
            <?php if (in_array($role, ['admin', 'operator'])): ?>
                <li class="nav-item"><a class="nav-link <?= $currentUri === 'dashboard' ? 'active' : '' ?>" href="<?= base_url('dashboard') ?>"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link <?= str_starts_with($currentUri, 'pemesanan') ? 'active' : '' ?>" href="<?= base_url('pemesanan') ?>"><i class="bi bi-journal-bookmark"></i> Pemesanan</a></li>
                <li class="nav-item"><a class="nav-link <?= str_starts_with($currentUri, 'pembayaran') ? 'active' : '' ?>" href="<?= base_url('pembayaran') ?>"><i class="bi bi-cash-stack"></i> Pembayaran</a></li>
                <li class="nav-item"><a class="nav-link <?= str_starts_with($currentUri, 'keberangkatan') ? 'active' : '' ?>" href="<?= base_url('keberangkatan') ?>"><i class="bi bi-box-arrow-right"></i> Keberangkatan</a></li>
                <li class="nav-item"><a class="nav-link <?= str_starts_with($currentUri, 'pengembalian') ? 'active' : '' ?>" href="<?= base_url('pengembalian') ?>"><i class="bi bi-box-arrow-in-left"></i> Pengembalian</a></li>
                <li class="nav-item"><a class="nav-link <?= str_starts_with($currentUri, 'pelanggan') ? 'active' : '' ?>" href="<?= base_url('pelanggan') ?>"><i class="bi bi-people"></i> Pelanggan</a></li>
                <li class="nav-item"><a class="nav-link <?= str_starts_with($currentUri, 'mobil') ? 'active' : '' ?>" href="<?= base_url('mobil') ?>"><i class="bi bi-car-front"></i> Mobil</a></li>
                <li class="nav-item"><a class="nav-link <?= str_starts_with($currentUri, 'jenis-mobil') ? 'active' : '' ?>" href="<?= base_url('jenis-mobil') ?>"><i class="bi bi-tags"></i> Jenis Mobil</a></li>
                <?php if ($role === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link <?= str_starts_with($currentUri, 'users') ? 'active' : '' ?>" href="<?= base_url('users') ?>"><i class="bi bi-person-gear"></i> User</a></li>
                    <li class="nav-item"><a class="nav-link <?= str_starts_with($currentUri, 'laporan') ? 'active' : '' ?>" href="<?= base_url('laporan') ?>"><i class="bi bi-graph-up"></i> Laporan</a></li>
                <?php endif; ?>
            <?php elseif ($role === 'pelanggan'): ?>
                <li class="nav-item"><a class="nav-link <?= str_starts_with($currentUri, 'pelanggan/katalog') ? 'active' : '' ?>" href="<?= base_url('pelanggan/katalog') ?>"><i class="bi bi-grid"></i> Katalog Mobil</a></li>
                <li class="nav-item"><a class="nav-link <?= str_starts_with($currentUri, 'pelanggan/pemesanan') ? 'active' : '' ?>" href="<?= base_url('pelanggan/pemesanan') ?>"><i class="bi bi-journal-bookmark"></i> Pemesanan Saya</a></li>
            <?php elseif ($role === 'sopir'): ?>
                <li class="nav-item"><a class="nav-link <?= str_starts_with($currentUri, 'sopir/jadwal') ? 'active' : '' ?>" href="<?= base_url('sopir/jadwal') ?>"><i class="bi bi-calendar-check"></i> Jadwal Saya</a></li>
            <?php endif; ?>
        </ul>

        <hr class="text-secondary my-2">

        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link <?= $currentUri === 'profil' ? 'active' : '' ?>" href="<?= base_url('profil') ?>"><i class="bi bi-person-circle"></i> Profil</a></li>
            <li class="nav-item"><a class="nav-link link-danger" href="<?= base_url('logout') ?>" onclick="return confirm('Yakin ingin logout?')"><i class="bi bi-box-arrow-left"></i> Logout</a></li>
        </ul>
    </div>
</nav>