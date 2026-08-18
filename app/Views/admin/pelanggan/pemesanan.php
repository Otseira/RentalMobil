<?php

/** @var string $title */
/** @var array<int, array<string, mixed>> $pemesanan */
?>
<div class="page-head mb-4">
    <h2 class="fw-bold mb-1"><i class="bi bi-journal-bookmark text-primary"></i> <?= esc($title) ?></h2>
    <p class="text-muted mb-0 small">Riwayat pemesanan Anda.</p>
</div>
<div class="card shadow-sm border-0 fade-in">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Kode</th>
                    <th>Mobil</th>
                    <th>Periode</th>
                    <th class="text-end">Total</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pemesanan)): ?><tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="empty-state"><i class="bi bi-inbox"></i>
                                <h5 class="mt-2">Belum ada pemesanan</h5><a href="<?= base_url('pelanggan/katalog') ?>" class="btn btn-primary mt-2">Lihat Katalog</a>
                            </div>
                        </td>
                    </tr>
                    <?php else: foreach ($pemesanan as $p): ?>
                        <tr>
                            <td class="ps-3"><strong><?= esc($p['kode_pemesanan']) ?></strong></td>
                            <td><?= esc($p['nama_mobil']) ?></td>
                            <td><?= tgl_indo_short($p['tanggal_mulai']) ?> – <?= tgl_indo_short($p['tanggal_selesai']) ?></td>
                            <td class="text-end fw-semibold"><?= rupiah($p['total_biaya']) ?></td>
                            <td><?= status_badge($p['status_pemesanan']) ?></td>
                            <td class="text-center"><?php if (in_array($p['status_pemesanan'], ['menunggu_pembayaran', 'dibayar'])): ?>
                                    <form action="<?= base_url("pelanggan/pemesanan/batalkan/{$p['id_pemesanan']}") ?>" method="POST" class="d-inline" onsubmit="return confirm('Batalkan pemesanan ini?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-circle"></i> Batal</button></form>
                                <?php else: ?><span class="text-muted small">-</span><?php endif; ?>
                            </td>
                        </tr>
                <?php endforeach;
                endif; ?>
            </tbody>
        </table>
    </div>
</div>