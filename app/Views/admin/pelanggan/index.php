<?php

/** @var string $title */
/** @var array<int, array<string, mixed>> $pelanggan */
/** @var \CodeIgniter\Pager\Pager|null $pager */
$isAdmin = (session()->get('role') === 'admin');
?>
<div class="page-head d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-people text-success"></i> <?= esc($title) ?></h2>
    <a href="<?= base_url('pelanggan/create') ?>" class="btn btn-primary lift"><i class="bi bi-plus-lg"></i> Tambah Pelanggan</a>
</div>
<div class="card shadow-sm border-0 fade-in">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Nama</th>
                    <th>Telepon</th>
                    <th>Email</th>
                    <th>KTP</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pelanggan)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="empty-state"><i class="bi bi-people"></i>
                                <h5 class="mt-2">Belum ada pelanggan</h5>
                            </div>
                        </td>
                    </tr>
                    <?php else: foreach ($pelanggan as $pl): ?>
                        <tr>
                            <td class="ps-3"><strong><?= esc($pl['nama_pelanggan']) ?></strong></td>
                            <td><?= esc($pl['no_telepon']) ?></td>
                            <td><?= esc($pl['email'] ?? '-') ?></td>
                            <td><?= esc($pl['no_ktp'] ?? '-') ?></td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= base_url("pelanggan/edit/{$pl['id_pelanggan']}") ?>" class="btn btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                    <?php if ($isAdmin): ?>
                                        <form action="<?= base_url("pelanggan/delete/{$pl['id_pelanggan']}") ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus pelanggan ini?')"><?= csrf_field() ?><button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                <?php endforeach;
                endif; ?>
            </tbody>
        </table>
    </div>
    <?php if (!empty($pelanggan) && isset($pager)): ?><div class="card-footer bg-white"><?= $pager->links() ?></div><?php endif; ?>
</div>