<?php

/** @var string $title */
/** @var array<int, array<string, mixed>> $data */
/** @var array $summary */
/** @var array $filter */
?>
<div class="page-head d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h2 class="fw-bold mb-0"><i class="bi bi-journal-bookmark text-primary"></i> <?= esc($title) ?></h2>
    <a href="<?= current_url() . '?tanggal_mulai=' . $filter['tglMulai'] . '&tanggal_selesai=' . $filter['tglSelesai'] . '&status=' . ($filter['status'] ?? '') . '&export=csv' ?>" class="btn btn-success lift"><i class="bi bi-file-earmark-csv"></i> Export CSV</a>
</div>
<div class="card shadow-sm border-0 mb-4 fade-in">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3"><label class="form-label small text-muted">Tanggal Mulai</label><input type="date" name="tanggal_mulai" class="form-control" value="<?= esc($filter['tglMulai']) ?>"></div>
            <div class="col-md-3"><label class="form-label small text-muted">Tanggal Selesai</label><input type="date" name="tanggal_selesai" class="form-control" value="<?= esc($filter['tglSelesai']) ?>"></div>
            <div class="col-md-3"><label class="form-label small text-muted">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    <?php foreach (['menunggu_pembayaran', 'dibayar', 'berangkat', 'berlangsung', 'selesai', 'dibatalkan'] as $s): ?>
                        <option value="<?= $s ?>" <?= ($filter['status'] ?? '') === $s ? 'selected' : '' ?> class="text-capitalize"><?= ucfirst(str_replace('_', ' ', $s)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3"><button class="btn btn-primary w-100"><i class="bi bi-funnel"></i> Tampilkan</button></div>
        </form>
    </div>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 fade-in bg-primary text-white">
            <div class="card-body"><small>Total Transaksi</small>
                <h3 class="fw-bold mb-0"><?= $summary['total'] ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card shadow-sm border-0 fade-in bg-success text-white">
            <div class="card-body"><small>Total Nilai Pemesanan</small>
                <h3 class="fw-bold mb-0"><?= rupiah($summary['total_biaya']) ?></h3>
            </div>
        </div>
    </div>
</div>
<div class="card shadow-sm border-0 fade-in">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Kode</th>
                    <th>Pelanggan</th>
                    <th>Mobil</th>
                    <th>Periode</th>
                    <th class="text-end">Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data)): ?><tr>
                        <td colspan="6" class="text-center py-4 text-muted">Tidak ada data pada periode ini.</td>
                    </tr>
                    <?php else: foreach ($data as $d): ?>
                        <tr>
                            <td class="ps-3"><strong><?= esc($d['kode_pemesanan']) ?></strong></td>
                            <td><?= esc($d['nama_pelanggan']) ?></td>
                            <td><?= esc($d['nama_mobil']) ?></td>
                            <td><?= tgl_indo_short($d['tanggal_mulai']) ?> – <?= tgl_indo_short($d['tanggal_selesai']) ?></td>
                            <td class="text-end fw-semibold"><?= rupiah($d['total_biaya']) ?></td>
                            <td><?= status_badge($d['status_pemesanan']) ?></td>
                        </tr>
                <?php endforeach;
                endif; ?>
            </tbody>
        </table>
    </div>
</div>