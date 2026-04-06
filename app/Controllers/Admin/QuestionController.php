<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Application;

/**
 * Controller responsável pelo gerenciamento de perguntas
 */
class QuestionController
{
    /**
     * Lista todas as perguntas
     */
    public function index(Request $request): string
    {
        $db = Application::getDB();
        $stmt = $db->query(
            "SELECT q.*, GROUP_CONCAT(a.text) as answers 
             FROM questions q 
             JOIN answers a ON q.id = a.question_id 
             GROUP BY q.id 
             ORDER BY q.phase, q.id"
        );
        
        $questions = $stmt->fetchAll();

        // TODO: Implementar view da listagem de perguntas
        return "Questions List - " . json_encode($questions);
    }

    /**
     * Cria uma nova pergunta
     */
    public function store(Request $request): string
    {
        $body = $request->getBody();
        
        if (!$this->validateQuestionData($body)) {
            return "Invalid question data";
        }

        $db = Application::getDB();
        
        try {
            $db->beginTransaction();

            // Insere a pergunta
            $stmt = $db->query(
                "INSERT INTO questions (text, phase) VALUES (:text, :phase)",
                [
                    'text' => $body['text'],
                    'phase' => (int) $body['phase']
                ]
            );
            
            $questionId = (int) $db->lastInsertId();

            // Insere as respostas
            foreach ($body['answers'] as $index => $answer) {
                $db->query(
                    "INSERT INTO answers (question_id, text, is_correct) VALUES (:question_id, :text, :is_correct)",
                    [
                        'question_id' => $questionId,
                        'text' => $answer,
                        'is_correct' => $index === (int) $body['correct_answer']
                    ]
                );
            }

            $db->commit();
            return "Question created successfully";
        } catch (\Exception $e) {
            $db->rollback();
            return "Error creating question: " . $e->getMessage();
        }
    }

    /**
     * Valida os dados da pergunta
     */
    private function validateQuestionData(array $data): bool
    {
        if (empty($data['text']) || empty($data['phase']) || empty($data['answers']) || !isset($data['correct_answer'])) {
            return false;
        }

        if (!is_array($data['answers']) || count($data['answers']) !== 4) {
            return false;
        }

        $phase = (int) $data['phase'];
        if ($phase < 1 || $phase > 4) {
            return false;
        }

        $correctAnswer = (int) $data['correct_answer'];
        if ($correctAnswer < 0 || $correctAnswer > 3) {
            return false;
        }

        return true;
    }

    /**
     * Atualiza uma pergunta existente
     */
    public function update(Request $request): string
    {
        $body = $request->getBody();
        $questionId = (int) ($body['id'] ?? 0);
        
        if (!$questionId || !$this->validateQuestionData($body)) {
            return "Invalid question data";
        }

        $db = Application::getDB();
        
        try {
            $db->beginTransaction();

            // Atualiza a pergunta
            $db->query(
                "UPDATE questions SET text = :text, phase = :phase WHERE id = :id",
                [
                    'id' => $questionId,
                    'text' => $body['text'],
                    'phase' => (int) $body['phase']
                ]
            );

            // Remove as respostas antigas
            $db->query(
                "DELETE FROM answers WHERE question_id = :question_id",
                ['question_id' => $questionId]
            );

            // Insere as novas respostas
            foreach ($body['answers'] as $index => $answer) {
                $db->query(
                    "INSERT INTO answers (question_id, text, is_correct) VALUES (:question_id, :text, :is_correct)",
                    [
                        'question_id' => $questionId,
                        'text' => $answer,
                        'is_correct' => $index === (int) $body['correct_answer']
                    ]
                );
            }

            $db->commit();
            return "Question updated successfully";
        } catch (\Exception $e) {
            $db->rollback();
            return "Error updating question: " . $e->getMessage();
        }
    }

    /**
     * Remove uma pergunta
     */
    public function delete(Request $request): string
    {
        $body = $request->getBody();
        $questionId = (int) ($body['id'] ?? 0);
        
        if (!$questionId) {
            return "Invalid question ID";
        }

        $db = Application::getDB();
        
        try {
            $db->beginTransaction();

            // Remove as respostas
            $db->query(
                "DELETE FROM answers WHERE question_id = :question_id",
                ['question_id' => $questionId]
            );

            // Remove a pergunta
            $db->query(
                "DELETE FROM questions WHERE id = :id",
                ['id' => $questionId]
            );

            $db->commit();
            return "Question deleted successfully";
        } catch (\Exception $e) {
            $db->rollback();
            return "Error deleting question: " . $e->getMessage();
        }
    }
} 
