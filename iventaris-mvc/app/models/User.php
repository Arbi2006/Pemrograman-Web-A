<?php

declare(strict_types=1);

class User extends Model
{
    protected string $table = 'users';

    public function login(string $username, string $password): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE username = :username LIMIT 1');
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, (string) $user['password'])) {
            unset($user['password']);
            return $user;
        }

        return false;
    }
}