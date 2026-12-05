<?php

if (!function_exists('getScoreIndicator')) {
    /**
     * Mengembalikan data indikator skor kuis secara konsisten.
     *
     * @param int|float $score Nilai kuis (0-100)
     * @return array
     */
    function getScoreIndicator($score): array
    {
        // Normalisasi skor ke rentang 0 - 100
        $score = max(0, min(100, (int)$score));

        if ($score === 100) {
            return [
                'score'   => $score,
                'label'   => 'Perfect!',
                'class'   => 'score-perfect',
                'icon'    => 'bi-trophy-fill',
                'message' => 'Perfect! You answered every question correctly.'
            ];
        }

        if ($score >= 90) {
            return [
                'score'   => $score,
                'label'   => 'Excellent!',
                'class'   => 'score-excellent',
                'icon'    => 'bi-star-fill',
                'message' => 'Excellent! You have a very strong understanding of this topic.'
            ];
        }

        if ($score >= 80) {
            return [
                'score'   => $score,
                'label'   => 'Very Good!',
                'class'   => 'score-very-good',
                'icon'    => 'bi-hand-thumbs-up-fill',
                'message' => 'Very good! You understand this topic well.'
            ];
        }

        if ($score >= 70) {
            return [
                'score'   => $score,
                'label'   => 'Good!',
                'class'   => 'score-good',
                'icon'    => 'bi-check-circle-fill',
                'message' => 'Good job! You have passed this quiz.'
            ];
        }

        if ($score >= 50) {
            return [
                'score'   => $score,
                'label'   => 'Fair',
                'class'   => 'score-fair',
                'icon'    => 'bi-dash-circle-fill',
                'message' => 'Fair result. Keep practicing to improve your score.'
            ];
        }

        return [
            'score'   => $score,
            'label'   => 'Keep Learning',
            'class'   => 'score-keep-learning',
            'icon'    => 'bi-arrow-repeat',
            'message' => 'Keep learning! Review the material and try again.'
        ];
    }
}