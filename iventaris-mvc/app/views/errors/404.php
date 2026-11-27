<?php

declare(strict_types=1);

require ROOT_PATH . '/app/views/layouts/header.php';
?>
<div class="card">
    <h2>404 - Halaman Tidak Ditemukan</h2>
    <p>Alamat <code><?= e($path ?? '') ?></code> tidak tersedia.</p>
    <a href="<?= e(base_url()) ?>" class="btn btn-primary">Kembali ke Beranda</a>
</div>
<?php
require ROOT_PATH . '/app/views/layouts/footer.php';