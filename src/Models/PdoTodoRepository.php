<?php

namespace App\Models;

use PDO;

interface TodoRepository
{
    public function findAllById(int $id): ?array;
    public function create(string $title, string $description, int $userId): int;
}


class PdoTodoRepository implements TodoRepository
{
    public function __construct(private PDO $pdo)
    {

    }

    public function findAllById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT title,description FROM todos WHERE
      user_id = :userId'
        );


        $stmt->execute(["userId" => $id]);

        $todos = $stmt->fetchAll();

        return $todos ?: null;
    }

    public function create(string $title, string $description, int $userId): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO todos (title,description,user_id)
      VALUES (:title,:description,:userId)'
        );

        $stmt->execute(["title" => $title,"description" => $description,"userId" => $userId]);

        return $this->pdo->lastInsertId();
    }
}
