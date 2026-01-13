<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Request;
use App\Core\Response;
use App\Core\Router;

$request = new Request();
$response = new Response();
$router = new Router();

// Registrando rotas
$router->get('/', function () {
    return '🏠 Home do mini-framework';
});

$router->get('/sobre', function () {
    return '📄 Aki esta a Página sobre';
});

// Resolver e responder
$result = $router->resolve($request);
$response->send($result);
