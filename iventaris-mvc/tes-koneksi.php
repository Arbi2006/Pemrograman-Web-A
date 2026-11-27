<?php

require_once __DIR__ . '/app/config/config.php';

echo "DB_HOST: " . DB_HOST . PHP_EOL;
echo "DB_PORT: " . DB_PORT . PHP_EOL;
echo "DB_NAME: " . DB_NAME . PHP_EOL;
echo "DB_USER: " . DB_USER . PHP_EOL;

try {
    Database::connect();
    echo "Koneksi aplikasi berhasil!";
} catch (PDOException $e) {
    echo "Koneksi gagal: " . $e->getMessage();
}