<?php
require __DIR__ . '/app/config/config.php';
require __DIR__ . '/app/core/Database.php';

try {
    echo "Mulai koneksi database...\n";
    Database::connect();
    echo "Koneksi database berhasil!\n";
} catch (Throwable $error) {
    echo "Koneksi gagal: " . $error->getMessage() . "\n";
}
