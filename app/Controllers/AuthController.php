<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Application;

/**
 * Controller responsável pela autenticação
 */
class AuthController
{
    /**
     * Exibe o formulário de login
     */
    public function loginForm(Request $request): string
    {
        ob_start();
        require_once __DIR__ . '/../../views/login.php';
        return ob_get_clean();
    }

    /**
     * Realiza o login do usuário
     */
    public function login(Request $request): string
    {
        $body = $request->getBody();
        $email = $body['email'] ?? '';
        $password = $body['password'] ?? '';

        if (empty($email) || empty($password)) {
            return "Email and password are required";
        }

        $db = Application::getDB();
        $stmt = $db->query(
            "SELECT * FROM users WHERE email = :email",
            ['email' => $email]
        );
        
        $user = $stmt->fetch();

        if (!$user) {
            return "User not found";
        }

        // Debug para verificar os valores
        error_log("Password input: " . $password);
        error_log("Stored hash: " . $user['password']);
        
        if (!password_verify($password, $user['password'])) {
            return "Invalid password";
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role']
        ];
        $_SESSION['user_name'] = $user['name'];

        if ($user['role'] === 'admin') {
            header('Location: /admin');
        } else {
            header('Location: /game');
        }
        exit;
    }

    /**
     * Exibe o formulário de registro
     */
    public function registerForm(Request $request): string
    {
        ob_start();
        require_once __DIR__ . '/../../views/register.php';
        return ob_get_clean();
    }

    /**
     * Realiza o registro do usuário
     */
    public function register(Request $request): string
    {
        $body = $request->getBody();
        
        // Debug para verificar os dados recebidos
        error_log("Register data: " . print_r($body, true));
        
        $name = $body['name'] ?? '';
        $email = $body['email'] ?? '';
        $password = $body['password'] ?? '';
        $confirmPassword = $body['password_confirmation'] ?? '';

        if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
            return "All fields are required";
        }

        if ($password !== $confirmPassword) {
            return "Passwords do not match";
        }

        $db = Application::getDB();
        
        // Verificar se o email já existe
        $stmt = $db->query(
            "SELECT id FROM users WHERE email = :email",
            ['email' => $email]
        );
        
        if ($stmt->fetch()) {
            return "Email already registered";
        }

        // Criar o usuário
        $db->query(
            "INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, 'user')",
            [
                'name' => $name,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ]
        );

        header('Location: /login');
        exit;
    }

    /**
     * Realiza o logout do usuário
     */
    public function logout(): void
    {
        session_destroy();
        header('Location: /');
        exit;
    }
} 
