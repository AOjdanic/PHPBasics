<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Core\Container;
use App\Controllers\AuthController;
use App\Controllers\TodoController;
use App\Models\PdoTodoRepository;
use App\Models\PdoUserRepository;
use App\Models\TodoRepository;
use App\Models\UserRepository;

session_start();

$container = new Container();
$router = new Router();

$container->bind(PDO::class, function () {
    $env = parse_ini_file(__DIR__ . '/../.env');

    $dsn = sprintf(
        '%s:host=%s;port=%s;dbname=%s',
        $env['DB_CONNECTION'],
        $env['DB_HOST'],
        $env['DB_PORT'],
        $env['DB_DATABASE']
    );


    return new PDO(
        $dsn,
        $env['DB_USERNAME'],
        $env['DB_PASSWORD'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
});


$container->bind(
    TodoRepository::class,
    fn ($c) => new PdoTodoRepository($c->get(PDO::class))
);


$container->bind(
    UserRepository::class,
    fn ($c) => new PdoUserRepository($c->get(PDO::class))
);

$router->get('/', [AuthController::class,'showLogin']);
$router->get('/login', [AuthController::class,'showLogin']);
$router->get('/create', [TodoController::class,'showCreate']);
$router->post('/create', [TodoController::class,'createTodo']);
$router->post('/login', [AuthController::class,'login']);
$router->post('/logout', [AuthController::class,'logout']);

$router->get('/todos', [TodoController::class,'index']);

$router->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI'],
    $container
);
