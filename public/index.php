<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Controller\HomeController;
use App\Controller\RoomController;
use Dotenv\Dotenv;
use App\Controller\AuthController;

$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

session_start();

$router = new Router();

$router->get('/', [new HomeController(), 'index']);
$router->get('/rooms/create', [new RoomController(), 'createForm']);
$router->post('/rooms/store', [new RoomController(), 'store']);
$router->get('/register', [new AuthController(), 'registerForm']);
$router->post('/register', [new AuthController(), 'register']);
$router->get('/login', [new AuthController(), 'loginForm']);
$router->post('/login', [new AuthController(), 'login']);
$router->get('/logout', [new AuthController(), 'logout']);
$router->dispatch();
