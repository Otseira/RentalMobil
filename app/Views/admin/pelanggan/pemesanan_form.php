<?php

/** @var string $title */
/** @var array $mobil */
$m = $mobil;
?>
<div class="page-head d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-cart-plus text-primary"></i> <?= esc($title) ?></h2>
    <a href="<?= base_url('pelanggan/katalog') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>
<form action="<?= base_url('pelanggan/pemesanan/store') ?>" method="POST" class="row g-4">
    <?= csrf_field() ?>
    <input type="hidden" name="id_mobil" value="<?= $m['id_mobil'] ?>">
    <div class="col-lg-5">
        <div class="card shadow-sm border-0 fade-in">
            <?php if (!empty($m['foto'])): ?><img src="<?= base_url('uploads/mobil/' . $m['foto']) ?>" class="card-img-top" style="height:220px;object-fit:cover;"><?php endif; ?>
            <div class="card-body">
                <h4 class="fw-bold mb-1"><?= esc($m['nama_mobil']) ?></h4>
                <p class="text-muted mb-2"><?= esc($m['plat_nomor']) ?> · <?= esc($m['warna'] ?? '-') ?></p>
                <h3 class="text-primary fw-bold"><?= rupiah($m['tarif_harian']) ?> <small class="fs-6 text-muted">/ hari</small></h3>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card shadow-sm border-0 fade-in">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Tanggal Mulai *</label><input type="date" name="tanggal_mulai" id="pm" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">Tanggal Selesai *</label><input type="date" name="tanggal_selesai" id="ps" class="form-control" required></div>
                    <div class="col-12"><label class="form-label">Catatan</label><textarea name="catatan" class="form-control" rows="2"></textarea></div>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-1"><span class="text-muted">Lama Sewa</span><strong id="pl">- hari</strong></div>
                <div class="d-flex justify-content-between align-items-center"><span class="fw-semibold">Estimasi Total</span><span class="fs-3 fw-bold text-primary" id="pt">Rp 0</span></div>
            </div>
            <div class="card-footer bg-white"><button class="btn btn-primary w-100 btn-lg lift"><i class="bi bi-check2-circle"></i> Buat Pemesanan</button></div>
        </div>
    </div>
</form>
<?php $this->section('scripts'); ?>
<script>
    const T = <?= (int)$m['tarif_harian'] ?>;
    const fmt = n => 'Rp ' + Number(n).toLocaleString('id-ID');

    function upd() {
        const a = document.getElementById('pm').value,
            b = document.getElementById('ps').value;
        if (!a || !b) {
            document.getElementById('pl').textContent = '- hari';
            document.getElementById('pt').textContent = 'Rp 0';
            return;
        }
        const d = Math.max(1, (new Date(b) - new Date(a)) / 86400000 + 1);
        document.getElementById('pl').textContent = d + ' hari';
        document.getElementById('pt').textContent = fmt(d * T);
    }
    document.getElementById('pm').addEventListener('change', upd);
    document.getElementById('ps').addEventListener('change', upd);
</script>
<?php $this->endSection(); ?>