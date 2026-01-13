<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, callable|array $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, callable|array $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function resolve(Request $request): mixed
    {
        $method = $request->method();
        $path = $request->path();

        $handler = $this->routes[$method][$path] ?? null;

        if (!$handler) {
            http_response_code(404);
            return "404 - Página não encontrada";
        }

        // Closure direta
        if (is_callable($handler)) {
            return call_user_func($handler);
        }

        // Controller padrão [Classe::class, 'metodo']
        if (is_array($handler)) {
            [$class, $method] = $handler;

            $controller = new $class();

            if (!method_exists($controller, $method)) {
                throw new \Exception("Método {$method} não encontrado em {$class}");
            }

            return $controller->$method();
        }

        throw new \Exception('Handler inválido');
    }
}
