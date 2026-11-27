<?php

declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? APP_NAME) ?></title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; color: #222; }
        .topbar { background: #1e293b; color: #fff; padding: 12px 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
        .topbar a { color: #e2e8f0; text-decoration: none; margin-right: 14px; font-size: 14px; }
        .topbar a.active { color: #38bdf8; font-weight: bold; }
        .brand { font-weight: bold; font-size: 16px; color: #fff; margin-right: 20px; }
        .container { max-width: 1100px; margin: 24px auto; padding: 0 16px; }
        .card { background: #fff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 18px; margin-bottom: 18px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 14px; margin-bottom: 18px; }
        .stat-box { background: #fff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 16px; }
        .stat-label { font-size: 13px; color: #64748b; margin-bottom: 6px; }
        .stat-value { font-size: 22px; font-weight: bold; color: #0f172a; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; background: #fff; }
        th, td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: left; font-size: 14px; }
        th { background: #f1f5f9; }
        .btn { display: inline-block; padding: 6px 12px; border: 1px solid #475569; border-radius: 4px; background: #f8fafc; color: #0f172a; text-decoration: none; font-size: 13px; cursor: pointer; }
        .btn-primary { background: #0284c7; border-color: #0284c7; color: #fff; }
        .btn-danger { background: #dc2626; border-color: #dc2626; color: #fff; }
        .btn-sm { padding: 4px 8px; font-size: 12px; }
        .form-group { margin-bottom: 12px; }
        label { display: block; margin-bottom: 4px; font-size: 14px; font-weight: bold; }
        input[type="text"], input[type="password"], input[type="number"], input[type="date"], select, textarea {
            width: 100%; max-width: 450px; padding: 7px 9px; border: 1px solid #94a3b8; border-radius: 4px; font-size: 14px;
        }
        textarea { min-height: 75px; }
        .alert { padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; font-size: 14px; }
        .alert-success { background: #dcfce7; border: 1px solid #16a34a; color: #166534; }
        .alert-danger { background: #fee2e2; border: 1px solid #dc2626; color: #991b1b; }
        .badge-in { background: #dcfce7; color: #166534; padding: 2px 7px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .badge-out { background: #fee2e2; color: #991b1b; padding: 2px 7px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .pagination { margin-top: 14px; display: flex; gap: 6px; flex-wrap: wrap; }
        .filter-row { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin-bottom: 12px; }
        .filter-row input, .filter-row select { max-width: 240px; }
    </style>
</head>
<body>
<?php if (!empty($loggedIn)): ?>
<div class="topbar">
    <div>
        <span class="brand"><?= e(APP_NAME) ?></span>
        <?php foreach (($navItems ?? []) as $key => $nav): ?>
            <a href="<?= e(base_url($nav['url'])) ?>" class="<?= ($current ?? '') === $key ? 'active' : '' ?>">
                <?= e($nav['label']) ?>
            </a>
        <?php endforeach; ?>
    </div>
    <div>
        <span style="font-size:13px; margin-right:10px;">
            <?= e($user['full_name'] ?? $user['username'] ?? 'User') ?> (<?= e($user['role'] ?? 'staff') ?>)
        </span>
        <a href="<?= e(base_url('auth/logout')) ?>" class="btn btn-sm btn-danger" style="margin-right:0;">Logout</a>
    </div>
</div>
<?php endif; ?>

<div class="container">
<?php if (!empty($flash) && is_array($flash)): ?>
    <?php $alertClass = ($flash['type'] ?? 'success') === 'danger' ? 'alert-danger' : 'alert-success'; ?>
    <div class="alert <?= e($alertClass) ?>">
        <?= e($flash['message'] ?? '') ?>
    </div>
<?php endif; ?>