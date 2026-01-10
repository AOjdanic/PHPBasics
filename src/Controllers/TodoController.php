<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\PdoTodoRepository;

class TodoController
{
    public function __construct(private PdoTodoRepository $todos) {}

    public function index(): void
    {
        $userTodos = $this->todos->findAllById($_SESSION["user_id"]);

        View::render("todos/list", ["todos" => $userTodos]);
    }

    public function showCreate(): void
    {
        View::render("todos/create");
    }

    public function createTodo(): void
    {
        $title = $_POST["title"];
        $description = $_POST["description"];
        $userId = $_SESSION["user_id"];

        $this->todos->create($title, $description, $userId);
        $this->index();
    }
}
