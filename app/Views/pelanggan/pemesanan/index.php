<?php

/** @var string $title */
/** @var array<int, array<string, mixed>> $pemesanan */
?>
<div class="page-head d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2 fade-in">
    <div>
        <h2 class="fw-bold mb-1"><i class="bi bi-journal-bookmark text-primary"></i> <?= esc($title) ?></h2>
        <p class="text-muted mb-0 small">Seluruh riwayat pemesanan Anda.</p>
    </div>
    <a href="<?= base_url('pelanggan/katalog') ?>" class="btn btn-outline-primary lift"><i class="bi bi-grid"></i> Lihat Katalog</a>
</div>
<div class="card shadow-sm border-0 fade-in">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Kode</th>
                    <th>Mobil</th>
                    <th>Periode Sewa</th>
                    <th class="text-end">Total</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pemesanan)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="empty-state"><i class="bi bi-inbox"></i>
                                <h5 class="mt-2">Belum ada pemesanan</h5><a href="<?= base_url('pelanggan/katalog') ?>" class="btn btn-primary lift mt-2"><i class="bi bi-cart-plus"></i> Pesan Mobil</a>
                            </div>
                        </td>
                    </tr>
                    <?php else: foreach ($pemesanan as $p): $st = $p['status_pemesanan']; ?>
                        <tr>
                            <td class="ps-3"><strong><?= esc($p['kode_pemesanan']) ?></strong></td>
                            <td><?= esc($p['nama_mobil']) ?> <small class="text-muted d-block"><?= esc($p['plat_nomor']) ?></small></td>
                            <td><?= tgl_indo_short($p['tanggal_mulai']) ?><br><small class="text-muted">s/d <?= tgl_indo_short($p['tanggal_selesai']) ?></small></td>
                            <td class="text-end fw-semibold"><?= rupiah($p['total_biaya']) ?></td>
                            <td><?= status_badge($st) ?></td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <?php if ($st === 'menunggu_pembayaran'): ?>
                                        <a href="<?= base_url("pelanggan/pembayaran/create/{$p['id_pemesanan']}") ?>" class="btn btn-success lift" title="Bayar"><i class="bi bi-credit-card"></i></a>
                                        <form action="<?= base_url("pelanggan/pemesanan/batalkan/{$p['id_pemesanan']}") ?>" method="POST" class="d-inline" onsubmit="return confirm('Batalkan pemesanan ini?')"><?= csrf_field() ?><button class="btn btn-outline-danger" title="Batal"><i class="bi bi-x-circle"></i></button></form>
                                    <?php elseif ($st === 'menunggu_verifikasi'): ?>
                                        <span class="text-info small"><i class="bi bi-hourglass-split"></i> menunggu verifikasi</span>
                                    <?php elseif (in_array($st, ['dibayar'])): ?>
                                        <form action="<?= base_url("pelanggan/pemesanan/batalkan/{$p['id_pemesanan']}") ?>" method="POST" class="d-inline" onsubmit="return confirm('Batalkan pemesanan ini?')"><?= csrf_field() ?><button class="btn btn-outline-danger" title="Batal"><i class="bi bi-x-circle"></i></button></form>
                                    <?php else: ?><span class="text-muted small">—</span><?php endif; ?>
                                </div>
                            </td>
                        </tr>
                <?php endforeach;
                endif; ?>
            </tbody>
        </table>
    </div>
</div>