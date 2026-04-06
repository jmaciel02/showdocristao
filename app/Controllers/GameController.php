<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Application;

/**
 * Controller responsável pela lógica do jogo
 */
class GameController
{
    private const PHASES = [
        1 => [1000, 2000, 3000, 4000, 5000],
        2 => [10000, 20000, 30000, 40000, 50000],
        3 => [100000, 200000, 300000, 400000, 500000],
        4 => [1000000]
    ];

    /**
     * Exibe a tela do jogo
     */
    public function index(Request $request): string
    {
        $gameState = $_SESSION['game_state'] ?? null;
        
        if (!$gameState) {
            $gameState = $this->initializeGame();
            $_SESSION['game_state'] = $gameState;
        }

        ob_start();
        require_once __DIR__ . '/../../views/game.php';
        return ob_get_clean();
    }

    /**
     * Retorna uma pergunta via AJAX
     */
    public function getQuestion(Request $request): string
    {
        $phase = (int) ($request->getQuery('phase') ?? 1);
        $index = (int) ($request->getQuery('index') ?? 0);
        
        try {
            $question = $this->getNextQuestion($phase, $index);
            header('Content-Type: application/json');
            return json_encode($question);
        } catch (\Exception $e) {
            http_response_code(404);
            return json_encode(['error' => $e->getMessage()]);
        }
    }

    /**
     * Verifica a resposta do jogador
     */
    public function checkAnswer(Request $request): string
    {
        $body = $request->getBody();
        $answerId = (int) ($body['answer_id'] ?? 0);
        
        if (!$answerId) {
            return "Invalid answer";
        }

        $gameState = $_SESSION['game_state'] ?? null;
        
        if (!$gameState) {
            header('Location: /game');
            exit;
        }

        $db = Application::getDB();
        $stmt = $db->query(
            "SELECT is_correct FROM answers WHERE id = :id AND question_id = :question_id",
            [
                'id' => $answerId,
                'question_id' => $gameState['current_question']['id']
            ]
        );
        
        $answer = $stmt->fetch();

        if (!$answer) {
            return "Invalid answer";
        }

        if ($answer['is_correct']) {
            $gameState = $this->advanceGame($gameState);
            $_SESSION['game_state'] = $gameState;
            
            if ($gameState['finished']) {
                return "Congratulations! You won R$ " . number_format($gameState['current_prize'], 2, ',', '.');
            }
            
            return "Correct! Next question...";
        }

        // Game over
        unset($_SESSION['game_state']);
        return "Wrong answer! Game over. You won R$ " . number_format($this->getGuaranteedPrize($gameState['current_prize']), 2, ',', '.');
    }

    /**
     * Finaliza o jogo e salva o resultado
     */
    public function endGame(Request $request): string
    {
        $body = $request->getBody();
        $prize = (int) ($body['prize'] ?? 0);
        
        if (!isset($_SESSION['user'])) {
            return json_encode(['error' => 'User not logged in']);
        }

        $db = Application::getDB();
        $db->query(
            "INSERT INTO games (user_id, score, finished) VALUES (:user_id, :score, TRUE)",
            [
                'user_id' => $_SESSION['user']['id'],
                'score' => $prize
            ]
        );

        unset($_SESSION['game_state']);
        return json_encode(['success' => true]);
    }

    /**
     * Inicializa o estado do jogo
     */
    private function initializeGame(): array
    {
        return [
            'phase' => 1,
            'question_index' => 0,
            'current_prize' => 0,
            'helps_available' => [
                'university' => true,
                'cards' => true,
                'audience' => true,
                'skip' => 3
            ],
            'current_question' => $this->getNextQuestion(1, 0),
            'finished' => false
        ];
    }

    /**
     * Avança o jogo para a próxima questão
     */
    private function advanceGame(array $gameState): array
    {
        $phase = $gameState['phase'];
        $questionIndex = $gameState['question_index'];
        
        $gameState['current_prize'] = self::PHASES[$phase][$questionIndex];
        
        $questionIndex++;
        
        if ($questionIndex >= count(self::PHASES[$phase])) {
            $phase++;
            $questionIndex = 0;
        }

        if ($phase > count(self::PHASES)) {
            $gameState['finished'] = true;
            return $gameState;
        }

        $gameState['phase'] = $phase;
        $gameState['question_index'] = $questionIndex;
        $gameState['current_question'] = $this->getNextQuestion($phase, $questionIndex);

        return $gameState;
    }

    /**
     * Retorna a próxima questão do jogo
     */
    private function getNextQuestion(int $phase, int $questionIndex): array
    {
        $db = Application::getDB();
        $stmt = $db->query(
            "SELECT q.*, GROUP_CONCAT(a.id, ':', a.text, ':', a.is_correct ORDER BY a.id) as answers 
             FROM questions q 
             JOIN answers a ON q.id = a.question_id 
             WHERE q.phase = :phase 
             GROUP BY q.id 
             ORDER BY RAND() 
             LIMIT 1",
            ['phase' => $phase]
        );
        
        $question = $stmt->fetch();
        
        if (!$question) {
            throw new \Exception("No questions available for phase {$phase}");
        }

        // Format answers
        $answersRaw = explode(',', $question['answers']);
        $formattedQuestion = [
            'id' => $question['id'],
            'text' => $question['text'],
            'phase' => $question['phase'],
            'answer1' => '',
            'answer2' => '',
            'answer3' => '',
            'answer4' => '',
            'correct_answer' => 1
        ];
        
        foreach ($answersRaw as $index => $answer) {
            [$id, $text, $isCorrect] = explode(':', $answer);
            $formattedQuestion['answer' . ($index + 1)] = $text;
            if ($isCorrect) {
                $formattedQuestion['correct_answer'] = $index + 1;
            }
        }

        return $formattedQuestion;
    }

    /**
     * Retorna o prêmio garantido com base no prêmio atual
     */
    private function getGuaranteedPrize(int $currentPrize): int
    {
        if ($currentPrize >= 500000) {
            return 500000;
        }
        
        if ($currentPrize >= 50000) {
            return 50000;
        }
        
        if ($currentPrize >= 5000) {
            return 5000;
        }
        
        return 0;
    }
} 
