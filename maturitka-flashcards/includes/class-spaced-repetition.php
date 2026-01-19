<?php
/**
 * Spaced Repetition Algorithm (SM-2)
 *
 * Implementation of the SuperMemo 2 algorithm for optimal flashcard scheduling
 */

if (!defined('ABSPATH')) {
    exit;
}

class Maturitka_Flashcards_Spaced_Repetition {

    /**
     * Calculate next review schedule based on user response
     *
     * @param int $user_id User ID
     * @param int $flashcard_id Flashcard ID
     * @param int $quality Quality of response (0-5)
     *                      0 - Úplne nesprávne
     *                      1 - Nesprávne, ale niečo si pamätám
     *                      2 - Nesprávne, ale po zobrazení odpovede som si spomenul
     *                      3 - Správne, ale s ťažkosťami (ŤAŽKÉ)
     *                      4 - Správne, s mierne zaváhaním (OK)
     *                      5 - Správne, okamžite (ĽAHKÉ)
     * @return array Updated progress data
     */
    public static function calculate_next_review($user_id, $flashcard_id, $quality) {
        // Ensure quality is in valid range
        $quality = max(0, min(5, intval($quality)));

        // Get current progress
        $progress = Maturitka_Flashcards_Database::get_progress($user_id, $flashcard_id);

        // Initialize default values for new cards
        $easiness_factor = $progress ? floatval($progress['easiness_factor']) : 2.5;
        $repetition_number = $progress ? intval($progress['repetition_number']) : 0;
        $interval_days = $progress ? intval($progress['interval_days']) : 0;
        $total_reviews = $progress ? intval($progress['total_reviews']) : 0;
        $correct_reviews = $progress ? intval($progress['correct_reviews']) : 0;

        // Update statistics
        $total_reviews++;
        if ($quality >= 3) {
            $correct_reviews++;
        }

        // Calculate new easiness factor
        // EF' = EF + (0.1 - (5 - q) * (0.08 + (5 - q) * 0.02))
        $new_easiness = $easiness_factor + (0.1 - (5 - $quality) * (0.08 + (5 - $quality) * 0.02));

        // Easiness factor should not be less than 1.3
        if ($new_easiness < 1.3) {
            $new_easiness = 1.3;
        }

        // If quality < 3, start over
        if ($quality < 3) {
            $repetition_number = 0;
            $interval_days = 0;
        } else {
            // Correct response, increment repetition
            $repetition_number++;

            // Calculate interval based on repetition number
            if ($repetition_number === 1) {
                $interval_days = 1;
            } elseif ($repetition_number === 2) {
                $interval_days = 6;
            } else {
                // I(n) = I(n-1) * EF
                $interval_days = round($interval_days * $new_easiness);
            }
        }

        // If the user found it easy (quality = 5), increase interval
        if ($quality === 5 && $repetition_number > 0) {
            $interval_days = ceil($interval_days * 1.3);
        }

        // If the user found it hard (quality = 3), decrease interval
        if ($quality === 3 && $repetition_number > 0) {
            $interval_days = max(1, floor($interval_days * 0.85));
        }

        // Calculate next review date
        $next_review_date = date('Y-m-d H:i:s', strtotime("+{$interval_days} days"));

        // Prepare data for update
        $data = array(
            'easiness_factor' => $new_easiness,
            'repetition_number' => $repetition_number,
            'interval_days' => $interval_days,
            'next_review_date' => $next_review_date,
            'last_reviewed' => current_time('mysql'),
            'last_quality' => $quality,
            'total_reviews' => $total_reviews,
            'correct_reviews' => $correct_reviews,
        );

        // Update database
        Maturitka_Flashcards_Database::update_progress($user_id, $flashcard_id, $data);

        return $data;
    }

    /**
     * Get recommended quality rating based on simple user input
     *
     * @param string $response User response: 'easy', 'good', 'hard'
     * @return int Quality rating (3-5)
     */
    public static function get_quality_from_response($response) {
        $quality_map = array(
            'easy' => 5,  // Ľahké
            'good' => 4,  // OK
            'hard' => 3,  // Ťažké
            'wrong' => 0, // Nesprávne
        );

        return isset($quality_map[$response]) ? $quality_map[$response] : 4;
    }

    /**
     * Get flashcards for review session
     *
     * @param int $user_id User ID
     * @param array $filters Filters (category, subject, difficulty)
     * @param int $limit Maximum number of cards to return
     * @return array Flashcards with their content
     */
    public static function get_review_session($user_id, $filters = array(), $limit = 20) {
        $category = isset($filters['category']) ? $filters['category'] : null;
        $subject = isset($filters['subject']) ? $filters['subject'] : null;

        $due_cards = Maturitka_Flashcards_Database::get_due_flashcards($user_id, $category, $subject, $limit);

        $flashcards = array();
        foreach ($due_cards as $card) {
            $flashcard_id = $card['flashcard_id'];

            // Get flashcard content
            $question = get_post_meta($flashcard_id, '_flashcard_question', true);
            $answer = get_post_meta($flashcard_id, '_flashcard_answer', true);
            $hint = get_post_meta($flashcard_id, '_flashcard_hint', true);
            $explanation = get_post_meta($flashcard_id, '_flashcard_explanation', true);

            // Get progress info
            $progress = Maturitka_Flashcards_Database::get_progress($user_id, $flashcard_id);

            $flashcards[] = array(
                'id' => $flashcard_id,
                'title' => get_the_title($flashcard_id),
                'question' => $question,
                'answer' => $answer,
                'hint' => $hint,
                'explanation' => $explanation,
                'is_new' => !$progress || $progress['total_reviews'] == 0,
                'repetition_number' => $progress ? $progress['repetition_number'] : 0,
                'easiness_factor' => $progress ? $progress['easiness_factor'] : 2.5,
            );
        }

        return $flashcards;
    }

    /**
     * Get study statistics for display
     *
     * @param int $user_id User ID
     * @return array Statistics
     */
    public static function get_study_stats($user_id) {
        return Maturitka_Flashcards_Database::get_user_stats($user_id);
    }
}
