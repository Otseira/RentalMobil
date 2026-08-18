<?php
/** @var string $title */
/** @var array $pemesanan */
$p = $pemesanan; $sisa = $p['sisa_bayar'] ?? $p['total_biaya'];
?>
<div class="page-head d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-credit-card text-success"></i> <?= esc($title) ?></h2>
    <a href="<?= base_url('pelanggan/pemesanan') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>
<div class="row g-4">
    <div class="col-lg-7">
        <form action="<?= base_url("pelanggan/pembayaran/store/{$p['id_pemesanan']}") ?>" method="POST" enctype="multipart/form-data" class="card shadow-sm border-0 fade-in">
            <?= csrf_field() ?>
            <div class="card-header bg-white fw-semibold">Upload Bukti Pembayaran</div>
            <div class="card-body">
                <div class="alert alert-info small mb-3"><i class="bi bi-info-circle"></i> Pembayaran Anda akan <strong>diverifikasi admin</strong> sebelum pemesanan diproses. Pastikan nominal sesuai & bukti terbaca jelas.</div>
                <div class="mb-3"><label class="form-label">Jumlah Bayar <span class="text-danger">*</span></label>
                    <div class="input-group"><span class="input-group-text">Rp</span><input type="number" name="jumlah_bayar" class="form-control" value="<?= old('jumlah_bayar', $sisa) ?>" min="1" required></div></div>
                <div class="mb-3"><label class="form-label">Metode <span class="text-danger">*</span></label>
                    <select name="metode_pembayaran" class="form-select" required>
                        <option value="transfer" <?= old('metode_pembayaran')==='transfer'?'selected':'' ?>>Transfer Bank</option>
                        <option value="qris" <?= old('metode_pembayaran')==='qris'?'selected':'' ?>>QRIS</option>
                    </select></div>
                <div class="mb-3"><label class="form-label">Bukti Bayar <span class="text-danger">*</span> <small class="text-muted">(gambar, maks 2MB)</small></label>
                    <input type="file" name="bukti_bayar" class="form-control" accept="image/*" required></div>
                <div class="mb-3"><label class="form-label">Keterangan</label><textarea name="keterangan" class="form-control" rows="2"><?= old('keterangan') ?></textarea></div>
            </div>
            <div class="card-footer bg-white"><button class="btn btn-success w-100 btn-lg lift"><i class="bi bi-upload"></i> Kirim Pembayaran</button></div>
        </form>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm border-0 fade-in"><div class="card-header bg-white fw-semibold">Ringkasan</div><div class="card-body">
            <p class="mb-1"><strong><?= esc($p['kode_pemesanan']) ?></strong></p>
            <p class="mb-1 text-muted"><?= esc($p['nama_mobil']) ?></p>
            <hr>
            <div class="d-flex justify-content-between mb-1"><span class="text-muted">Total</span><strong><?= rupiah($p['total_biaya']) ?></strong></div>
            <div class="d-flex justify-content-between"><span class="text-muted">Sisa</span><strong class="text-danger fs-5"><?= rupiah($sisa) ?></strong></div>
        </div></div>
    </div>
</div>