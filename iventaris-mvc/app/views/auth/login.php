<?php

declare(strict_types=1);

require ROOT_PATH . '/app/views/layouts/header.php';
?>
<div class="card" style="max-width:420px; margin:40px auto;">
    <h2 style="margin-top:0;">Login - <?= e(APP_NAME) ?></h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <form action="<?= e(base_url('auth/authenticate')) ?>" method="POST">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= e($old['username'] ?? '') ?>" required autofocus>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Masuk</button>
    </form>
</div>
<?php
require ROOT_PATH . '/app/views/layouts/footer.php';