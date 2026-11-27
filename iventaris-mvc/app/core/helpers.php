<?php

declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function rupiah(float|int|string $value): string
{
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
}

function base_url(string $path = ''): string
{
    $clean = ltrim($path, '/');
    return $clean === '' ? BASEURL : BASEURL . '/' . $clean;
}

function take_flash(): ?array
{
    if (empty($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function view_shared_data(): array
{
    $url = trim((string) ($_GET['url'] ?? 'home'), '/');
    $segments = $url === '' ? [] : explode('/', strtolower($url));
    $current = $segments[0] ?? 'home';

    return [
        'flash' => take_flash(),
        'loggedIn' => Middleware::isLoggedIn(),
        'user' => Middleware::user(),
        'current' => $current,
        'navItems' => [
            'home' => ['label' => 'Dashboard', 'icon' => 'speedometer2', 'url' => ''],
            'items' => ['label' => 'Barang', 'icon' => 'box', 'url' => 'items'],
            'categories' => ['label' => 'Kategori', 'icon' => 'tags', 'url' => 'categories'],
            'transactions' => ['label' => 'Transaksi', 'icon' => 'arrow-left-right', 'url' => 'transactions'],
            'users' => ['label' => 'Pengguna', 'icon' => 'people', 'url' => 'users'],
        ],
    ];
}