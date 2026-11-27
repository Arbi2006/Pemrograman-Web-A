<?php

declare(strict_types=1);

require ROOT_PATH . '/app/views/layouts/header.php';
?>
<h2>Dashboard</h2>

<div class="grid">
    <div class="stat-box">
        <div class="stat-label">Total Jenis Barang</div>
        <div class="stat-value"><?= e($totalItems ?? 0) ?></div>
    </div>
    <div class="stat-box">
        <div class="stat-label">Total Kategori</div>
        <div class="stat-value"><?= e($totalCategories ?? 0) ?></div>
    </div>
    <div class="stat-box">
        <div class="stat-label">Total Stok Fisik</div>
        <div class="stat-value"><?= e($totalStock ?? 0) ?></div>
    </div>
    <div class="stat-box">
        <div class="stat-label">Estimasi Nilai Aset</div>
        <div class="stat-value"><?= e(rupiah($totalAssetValue ?? 0)) ?></div>
    </div>
    <div class="stat-box">
        <div class="stat-label">Stok Menipis (&le; 5)</div>
        <div class="stat-value"><?= e($lowStockCount ?? 0) ?></div>
    </div>
    <div class="stat-box">
        <div class="stat-label">Transaksi Hari Ini</div>
        <div class="stat-value"><?= e($todayTransactions ?? 0) ?></div>
    </div>
</div>

<div class="card">
    <h3 style="margin-top:0;">Barang Stok Menipis</h3>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Satuan</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($lowStockItems)): ?>
            <tr><td colspan="5">Tidak ada barang dengan stok menipis.</td></tr>
        <?php else: ?>
            <?php foreach ($lowStockItems as $item): ?>
                <tr>
                    <td><?= e($item['code']) ?></td>
                    <td><?= e($item['name']) ?></td>
                    <td><?= e($item['category_name'] ?? '-') ?></td>
                    <td><?= e($item['quantity']) ?></td>
                    <td><?= e($item['unit']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="card">
    <h3 style="margin-top:0;">Transaksi Terakhir</h3>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Petugas</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($recentTransactions)): ?>
            <tr><td colspan="6">Belum ada transaksi.</td></tr>
        <?php else: ?>
            <?php foreach ($recentTransactions as $trx): ?>
                <tr>
                    <td><?= e($trx['created_at']) ?></td>
                    <td><?= e(($trx['item_code'] ?? '') . ' - ' . ($trx['item_name'] ?? '')) ?></td>
                    <td>
                        <?php if (($trx['type'] ?? '') === 'IN'): ?>
                            <span class="badge-in">IN</span>
                        <?php else: ?>
                            <span class="badge-out">OUT</span>
                        <?php endif; ?>
                    </td>
                    <td><?= e($trx['quantity']) ?></td>
                    <td><?= e($trx['user_name'] ?? '-') ?></td>
                    <td><?= e($trx['notes'] ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php
require ROOT_PATH . '/app/views/layouts/footer.php';