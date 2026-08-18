<?php

/** @var string $title */
/** @var array<int, array<string, mixed>> $keberangkatan */
?>
<div class="page-head mb-4">
    <h2 class="fw-bold mb-1"><i class="bi bi-box-arrow-right text-primary"></i> <?= esc($title) ?></h2>
    <p class="text-muted mb-0 small">Catatan keberangkatan armada.</p>
</div>
<div class="card shadow-sm border-0 fade-in">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Kode</th>
                    <th>Pelanggan</th>
                    <th>Mobil</th>
                    <th>Sopir</th>
                    <th>Berangkat</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($keberangkatan)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="empty-state"><i class="bi bi-signpost-2"></i>
                                <h5 class="mt-2">Belum ada keberangkatan</h5>
                            </div>
                        </td>
                    </tr>
                    <?php else: foreach ($keberangkatan as $k): ?>
                        <tr>
                            <td class="ps-3"><strong><?= esc($k['kode_pemesanan']) ?></strong></td>
                            <td><?= esc($k['nama_pelanggan']) ?></td>
                            <td><?= esc($k['nama_mobil']) ?></td>
                            <td><?= esc($k['nama_sopir'] ?? '-') ?></td>
                            <td><?= tgl_waktu_indo($k['tanggal_berangkat']) ?></td>
                        </tr>
                <?php endforeach;
                endif; ?>
            </tbody>
        </table>
    </div>
</div>