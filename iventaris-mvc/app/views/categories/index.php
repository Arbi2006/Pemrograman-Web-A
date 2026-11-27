<?php

declare(strict_types=1);

require ROOT_PATH . '/app/views/layouts/header.php';
?>
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2 style="margin:0;">Kategori Barang</h2>
        <a href="<?= e(base_url('categories/create')) ?>" class="btn btn-primary">+ Tambah Kategori</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th>Jumlah Barang</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($categories)): ?>
            <tr><td colspan="5">Belum ada kategori.</td></tr>
        <?php else: ?>
            <?php foreach ($categories as $i => $cat): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($cat['name']) ?></td>
                    <td><?= e($cat['description'] ?? '-') ?></td>
                    <td><?= e($cat['item_count'] ?? 0) ?></td>
                    <td>
                        <a href="<?= e(base_url('categories/edit/' . $cat['id'])) ?>" class="btn btn-sm">Edit</a>
                        <form action="<?= e(base_url('categories/delete/' . $cat['id'])) ?>" method="POST" style="display:inline;" onsubmit="return confirm('Hapus kategori ini?');">
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php
require ROOT_PATH . '/app/views/layouts/footer.php';