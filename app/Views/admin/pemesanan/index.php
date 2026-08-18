<?php

/** @var string $title */
/** @var array<int, array<string, mixed>> $pembayaran */
?>
<div class="page-head mb-4">
    <h2 class="fw-bold mb-1"><i class="bi bi-cash-stack text-success"></i> <?= esc($title) ?></h2>
    <p class="text-muted mb-0 small">Riwayat pembayaran. Baris <span class="badge bg-info">pending</span> menunggu verifikasi Anda.</p>
</div>
<div class="card shadow-sm border-0 fade-in">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Kode</th>
                    <th>Pelanggan</th>
                    <th class="text-end">Jumlah</th>
                    <th>Metode</th>
                    <th>Diunggah</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pembayaran)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="empty-state"><i class="bi bi-wallet2"></i>
                                <h5 class="mt-2">Belum ada pembayaran</h5>
                            </div>
                        </td>
                    </tr>
                    <?php else: foreach ($pembayaran as $b): ?>
                        <tr>
                            <td class="ps-3"><strong><?= esc($b['kode_pemesanan']) ?></strong></td>
                            <td><?= esc($b['nama_pelanggan']) ?></td>
                            <td class="text-end fw-semibold"><?= rupiah($b['jumlah_bayar']) ?></td>
                            <td class="text-capitalize"><?= esc($b['metode_pembayaran']) ?></td>
                            <td class="small"><?= esc($b['nama_pembayar'] ?? '-') ?></td>
                            <td><?php
                                $sb = ['lunas' => 'success', 'pending' => 'info', 'ditolak' => 'danger'][$b['status_pembayaran']] ?? 'secondary';
                                $lb = ['lunas' => 'Lunas', 'pending' => 'Pending', 'ditolak' => 'Ditolak'][$b['status_pembayaran']] ?? $b['status_pembayaran'];
                                ?><span class="badge bg-<?= $sb ?>"><?= $lb ?></span></td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <?php if ($b['status_pembayaran'] === 'pending'): ?>
                                        <a href="<?= base_url("pembayaran/verifikasi/{$b['id_pembayaran']}") ?>" class="btn btn-success lift" title="Verifikasi"><i class="bi bi-patch-check"></i></a>
                                    <?php endif; ?>
                                    <?php if (!empty($b['bukti_bayar'])): ?>
                                        <a href="<?= base_url('uploads/pembayaran/' . $b['bukti_bayar']) ?>" target="_blank" class="btn btn-outline-secondary" title="Lihat bukti"><i class="bi bi-image"></i></a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                <?php endforeach;
                endif; ?>
            </tbody>
        </table>
    </div>
</div>