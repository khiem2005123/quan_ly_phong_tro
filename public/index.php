<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Controller\HomeController;
use App\Controller\RoomController;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

session_start();

$router = new Router();

$router->get('/', [new HomeController(), 'index']);
$router->get('/rooms/create', [new RoomController(), 'createForm']);
$router->post('/rooms/store', [new RoomController(), 'store']);

$router->dispatch();
