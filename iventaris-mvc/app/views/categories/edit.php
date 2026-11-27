<?php

declare(strict_types=1);

require ROOT_PATH . '/app/views/layouts/header.php';
?>
<div class="card">
    <h2 style="margin-top:0;">Edit Kategori</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul style="margin:0; padding-left:18px;">
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= e(base_url('categories/update/' . $category['id'])) ?>" method="POST">
        <div class="form-group">
            <label for="name">Nama Kategori</label>
            <input type="text" id="name" name="name" value="<?= e($category['name'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description"><?= e($category['description'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?= e(base_url('categories')) ?>" class="btn">Batal</a>
    </form>
</div>
<?php
require ROOT_PATH . '/app/views/layouts/footer.php';