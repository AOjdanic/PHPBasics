<?php

namespace App\Controllers;

use App\Models\PdoUserRepository;

class UserController
{
    public function __construct(private PdoUserRepository $storage)
    {
    }

    public function findIdByUsername(string $username): ?array
    {
        return $this->storage->findByUsername($username);
    }


    public function createUser(string $username, string $password)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $this->storage->create($username, $hash);
    }

    public function passwordMatches(string $user_id, string $password): bool
    {
        $hash = $this->storage->findById($user_id)["password"];

        return password_verify($password, $hash);
    }
}
