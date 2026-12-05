<?php

namespace App\Models\Admin;

use Core\Model;

/**
 * Quiz Question Model - EMU Japan
 * File: app/Models/Admin/QuizQuestionModel.php
 */
class QuizQuestionModel extends Model
{
    public function getQuestionsByQuizId(int $quizId): array
    {
        $sql = "SELECT * FROM quiz_questions WHERE quiz_id = :quiz_id ORDER BY sort_order ASC, id ASC";
        return $this->fetchAllPDO($sql, ['quiz_id' => $quizId]) ?: [];
    }

    public function getQuestionById(int $id): ?array
    {
        $sql = "SELECT * FROM quiz_questions WHERE id = :id LIMIT 1";
        $row = $this->fetchPDO($sql, ['id' => $id]);
        return $row ?: null;
    }

    public function createQuestion(array $data): int|false
    {
        $sql = "
            INSERT INTO quiz_questions (
                quiz_id, question, option_a, option_b, option_c, option_d,
                correct_answer, explanation, sort_order, created_at, updated_at
            ) VALUES (
                :quiz_id, :question, :option_a, :option_b, :option_c, :option_d,
                :correct_answer, :explanation, :sort_order, NOW(), NOW()
            )
        ";

        $executed = $this->executePDO($sql, [
            'quiz_id'        => (int) $data['quiz_id'],
            'question'       => trim($data['question']),
            'option_a'       => trim($data['option_a']),
            'option_b'       => trim($data['option_b']),
            'option_c'       => trim($data['option_c']),
            'option_d'       => trim($data['option_d']),
            'correct_answer' => strtoupper(trim($data['correct_answer'])),
            'explanation'    => !empty($data['explanation']) ? trim($data['explanation']) : null,
            'sort_order'     => (int) ($data['sort_order'] ?? 1)
        ]);

        if ($executed) {
            if (property_exists($this, 'db') && $this->db instanceof \PDO) {
                return (int) $this->db->lastInsertId();
            }
            $lastRow = $this->fetchPDO("SELECT MAX(id) AS last_id FROM quiz_questions");
            return (int) ($lastRow['last_id'] ?? 0);
        }

        return false;
    }

    public function updateQuestion(int $id, array $data): bool
    {
        $sql = "
            UPDATE quiz_questions 
            SET question       = :question,
                option_a       = :option_a,
                option_b       = :option_b,
                option_c       = :option_c,
                option_d       = :option_d,
                correct_answer = :correct_answer,
                explanation    = :explanation,
                updated_at     = NOW()
            WHERE id = :id
        ";

        return $this->executePDO($sql, [
            'id'             => $id,
            'question'       => trim($data['question']),
            'option_a'       => trim($data['option_a']),
            'option_b'       => trim($data['option_b']),
            'option_c'       => trim($data['option_c']),
            'option_d'       => trim($data['option_d']),
            'correct_answer' => strtoupper(trim($data['correct_answer'])),
            'explanation'    => !empty($data['explanation']) ? trim($data['explanation']) : null,
        ]);
    }
}