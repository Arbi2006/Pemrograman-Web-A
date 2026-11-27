<?php

declare(strict_types=1);

class UsersController extends Controller
{
    public function __construct()
    {
        $this->requireLogin();
    }

    public function index(): void
    {
        /** @var User $userModel */
        $userModel = $this->model('User');
        $users = $userModel->all();

        foreach ($users as &$u) {
            unset($u['password']);
        }
        unset($u);

        $this->view('users/index', [
            'title' => 'Data Pengguna - ' . APP_NAME,
            'users' => $users,
        ]);
    }
}