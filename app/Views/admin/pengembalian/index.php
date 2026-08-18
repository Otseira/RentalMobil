<?php

/** @var string $title */
/** @var array<int, array<string, mixed>> $pengembalian */
?>
<div class="page-head mb-4">
    <h2 class="fw-bold mb-1"><i class="bi bi-box-arrow-in-left text-info"></i> <?= esc($title) ?></h2>
    <p class="text-muted mb-0 small">Catatan pengembalian armada.</p>
</div>
<div class="card shadow-sm border-0 fade-in">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Kode</th>
                    <th>Pelanggan</th>
                    <th>Mobil</th>
                    <th>Kembali</th>
                    <th class="text-end">Denda</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pengembalian)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="empty-state"><i class="bi bi-arrow-return-left"></i>
                                <h5 class="mt-2">Belum ada pengembalian</h5>
                            </div>
                        </td>
                    </tr>
                    <?php else: foreach ($pengembalian as $g): ?>
                        <tr>
                            <td class="ps-3"><strong><?= esc($g['kode_pemesanan']) ?></strong></td>
                            <td><?= esc($g['nama_pelanggan']) ?></td>
                            <td><?= esc($g['nama_mobil']) ?></td>
                            <td><?= tgl_waktu_indo($g['tanggal_kembali']) ?> <?= $g['terlambat_hari'] > 0 ? "<span class='badge bg-danger'>+{$g['terlambat_hari']} hari</span>" : '' ?></td>
                            <td class="text-end fw-semibold <?= $g['denda'] > 0 ? 'text-danger' : 'text-muted' ?>"><?= rupiah($g['denda']) ?></td>
                        </tr>
                <?php endforeach;
                endif; ?>
            </tbody>
        </table>
    </div>
</div>