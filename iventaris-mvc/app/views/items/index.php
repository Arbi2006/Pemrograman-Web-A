<?php

declare(strict_types=1);

require ROOT_PATH . '/app/views/layouts/header.php';
?>
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2 style="margin:0;">Data Barang</h2>
        <a href="<?= e(base_url('items/create')) ?>" class="btn btn-primary">+ Tambah Barang</a>
    </div>

    <form action="<?= e(base_url('items')) ?>" method="GET" class="filter-row" style="margin-top:14px;">
        <input type="text" name="q" placeholder="Cari kode / nama / kategori..." value="<?= e($search ?? '') ?>">
        <select name="category_id">
            <option value="">Semua Kategori</option>
            <?php foreach (($categories ?? []) as $cat): ?>
                <option value="<?= e($cat['id']) ?>" <?= (string) ($categoryId ?? '') === (string) $cat['id'] ? 'selected' : '' ?>>
                    <?= e($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Filter</button>
        <a href="<?= e(base_url('items')) ?>" class="btn">Reset</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Satuan</th>
                <th>Harga</th>
                <th>Tgl Masuk</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($items)): ?>
            <tr><td colspan="8">Data barang tidak ditemukan.</td></tr>
        <?php else: ?>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= e($item['code']) ?></td>
                    <td><?= e($item['name']) ?></td>
                    <td><?= e($item['category_name'] ?? '-') ?></td>
                    <td><?= e($item['quantity']) ?></td>
                    <td><?= e($item['unit']) ?></td>
                    <td><?= e(rupiah($item['price'])) ?></td>
                    <td><?= e($item['entry_date']) ?></td>
                    <td>
                        <a href="<?= e(base_url('items/edit/' . $item['id'])) ?>" class="btn btn-sm">Edit</a>
                        <form action="<?= e(base_url('items/delete/' . $item['id'])) ?>" method="POST" style="display:inline;" onsubmit="return confirm('Hapus barang ini?');">
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>

    <?php if (($totalPages ?? 1) > 1): ?>
        <div class="pagination">
            <?php for ($p = 1; $p <= (int) $totalPages; $p++): ?>
                <?php
                $query = http_build_query([
                    'page' => $p,
                    'q' => $search ?? '',
                    'category_id' => $categoryId ?? '',
                ]);
                ?>
                <a href="<?= e(base_url('items?' . $query)) ?>" class="btn btn-sm <?= ($currentPage ?? 1) === $p ? 'btn-primary' : '' ?>">
                    <?= $p ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</div>
<?php
require ROOT_PATH . '/app/views/layouts/footer.php';