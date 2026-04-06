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
        $totalUsers = $this->getTotalUsers($db);
        $totalQuestions = $this->getTotalQuestions($db);
        $totalGames = $this->getTotalGames($db);
        $averagePrize = $this->getAverageScore($db);

        // Buscar dados reais para os gráficos (dados de exemplo para evitar quebra se as tabelas estiverem vazias)
        $questionsByPhase = [
            $this->getQuestionsCountByPhase($db, 1),
            $this->getQuestionsCountByPhase($db, 2),
            $this->getQuestionsCountByPhase($db, 3),
            $this->getQuestionsCountByPhase($db, 4)
        ];

        // Jogos recentes com join para pegar o nome do usuário
        $stmt = $db->query("
            SELECT g.*, u.name as user_name, g.score as prize 
            FROM games g 
            JOIN users u ON g.user_id = u.id 
            ORDER BY g.created_at DESC 
            LIMIT 5
        ");
        $recentGames = $stmt->fetchAll();

        // Dados simulados para o gráfico de jogos por dia
        $gamesDates = [];
        $gamesCount = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $gamesDates[] = date('d/m', strtotime($date));
            
            $stmt = $db->query("SELECT COUNT(*) as total FROM games WHERE DATE(created_at) = ?", [$date]);
            $gamesCount[] = (int) $stmt->fetch()['total'];
        }

        ob_start();
        require_once dirname(__DIR__, 3) . '/views/admin/dashboard.php';
        return ob_get_clean();
    }

    private function getQuestionsCountByPhase(Database $db, int $phase): int
    {
        $stmt = $db->query("SELECT COUNT(*) as total FROM questions WHERE phase = ?", [$phase]);
        return (int) $stmt->fetch()['total'];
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
