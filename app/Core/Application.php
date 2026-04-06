<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Classe principal da aplicação
 */
class Application
{
    private Router $router;
    private Request $request;
    private static Database $database;

    public function __construct()
    {
        $this->request = new Request();
        $this->router = new Router($this->request);
        self::$database = new Database();
        
        $this->registerRoutes();
    }

    /**
     * Registra as rotas da aplicação
     */
    private function registerRoutes(): void
    {
        // Rotas públicas
        $this->router->get('/', 'HomeController@index');
        $this->router->get('/login', 'AuthController@loginForm');
        $this->router->post('/login', 'AuthController@login');
        $this->router->get('/register', 'AuthController@registerForm');
        $this->router->post('/register', 'AuthController@register');
        $this->router->get('/logout', 'AuthController@logout');
        $this->router->get('/ranking', 'RankingController@index');
        
        // Rotas protegidas
        $this->router->get('/game', 'GameController@index', true);
        $this->router->get('/game/question', 'GameController@getQuestion', true);
        $this->router->post('/game/answer', 'GameController@checkAnswer', true);
        $this->router->post('/game/end', 'GameController@endGame', true);
        
        // Rotas do admin
        $this->router->get('/admin', 'Admin\DashboardController@index', true, true);
        $this->router->get('/admin/questions', 'Admin\QuestionController@index', true, true);
        $this->router->post('/admin/questions', 'Admin\QuestionController@store', true, true);
        $this->router->get('/admin/users', 'Admin\UserController@index', true, true);
        $this->router->post('/admin/users/delete', 'Admin\UserController@delete', true, true);
    }

    /**
     * Executa a aplicação
     */
    public function run(): void
    {
        try {
            echo $this->router->resolve();
        } catch (\Exception $e) {
            http_response_code(500);
            echo $this->renderError($e->getMessage());
        }
    }

    /**
     * Renderiza uma mensagem de erro
     */
    private function renderError(string $message): string
    {
        // TODO: Implementar template de erro
        return "Error: {$message}";
    }

    /**
     * Retorna a instância do banco de dados
     */
    public static function getDB(): Database
    {
        return self::$database;
    }
} 
