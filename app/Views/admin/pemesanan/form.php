<?php

/** @var string $title */
/** @var string $action */
/** @var array $pelanggan */
/** @var array $mobil */
/** @var array $sopir */
/** @var array|null $pemesanan */
$p = $pemesanan ?? [];
$isEdit = ($action === 'edit');
?>
<div class="page-head d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-<?= $isEdit ? 'pencil-square text-warning' : 'plus-circle text-primary' ?>"></i> <?= esc($title) ?></h2>
    <a href="<?= base_url('pemesanan') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<form action="<?= base_url($isEdit ? "pemesanan/update/" . ($p['id_pemesanan'] ?? 0) : 'pemesanan/store') ?>" method="POST" class="row g-4">
    <?= csrf_field() ?>

    <div class="col-lg-8">
        <div class="card shadow-sm border-0 fade-in">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-person-vcard"></i> Data Pemesanan</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Pelanggan <span class="text-danger">*</span></label>
                        <select name="id_pelanggan" class="form-select" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            <?php foreach ($pelanggan as $pl): ?>
                                <option value="<?= $pl['id_pelanggan'] ?>" <?= old('id_pelanggan', $p['id_pelanggan'] ?? '') == $pl['id_pelanggan'] ? 'selected' : '' ?>>
                                    <?= esc($pl['nama_pelanggan']) ?> — <?= esc($pl['no_telepon']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Sopir (opsional)</label>
                        <select name="id_sopir" id="sopirSelect" class="form-select">
                            <option value="">-- Lepas Kunci (tanpa sopir) --</option>
                            <?php foreach ($sopir as $s): ?>
                                <option value="<?= $s['id_user'] ?>" <?= old('id_sopir', $p['id_sopir'] ?? '') == $s['id_user'] ? 'selected' : '' ?>>
                                    <?= esc($s['nama_lengkap']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Mobil <span class="text-danger">*</span></label>
                        <select name="id_mobil" id="mobilSelect" class="form-select" required>
                            <option value="">-- Pilih Mobil --</option>
                            <?php foreach ($mobil as $m): ?>
                                <option value="<?= $m['id_mobil'] ?>" data-tarif="<?= $m['tarif_harian'] ?>" <?= old('id_mobil', $p['id_mobil'] ?? '') == $m['id_mobil'] ? 'selected' : '' ?>>
                                    <?= esc($m['nama_mobil']) ?> (<?= esc($m['plat_nomor']) ?>) — <?= rupiah($m['tarif_harian']) ?>/hari
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Daftar otomatis difilter sesuai ketersediaan tanggal.</small>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_mulai" id="tglMulai" class="form-control" value="<?= old('tanggal_mulai', $p['tanggal_mulai'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_selesai" id="tglSelesai" class="form-control" value="<?= old('tanggal_selesai', $p['tanggal_selesai'] ?? '') ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Catatan</label>
                        <textarea name="catatan" class="form-control" rows="2"><?= old('catatan', $p['catatan'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm border-0 fade-in sticky-top" style="top:1rem;">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-calculator"></i> Ringkasan Biaya</div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2"><span class="text-muted">Lama Sewa</span><strong id="rLama">- hari</strong></div>
                <div class="d-flex justify-content-between mb-2"><span class="text-muted">Biaya Mobil</span><strong id="rMobil">Rp 0</strong></div>
                <div class="d-flex justify-content-between mb-2"><span class="text-muted">Biaya Sopir</span><strong id="rSopir">Rp 0</strong></div>
                <hr>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">Total</span>
                    <span class="fs-4 fw-bold text-primary" id="rTotal">Rp 0</span>
                </div>
            </div>
            <div class="card-footer bg-white border-0">
                <button type="submit" class="btn btn-primary w-100 btn-lg lift"><i class="bi bi-save"></i> Simpan Pemesanan</button>
            </div>
        </div>
    </div>
</form>

<?php $this->section('scripts'); ?>
<script>
    const SOPIR_HARIAN = 150000;
    const fmt = n => 'Rp ' + Number(n).toLocaleString('id-ID');

    function diffDays(a, b) {
        if (!a || !b) return 0;
        const d = (new Date(b) - new Date(a)) / 86400000;
        return d >= 0 ? d + 1 : 0;
    }

    function recalc() {
        const m = document.getElementById('tglMulai').value,
            s = document.getElementById('tglSelesai').value;
        const lama = diffDays(m, s);
        const tarif = parseFloat(document.getElementById('mobilSelect').selectedOptions[0]?.dataset.tarif || 0);
        const pakaiSopir = !!document.getElementById('sopirSelect').value;
        const bm = lama * tarif,
            bs = pakaiSopir ? lama * SOPIR_HARIAN : 0;
        document.getElementById('rLama').textContent = lama ? lama + ' hari' : '- hari';
        document.getElementById('rMobil').textContent = fmt(bm);
        document.getElementById('rSopir').textContent = fmt(bs);
        document.getElementById('rTotal').textContent = fmt(bm + bs);
    }
    async function refreshAvailability() {
            const m = document.getElementById('tglMulai').value,
                s = document.getElementById('tglSelesai').value;
            if (!m || !s) return;
            const curMobil = document.getElementById('mobilSelect').value;
            const curSopir = document.getElementById('sopirSelect').value;
            try {
                const rm = await fetch(`<?= base_url('pemesanan/ajax/mobil-tersedia') ?>?tanggal_mulai=${m}&tanggal_selesai=${s}`).then(r => r.json());
                if (rm.success) {
                    const sel = document.getElementById('mobilSelect');
                    sel.innerHTML = '<option value="">-- Pilih Mobil --</option>' +
                        rm.data.map(x => `<option value="${x.id_mobil}" data-tarif="${x.tarif_harian}">${x.nama_mobil} (${x.plat_nomor}) — ${fmt(x.tarif_harian)}/hari</option>`).join('');
                    if (curMobil) sel.value = curMobil;
                }
                const rs = await fetch(`<?= base_url('pemesanan/ajax/sopir-tersedia') ?>?tanggal_mulai=${m}&tanggal_selesai=${s}`).then(r => r.json());
                if (rs.success) {
                    const sel = document.getElementById('sopirSelect');
                    sel.innerHTML = '<option value="">-- Lepas Kunci (tanpa sopir) --</option>' +
                        rs.data.map(x => `<option value="${x.id_user}">${x.nama_lengkap}</option>`).join('');
                    if (curSopir) sel.value = curSopir;
                }
            } catch (e) {
                console.error(e);
            }
            recalc();
        }
        ['tglMulai', 'tglSelesai'].forEach(id => document.getElementById(id).addEventListener('change', refreshAvailability));
    ['mobilSelect', 'sopirSelect'].forEach(id => document.getElementById(id).addEventListener('change', recalc));
    recalc();
</script>
<?php $this->endSection(); ?>