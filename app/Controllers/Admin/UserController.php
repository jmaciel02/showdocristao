<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Application;

/**
 * Controller responsável pelo gerenciamento de usuários
 */
class UserController
{
    /**
     * Lista todos os usuários
     */
    public function index(Request $request): string
    {
        $db = Application::getDB();
        $stmt = $db->query(
            "SELECT id, name, email, role, created_at 
             FROM users 
             ORDER BY created_at DESC"
        );
        
        $users = $stmt->fetchAll();

        ob_start();
        require_once __DIR__ . '/../../../views/admin/users.php';
        return ob_get_clean();
    }

    /**
     * Remove um usuário
     */
    public function delete(Request $request): string
    {
        $body = $request->getBody();
        $userId = (int) ($body['id'] ?? 0);
        
        if (!$userId) {
            header('Location: /admin/users?error=invalid_id');
            exit;
        }

        // Não permitir deletar o próprio usuário
        if ($userId === $_SESSION['user']['id']) {
            header('Location: /admin/users?error=cannot_delete_self');
            exit;
        }

        $db = Application::getDB();
        
        try {
            $db->query(
                "DELETE FROM users WHERE id = :id",
                ['id' => $userId]
            );
            
            header('Location: /admin/users?success=user_deleted');
            exit;
        } catch (\Exception $e) {
            header('Location: /admin/users?error=delete_failed');
            exit;
        }
    }
} 
