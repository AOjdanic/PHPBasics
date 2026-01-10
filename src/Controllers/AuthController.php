<?php

namespace App\Controllers;

use App\Core\View;
use App\Controllers\UserController;
use RuntimeException;

class AuthController
{
    public function __construct(private UserController $user) {}

    public function showLogin(): void
    {
        View::render("auth/login");
    }

    public function login(): void
    {
        $errors = [];
        $username = $_POST["username"] ?? null;
        $password = $_POST["password"] ?? null;

        if (empty($username)) {
            throw new RuntimeException("Username is required.");
        }

        if (empty($password)) {
            throw new RuntimeException("Password is required.");
        }

        if (empty($errors)) {
            $user_id = $this->user->findIdByUsername($username)["id"] ?? null;

            if ($user_id === null) {
                $this->user->createUser($username, $password);
            } else {
                if (!$this->user->passwordMatches($user_id, $password)) {
                    throw new RuntimeException("Passwords do not match");
                }
            }

            if (empty($errors)) {
                $user_id = $this->user->findIdByUsername($username)["id"];
                $_SESSION["user_id"] = $user_id;

                header("Location: /todos");
                exit();
            }
        }
    }

    public function logout(): void
    {
        session_destroy();
        header("Location: /login");
        exit();
    }
}
