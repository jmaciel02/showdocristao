<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Application;

/**
 * Controller responsável pelo ranking
 */
class RankingController
{
    /**
     * Exibe o ranking dos jogadores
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
        require_once __DIR__ . '/../../views/ranking.php';
        return ob_get_clean();
    }
} 
