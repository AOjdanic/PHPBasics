<?php

namespace App\Models;

use PDO;

interface UserRepository
{
    public function findByUsername(string $username): ?array;
    public function findById(int $id): ?array;
    public function create(string $username, string $passwordHash): int;
}

class PdoUserRepository implements UserRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findByUsername(string $username): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM users WHERE username = :username'
        );

        $stmt->execute(['username' => $username]);

        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM users WHERE id = :id'
        );

        $stmt->execute(['id' => $id]);

        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function create(string $username, string $password): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO users (username, password)
             VALUES (:username, :password)'
        );

        $stmt->execute([
            'username' => $username,
            'password' => $password,
        ]);

        return (int) $this->pdo->lastInsertId();
    }
}
