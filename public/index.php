<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Request;
use App\Core\Response;
use App\Core\Router;
use App\Controllers\HomeController;

$request = new Request();
$response = new Response();
$router = new Router();

// Rotas com controller real
$router->get('/', [HomeController::class, 'index']);
$router->get('/sobre', [HomeController::class, 'sobre']);

// Executa
$result = $router->resolve($request);
$response->send($result);
