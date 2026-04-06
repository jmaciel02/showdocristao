<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Application;
use App\Core\Database;

/**
 * Controller responsável pelo dashboard administrativo
 */
class DashboardController
{
    /**
     * Exibe o dashboard administrativo
     */
    public function index(Request $request): string
    {
        $db = Application::getDB();
        
        // Estatísticas básicas
        $stats = [
            'total_users' => $this->getTotalUsers($db),
            'total_questions' => $this->getTotalQuestions($db),
            'total_games' => $this->getTotalGames($db),
            'average_score' => $this->getAverageScore($db)
        ];

        // TODO: Implementar view do dashboard
        return "Admin Dashboard - " . json_encode($stats);
    }

    /**
     * Retorna o total de usuários
     */
    private function getTotalUsers(Database $db): int
    {
        $stmt = $db->query("SELECT COUNT(*) as total FROM users");
        return (int) $stmt->fetch()['total'];
    }

    /**
     * Retorna o total de questões
     */
    private function getTotalQuestions(Database $db): int
    {
        $stmt = $db->query("SELECT COUNT(*) as total FROM questions");
        return (int) $stmt->fetch()['total'];
    }

    /**
     * Retorna o total de jogos
     */
    private function getTotalGames(Database $db): int
    {
        $stmt = $db->query("SELECT COUNT(*) as total FROM games");
        return (int) $stmt->fetch()['total'];
    }

    /**
     * Retorna a média de pontuação
     */
    private function getAverageScore(Database $db): float
    {
        $stmt = $db->query("SELECT AVG(score) as average FROM games");
        return (float) $stmt->fetch()['average'];
    }
} 
