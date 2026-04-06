<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Application;

/**
 * Controller responsável pela página inicial
 */
class HomeController
{
    /**
     * Exibe a página inicial
     */
    public function index(Request $request): string
    {
        $db = Application::getDB();
        $topPlayers = $db->query(
            "SELECT g.score, g.created_at, u.name as user_name 
            FROM games g 
            JOIN users u ON g.user_id = u.id 
            WHERE g.finished = TRUE 
            ORDER BY g.score DESC 
            LIMIT 10"
        )->fetchAll();

        ob_start();
        include __DIR__ . '/../../views/home.php';
        return ob_get_clean();
    }
} 
