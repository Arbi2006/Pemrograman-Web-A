<?php

declare(strict_types=1);

require ROOT_PATH . '/app/views/layouts/header.php';
?>
<div class="card">
    <h2 style="margin-top:0;">Data Pengguna</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Username</th>
                <th>Nama Lengkap</th>
                <th>Role</th>
                <th>Dibuat</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($users)): ?>
            <tr><td colspan="5">Belum ada data pengguna.</td></tr>
        <?php else: ?>
            <?php foreach ($users as $i => $u): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($u['username']) ?></td>
                    <td><?= e($u['full_name'] ?? '-') ?></td>
                    <td><?= e($u['role'] ?? 'staff') ?></td>
                    <td><?= e($u['created_at'] ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php
require ROOT_PATH . '/app/views/layouts/footer.php';