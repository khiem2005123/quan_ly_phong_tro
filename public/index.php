<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Controller\HomeController;
use App\Controller\RoomController;
use Dotenv\Dotenv;
use App\Controller\AuthController;
use App\Controller\ContractController;
use App\Controller\DashboardController;
$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

session_start();

$router = new Router();

$router->get('/', [new HomeController(), 'index']);
$router->get('/dashboard', [new DashboardController(), 'index']); ///
$router->get('/rooms/create', [new RoomController(), 'createForm']);
$router->post('/rooms/store', [new RoomController(), 'store']);
$router->get('/register', [new AuthController(), 'registerForm']);
$router->post('/register', [new AuthController(), 'register']);
$router->get('/login', [new AuthController(), 'loginForm']);
$router->post('/login', [new AuthController(), 'login']);
$router->get('/logout', [new AuthController(), 'logout']);

$router->get('/', [new \App\Controller\RoomController(), 'index']);
$router->get('/rooms/show', [new \App\Controller\RoomController(), 'show']);
$router->get('/rooms/edit', [new \App\Controller\RoomController(), 'editForm']);
$router->post('/rooms/update', [new \App\Controller\RoomController(), 'update']);
$router->post('/rooms/delete', [new \App\Controller\RoomController(), 'destroy']);

$router->get('/contracts', [new ContractController(), 'index']);
$router->get('/contracts/create', [new ContractController(), 'createForm']);
$router->post('/contracts/store', [new ContractController(), 'store']);


$router->dispatch();
