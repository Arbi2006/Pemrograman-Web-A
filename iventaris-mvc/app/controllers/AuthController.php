<?php

declare(strict_types=1);

class AuthController extends Controller
{
    public function index(): void
    {
        $this->login();
    }

    public function login(): void
    {
        if (Middleware::isLoggedIn()) {
            $this->redirect('');
        }

        $this->view('auth/login', [
            'title' => 'Login - ' . APP_NAME,
            'error' => null,
            'old' => ['username' => ''],
        ]);
    }

    public function authenticate(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('auth/login');
        }

        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $this->view('auth/login', [
                'title' => 'Login - ' . APP_NAME,
                'error' => 'Username dan password wajib diisi.',
                'old' => ['username' => $username],
            ]);
            return;
        }

        /** @var User $userModel */
        $userModel = $this->model('User');
        $user = $userModel->login($username, $password);

        if (!$user) {
            $this->view('auth/login', [
                'title' => 'Login - ' . APP_NAME,
                'error' => 'Username atau password salah.',
                'old' => ['username' => $username],
            ]);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'username' => (string) $user['username'],
            'full_name' => (string) ($user['full_name'] ?? $user['username']),
            'role' => (string) ($user['role'] ?? 'staff'),
        ];

        $this->flash('success', 'Selamat datang kembali, ' . $_SESSION['user']['full_name'] . '!');
        $this->redirect('');
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                (bool) $params['secure'],
                (bool) $params['httponly']
            );
        }

        session_destroy();
        session_start();
        $this->flash('success', 'Anda telah berhasil logout.');
        $this->redirect('auth/login');
    }
}