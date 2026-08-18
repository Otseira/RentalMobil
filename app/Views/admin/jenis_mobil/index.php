<?php

/** @var string $title */
/** @var array<int, array<string, mixed>> $jenis */
$isAdmin = (session()->get('role') === 'admin');
?>
<div class="page-head d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-tags text-primary"></i> <?= esc($title) ?></h2>
    <a href="<?= base_url('jenis-mobil/create') ?>" class="btn btn-primary lift"><i class="bi bi-plus-lg"></i> Tambah Jenis</a>
</div>
<div class="card shadow-sm border-0 fade-in">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Nama Jenis</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jenis as $j): ?>
                    <tr>
                        <td class="ps-3"><strong><?= esc($j['nama_jenis']) ?></strong></td>
                        <td class="text-muted"><?= esc($j['deskripsi'] ?? '-') ?></td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="<?= base_url("jenis-mobil/edit/{$j['id_jenis']}") ?>" class="btn btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                <?php if ($isAdmin): ?>
                                    <form action="<?= base_url("jenis-mobil/delete/{$j['id_jenis']}") ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus jenis ini?')"><?= csrf_field() ?><button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>