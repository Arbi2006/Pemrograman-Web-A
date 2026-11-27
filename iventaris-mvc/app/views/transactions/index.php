<?php

declare(strict_types=1);

require ROOT_PATH . '/app/views/layouts/header.php';
?>
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2 style="margin:0;">Riwayat Transaksi Stok</h2>
        <a href="<?= e(base_url('transactions/create')) ?>" class="btn btn-primary">+ Catat Transaksi</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Petugas</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($transactions)): ?>
            <tr><td colspan="7">Belum ada transaksi stok.</td></tr>
        <?php else: ?>
            <?php foreach ($transactions as $i => $trx): ?>
                <tr>
                    <td><?= ((($currentPage ?? 1) - 1) * 10) + $i + 1 ?></td>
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

    <?php if (($totalPages ?? 1) > 1): ?>
        <div class="pagination">
            <?php for ($p = 1; $p <= (int) $totalPages; $p++): ?>
                <a href="<?= e(base_url('transactions?page=' . $p)) ?>" class="btn btn-sm <?= ($currentPage ?? 1) === $p ? 'btn-primary' : '' ?>">
                    <?= $p ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</div>
<?php
require ROOT_PATH . '/app/views/layouts/footer.php';