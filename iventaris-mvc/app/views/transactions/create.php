<?php

declare(strict_types=1);

require ROOT_PATH . '/app/views/layouts/header.php';
?>
<div class="card">
    <h2 style="margin-top:0;">Catat Transaksi Stok</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul style="margin:0; padding-left:18px;">
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= e(base_url('transactions/store')) ?>" method="POST">
        <div class="form-group">
            <label for="item_id">Barang</label>
            <select id="item_id" name="item_id" required>
                <option value="">-- Pilih Barang --</option>
                <?php foreach (($items ?? []) as $item): ?>
                    <option value="<?= e($item['id']) ?>" <?= (string) ($old['item_id'] ?? '') === (string) $item['id'] ? 'selected' : '' ?>>
                        <?= e($item['code'] . ' - ' . $item['name'] . ' (Stok: ' . $item['quantity'] . ' ' . $item['unit'] . ')') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="type">Jenis Transaksi</label>
            <select id="type" name="type" required>
                <option value="IN" <?= ($old['type'] ?? 'IN') === 'IN' ? 'selected' : '' ?>>IN (Stok Masuk)</option>
                <option value="OUT" <?= ($old['type'] ?? '') === 'OUT' ? 'selected' : '' ?>>OUT (Stok Keluar)</option>
            </select>
        </div>
        <div class="form-group">
            <label for="quantity">Jumlah</label>
            <input type="number" id="quantity" name="quantity" min="1" value="<?= e($old['quantity'] ?? '1') ?>" required>
        </div>
        <div class="form-group">
            <label for="notes">Catatan</label>
            <textarea id="notes" name="notes"><?= e($old['notes'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
        <a href="<?= e(base_url('transactions')) ?>" class="btn">Batal</a>
    </form>
</div>
<?php
require ROOT_PATH . '/app/views/layouts/footer.php';