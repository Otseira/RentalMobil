<?php

/** @var string $title */
/** @var array $mobil */
$m = $mobil;
?>
<div class="page-head d-flex justify-content-between align-items-center mb-4 fade-in">
    <h2 class="fw-bold mb-0"><i class="bi bi-cart-plus text-primary"></i> <?= esc($title) ?></h2>
    <a href="<?= base_url('pelanggan/katalog') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<form action="<?= base_url('pelanggan/pemesanan/store') ?>" method="POST" class="row g-4">
    <?= csrf_field() ?>
    <input type="hidden" name="id_mobil" value="<?= $m['id_mobil'] ?>">

    <div class="col-lg-5">
        <div class="card shadow-sm border-0 fade-in overflow-hidden">
            <?php if (!empty($m['foto'])): ?>
                <img src="<?= base_url('uploads/mobil/' . $m['foto']) ?>" class="card-img-top" style="height:230px;object-fit:cover;" alt="<?= esc($m['nama_mobil']) ?>">
            <?php else: ?>
                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height:230px;"><i class="bi bi-car-front-fill fs-1 text-muted"></i></div>
            <?php endif; ?>
            <div class="card-body">
                <span class="badge bg-light text-dark border mb-2"><?= esc($m['nama_jenis'] ?? 'Mobil') ?></span>
                <h4 class="fw-bold mb-1"><?= esc($m['nama_mobil']) ?></h4>
                <p class="text-muted small mb-3"><i class="bi bi-signpost-2"></i> <?= esc($m['plat_nomor']) ?> <?php if (!empty($m['warna'])): ?>· <?= esc($m['warna']) ?><?php endif; ?></p>
                <div class="p-3 rounded bg-primary-subtle">
                    <small class="text-muted d-block">Tarif per hari</small>
                    <h3 class="text-primary fw-bold mb-0"><?= rupiah($m['tarif_harian']) ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card shadow-sm border-0 fade-in">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-calendar-range"></i> Tentukan Jadwal Sewa</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_mulai" id="pm" class="form-control" min="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_selesai" id="ps" class="form-control" min="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Catatan <small class="text-muted">(opsional)</small></label>
                        <textarea name="catatan" class="form-control" rows="2" placeholder="Contoh: antar ke bandara, butuh child seat, dll."></textarea>
                    </div>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-2"><span class="text-muted">Lama Sewa</span><strong id="pl">- hari</strong></div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-semibold fs-5">Estimasi Total</span>
                    <span class="fs-3 fw-bold text-primary" id="pt">Rp 0</span>
                </div>
            </div>
            <div class="card-footer bg-white">
                <button type="submit" class="btn btn-primary w-100 btn-lg lift"><i class="bi bi-check2-circle"></i> Buat Pemesanan</button>
            </div>
        </div>
    </div>
</form>

<?php $this->section('scripts'); ?>
<script>
    const TARIF = <?= (int)$m['tarif_harian'] ?>;
    const fmt = n => 'Rp ' + Number(n).toLocaleString('id-ID');

    function upd() {
        const a = document.getElementById('pm').value,
            b = document.getElementById('ps').value;
        if (!a || !b) {
            document.getElementById('pl').textContent = '- hari';
            document.getElementById('pt').textContent = 'Rp 0';
            return;
        }
        if (b < a) {
            document.getElementById('pl').textContent = 'tanggal tidak valid';
            document.getElementById('pt').textContent = 'Rp 0';
            return;
        }
        const d = Math.max(1, (new Date(b) - new Date(a)) / 86400000 + 1);
        document.getElementById('pl').textContent = d + ' hari';
        document.getElementById('pt').textContent = fmt(d * TARIF);
    }
    document.getElementById('pm').addEventListener('change', upd);
    document.getElementById('ps').addEventListener('change', upd);
</script>
<?php $this->endSection(); ?>