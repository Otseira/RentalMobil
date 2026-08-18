<?php

/** @var string $title */
/** @var array<int, array<string, mixed>> $data */
/** @var float $totalPendapatan */
/** @var string $bulan */
?>
<div class="page-head mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-cash-stack text-success"></i> <?= esc($title) ?></h2>
</div>
<div class="card shadow-sm border-0 mb-4 fade-in">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4"><label class="form-label small text-muted">Bulan (YYYY-MM)</label><input type="month" name="bulan" class="form-control" value="<?= esc($bulan) ?>"></div>
            <div class="col-md-3"><button class="btn btn-primary w-100"><i class="bi bi-funnel"></i> Tampilkan</button></div>
        </form>
    </div>
</div>
<div class="card shadow-sm border-0 mb-4 fade-in bg-success text-white">
    <div class="card-body"><small>Total Pendapatan Bulan Ini</small>
        <h2 class="fw-bold mb-0"><?= rupiah($totalPendapatan) ?></h2>
    </div>
</div>
<div class="card shadow-sm border-0 fade-in">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Kode</th>
                    <th>Pelanggan</th>
                    <th>Metode</th>
                    <th>Tanggal</th>
                    <th class="text-end">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data)): ?><tr>
                        <td colspan="5" class="text-center py-4 text-muted">Tidak ada pendapatan pada bulan ini.</td>
                    </tr>
                    <?php else: foreach ($data as $d): ?>
                        <tr>
                            <td class="ps-3"><strong><?= esc($d['kode_pemesanan']) ?></strong></td>
                            <td><?= esc($d['nama_pelanggan']) ?></td>
                            <td class="text-capitalize"><?= esc($d['metode_pembayaran']) ?></td>
                            <td><?= tgl_indo_short($d['created_at']) ?></td>
                            <td class="text-end fw-semibold text-success"><?= rupiah($d['jumlah_bayar']) ?></td>
                        </tr>
                <?php endforeach;
                endif; ?>
            </tbody>
        </table>
    </div>
</div>