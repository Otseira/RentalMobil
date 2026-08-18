<?php

/** @var string $title */
/** @var array<int, array<string, mixed>> $mobil */
/** @var \CodeIgniter\Pager\Pager|null $pager */
$isAdmin = (session()->get('role') === 'admin');
?>
<div class="page-head d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-car-front text-primary"></i> <?= esc($title) ?></h2>
    <a href="<?= base_url('mobil/create') ?>" class="btn btn-primary lift"><i class="bi bi-plus-lg"></i> Tambah Mobil</a>
</div>
<div class="card shadow-sm border-0 fade-in">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Mobil</th>
                    <th>Plat</th>
                    <th>Jenis</th>
                    <th class="text-end">Tarif/Hari</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($mobil)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="empty-state"><i class="bi bi-car-front"></i>
                                <h5 class="mt-2">Belum ada mobil</h5>
                            </div>
                        </td>
                    </tr>
                    <?php else: foreach ($mobil as $m): ?>
                        <tr>
                            <td class="ps-3"><strong><?= esc($m['nama_mobil']) ?></strong></td>
                            <td><?= esc($m['plat_nomor']) ?></td>
                            <td><?= esc($m['nama_jenis']) ?></td>
                            <td class="text-end fw-semibold"><?= rupiah($m['tarif_harian']) ?></td>
                            <td><span class="badge bg-<?= ['tersedia' => 'success', 'disewa' => 'warning', 'maintenance' => 'danger'][$m['status']] ?> text-capitalize"><?= esc($m['status']) ?></span></td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= base_url("mobil/edit/{$m['id_mobil']}") ?>" class="btn btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                    <?php if ($isAdmin): ?>
                                        <form action="<?= base_url("mobil/delete/{$m['id_mobil']}") ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus mobil ini?')"><?= csrf_field() ?><button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                <?php endforeach;
                endif; ?>
            </tbody>
        </table>
    </div>
    <?php if (!empty($mobil) && isset($pager)): ?><div class="card-footer bg-white"><?= $pager->links() ?></div><?php endif; ?>
</div>