<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Classe responsável pelo roteamento da aplicação
 */
class Router
{
    private array $routes = [];
    private Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * Registra uma rota GET
     */
    public function get(string $path, string $callback, bool $auth = false, bool $admin = false): void
    {
        $this->routes['GET'][$path] = [
            'callback' => $callback,
            'auth' => $auth,
            'admin' => $admin
        ];
    }

    /**
     * Registra uma rota POST
     */
    public function post(string $path, string $callback, bool $auth = false, bool $admin = false): void
    {
        $this->routes['POST'][$path] = [
            'callback' => $callback,
            'auth' => $auth,
            'admin' => $admin
        ];
    }

    /**
     * Resolve a rota atual
     */
    public function resolve(): string
    {
        $path = $this->request->getPath();
        $method = $this->request->getMethod();
        $route = $this->routes[$method][$path] ?? null;

        if (!$route) {
            throw new \Exception('Route not found');
        }

        if ($route['auth'] && !isset($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }

        if ($route['admin'] && (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin')) {
            throw new \Exception('Unauthorized');
        }

        [$controller, $action] = explode('@', $route['callback']);
        $controller = "App\\Controllers\\{$controller}";
        
        if (!class_exists($controller)) {
            throw new \Exception("Controller {$controller} not found");
        }

        $controllerInstance = new $controller();
        
        if (!method_exists($controllerInstance, $action)) {
            throw new \Exception("Action {$action} not found in controller {$controller}");
        }

        return call_user_func([$controllerInstance, $action], $this->request);
    }
} 
