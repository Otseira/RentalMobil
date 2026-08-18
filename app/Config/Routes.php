<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ==================== AUTH (tamu) ====================
$routes->group('auth', ['filter' => 'guest'], function ($routes) {
    $routes->get('login', 'Auth\LoginController::index');
    $routes->post('login', 'Auth\LoginController::login');
    $routes->get('register', 'Auth\RegisterController::index');
    $routes->post('register', 'Auth\RegisterController::store');
});

$routes->get('logout', 'Auth\LoginController::logout', ['filter' => 'auth']);

// ==================== ADMIN & OPERATOR ====================
$routes->group('', ['filter' => 'auth'], function ($routes) {

    $routes->get('dashboard', 'Admin\DashboardController::index');

    // 🔒 USER: admin only
    $routes->group('users', ['filter' => 'role:admin'], function ($routes) {
        $routes->get('/', 'Admin\UserController::index');
        $routes->get('create', 'Admin\UserController::create');
        $routes->post('store', 'Admin\UserController::store');
        $routes->get('edit/(:num)', 'Admin\UserController::edit/$1');
        $routes->post('update/(:num)', 'Admin\UserController::update/$1');
        $routes->post('delete/(:num)', 'Admin\UserController::delete/$1');
    });

    // PELANGGAN: operasional = admin+operator, HAPUS = admin only
    $routes->group('pelanggan', ['filter' => 'role:admin,operator'], function ($routes) {
        $routes->get('/', 'Admin\PelangganController::index');
        $routes->get('create', 'Admin\PelangganController::create');
        $routes->post('store', 'Admin\PelangganController::store');
        $routes->get('edit/(:num)', 'Admin\PelangganController::edit/$1');
        $routes->post('update/(:num)', 'Admin\PelangganController::update/$1');
        $routes->post('delete/(:num)', 'Admin\PelangganController::delete/$1', ['filter' => 'role:admin']);
    });

    // JENIS MOBIL: operasional = admin+operator, HAPUS = admin only
    $routes->group('jenis-mobil', ['filter' => 'role:admin,operator'], function ($routes) {
        $routes->get('/', 'Admin\JenisMobilController::index');
        $routes->get('create', 'Admin\JenisMobilController::create');
        $routes->post('store', 'Admin\JenisMobilController::store');
        $routes->get('edit/(:num)', 'Admin\JenisMobilController::edit/$1');
        $routes->post('update/(:num)', 'Admin\JenisMobilController::update/$1');
        $routes->post('delete/(:num)', 'Admin\JenisMobilController::delete/$1', ['filter' => 'role:admin']);
    });

    // MOBIL: operasional = admin+operator, HAPUS = admin only
    $routes->group('mobil', ['filter' => 'role:admin,operator'], function ($routes) {
        $routes->get('/', 'Admin\MobilController::index');
        $routes->get('create', 'Admin\MobilController::create');
        $routes->post('store', 'Admin\MobilController::store');
        $routes->get('edit/(:num)', 'Admin\MobilController::edit/$1');
        $routes->post('update/(:num)', 'Admin\MobilController::update/$1');
        $routes->post('delete/(:num)', 'Admin\MobilController::delete/$1', ['filter' => 'role:admin']);
    });

    // PEMESANAN: admin+operator
    $routes->group('pemesanan', ['filter' => 'role:admin,operator'], function ($routes) {
        $routes->get('/', 'Admin\PemesananController::index');
        $routes->get('create', 'Admin\PemesananController::create');
        $routes->post('store', 'Admin\PemesananController::store');
        $routes->get('detail/(:num)', 'Admin\PemesananController::detail/$1');
        $routes->get('edit/(:num)', 'Admin\PemesananController::edit/$1');
        $routes->post('update/(:num)', 'Admin\PemesananController::update/$1');
        $routes->post('batalkan/(:num)', 'Admin\PemesananController::batalkan/$1');
        $routes->get('surat-jalan/(:num)', 'Admin\PemesananController::suratJalan/$1');
        $routes->get('surat-jalan/(:num)/pdf', 'Admin\PemesananController::exportSuratJalan/$1');
        $routes->get('ajax/mobil-tersedia', 'Admin\PemesananController::getMobilTersedia');
        $routes->get('ajax/sopir-tersedia', 'Admin\PemesananController::getSopirTersedia');
    });

    // PEMBAYARAN: admin+operator
    $routes->group('pembayaran', ['filter' => 'role:admin,operator'], function ($routes) {
        $routes->get('/', 'Admin\PembayaranController::index');
        $routes->get('create/(:num)', 'Admin\PembayaranController::create/$1');
        $routes->post('store/(:num)', 'Admin\PembayaranController::store/$1');
        $routes->get('detail/(:num)', 'Admin\PembayaranController::detail/$1');
        $routes->get('kwitansi/(:num)', 'Admin\PembayaranController::kwitansi/$1');
        $routes->get('kwitansi/(:num)/pdf', 'Admin\PembayaranController::exportKwitansi/$1');
    });

    // KEBERANGKATAN: admin+operator
    $routes->group('keberangkatan', ['filter' => 'role:admin,operator'], function ($routes) {
        $routes->get('/', 'Admin\KeberangkatanController::index');
        $routes->get('create/(:num)', 'Admin\KeberangkatanController::create/$1');
        $routes->post('store/(:num)', 'Admin\KeberangkatanController::store/$1');
        $routes->get('detail/(:num)', 'Admin\KeberangkatanController::detail/$1');
    });

    // PENGEMBALIAN: admin+operator
    $routes->group('pengembalian', ['filter' => 'role:admin,operator'], function ($routes) {
        $routes->get('/', 'Admin\PengembalianController::index');
        $routes->get('create/(:num)', 'Admin\PengembalianController::create/$1');
        $routes->post('store/(:num)', 'Admin\PengembalianController::store/$1');
        $routes->get('detail/(:num)', 'Admin\PengembalianController::detail/$1');
    });

    // 🔒 LAPORAN: admin only
    $routes->group('laporan', ['filter' => 'role:admin'], function ($routes) {
        $routes->get('/', 'Admin\LaporanController::index');
        $routes->get('pemesanan', 'Admin\LaporanController::pemesanan');
        $routes->get('pendapatan', 'Admin\LaporanController::pendapatan');
        $routes->get('export', 'Admin\LaporanController::export');
    });
});

// ==================== PELANGGAN (portal) ====================
$routes->group('pelanggan', ['filter' => 'auth'], function ($routes) {
    $routes->get('katalog', 'Pelanggan\KatalogController::index');
    $routes->get('pemesanan', 'Pelanggan\PemesananController::index');
    $routes->get('pemesanan/create/(:num)', 'Pelanggan\PemesananController::create/$1');
    $routes->post('pemesanan/store', 'Pelanggan\PemesananController::store');
    $routes->get('pemesanan/detail/(:num)', 'Pelanggan\PemesananController::detail/$1');
    $routes->post('pemesanan/batalkan/(:num)', 'Pelanggan\PemesananController::batalkan/$1');
});

// ==================== SOPIR (portal) ====================
$routes->group('sopir', ['filter' => 'auth'], function ($routes) {
    $routes->get('jadwal', 'Sopir\JadwalController::index');
    $routes->get('jadwal/detail/(:num)', 'Sopir\JadwalController::detail/$1');
});

// ==================== PROFIL ====================
$routes->group('profil', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Admin\UserController::profil');
    $routes->post('update', 'Admin\UserController::updateProfil');
    $routes->post('ganti-password', 'Admin\UserController::gantiPassword');
});

// Default route
$routes->get('/', function () {
    if (session()->get('logged_in')) {
        return redirect()->to('dashboard');
    }
    return redirect()->to('auth/login');
});