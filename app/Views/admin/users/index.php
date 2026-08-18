<?php

/** @var string $title */
/** @var array<int, array<string, mixed>> $users */
/** @var \CodeIgniter\Pager\Pager|null $pager */
?>
<div class="page-head d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-person-gear text-primary"></i> <?= esc($title) ?></h2>
    <a href="<?= base_url('users/create') ?>" class="btn btn-primary lift"><i class="bi bi-plus-lg"></i> Tambah User</a>
</div>
<div class="card shadow-sm border-0 fade-in">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Nama</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="ps-3"><strong><?= esc($u['nama_lengkap']) ?></strong></td>
                        <td><?= esc($u['username']) ?></td>
                        <td><?= esc($u['email']) ?></td>
                        <td><span class="badge bg-<?= ['admin' => 'danger', 'operator' => 'primary', 'pelanggan' => 'success', 'sopir' => 'warning'][$u['role']] ?? 'secondary' ?> text-capitalize"><?= esc($u['role']) ?></span></td>
                        <td><?= $u['is_active'] ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' ?></td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="<?= base_url("users/edit/{$u['id_user']}") ?>" class="btn btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                <form action="<?= base_url("users/delete/{$u['id_user']}") ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
                                    <?= csrf_field() ?><button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if (isset($pager)): ?><div class="card-footer bg-white"><?= $pager->links() ?></div><?php endif; ?>
</div>