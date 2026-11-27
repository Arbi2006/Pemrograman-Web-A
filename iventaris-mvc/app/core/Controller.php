<?php

declare(strict_types=1);

class Controller
{
    public function view(string $view, array $data = []): void
    {
        $merged = array_merge(view_shared_data(), $data);
        extract($merged);
        require ROOT_PATH . '/app/views/' . $view . '.php';
    }

    public function model(string $model): object
    {
        return new $model();
    }

    public function redirect(string $path): void
    {
        header('Location: ' . BASEURL . '/' . ltrim($path, '/'));
        exit;
    }

    public function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    protected function requireLogin(): void
    {
        Middleware::requireLogin();
    }
}