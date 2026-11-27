<?php

declare(strict_types=1);

require ROOT_PATH . '/app/views/layouts/header.php';
?>
<div class="card">
    <h2 style="margin-top:0;">Edit Barang</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul style="margin:0; padding-left:18px;">
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= e(base_url('items/update/' . $item['id'])) ?>" method="POST">
        <div class="form-group">
            <label for="code">Kode Barang</label>
            <input type="text" id="code" name="code" value="<?= e($item['code'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="name">Nama Barang</label>
            <input type="text" id="name" name="name" value="<?= e($item['name'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id" required>
                <option value="">-- Pilih Kategori --</option>
                <?php foreach (($categories ?? []) as $cat): ?>
                    <option value="<?= e($cat['id']) ?>" <?= (string) ($item['category_id'] ?? '') === (string) $cat['id'] ? 'selected' : '' ?>>
                        <?= e($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="quantity">Jumlah Stok</label>
            <input type="number" id="quantity" name="quantity" min="0" value="<?= e($item['quantity'] ?? '0') ?>" required>
        </div>
        <div class="form-group">
            <label for="unit">Satuan</label>
            <input type="text" id="unit" name="unit" value="<?= e($item['unit'] ?? 'pcs') ?>" required>
        </div>
        <div class="form-group">
            <label for="price">Harga Satuan</label>
            <input type="number" id="price" name="price" min="0" step="0.01" value="<?= e($item['price'] ?? '0') ?>" required>
        </div>
        <div class="form-group">
            <label for="entry_date">Tanggal Masuk</label>
            <input type="date" id="entry_date" name="entry_date" value="<?= e($item['entry_date'] ?? date('Y-m-d')) ?>" required>
        </div>
        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description"><?= e($item['description'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?= e(base_url('items')) ?>" class="btn">Batal</a>
    </form>
</div>
<?php
require ROOT_PATH . '/app/views/layouts/footer.php';