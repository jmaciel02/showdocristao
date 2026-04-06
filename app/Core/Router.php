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
        $routeInfo = $this->routes[$method][$path] ?? false;

        if ($routeInfo === false) {
            http_response_code(404);
            return "404 Not Found";
        }

        // Verificação CSRF para requisições POST
        if ($method === 'post' && !in_array($path, ['/login', '/register'])) {
            $token = $this->request->getBody()['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
            if (empty($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
                http_response_code(403);
                return "403 Forbidden - Invalid CSRF Token";
            }
        }

        // Verificação de Autenticação
        if ($routeInfo['auth']) {
            if (!isset($_SESSION['user'])) {
                header('Location: /login');
                exit;
            }

            // Verificação de Admin
            if ($routeInfo['admin'] && $_SESSION['user']['role'] !== 'admin') {
                http_response_code(403);
                return "403 Forbidden - Admin access required";
            }
        }

        [$controller, $action] = explode('@', $routeInfo['callback']);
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
