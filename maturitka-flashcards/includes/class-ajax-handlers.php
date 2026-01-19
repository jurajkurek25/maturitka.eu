<?php
/**
 * AJAX Handlers for Flashcards
 */

if (!defined('ABSPATH')) {
    exit;
}

class Maturitka_Flashcards_Ajax {

    /**
     * Initialize
     */
    public static function init() {
        // For logged in users
        add_action('wp_ajax_maturitka_rate_flashcard', array(__CLASS__, 'rate_flashcard'));
        add_action('wp_ajax_maturitka_get_next_cards', array(__CLASS__, 'get_next_cards'));
        add_action('wp_ajax_maturitka_get_stats', array(__CLASS__, 'get_stats'));
        add_action('wp_ajax_maturitka_reset_progress', array(__CLASS__, 'reset_progress'));
    }

    /**
     * Rate a flashcard and calculate next review
     */
    public static function rate_flashcard() {
        check_ajax_referer('maturitka_flashcards_nonce', 'nonce');

        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => __('Musíte byť prihlásený.', 'maturitka-flashcards')));
        }

        $flashcard_id = isset($_POST['flashcard_id']) ? intval($_POST['flashcard_id']) : 0;
        $quality = isset($_POST['quality']) ? sanitize_text_field($_POST['quality']) : '';

        if (!$flashcard_id || !$quality) {
            wp_send_json_error(array('message' => __('Neplatné údaje.', 'maturitka-flashcards')));
        }

        $user_id = get_current_user_id();

        // Convert quality string to numeric value
        $quality_numeric = Maturitka_Flashcards_Spaced_Repetition::get_quality_from_response($quality);

        // Calculate next review
        $progress = Maturitka_Flashcards_Spaced_Repetition::calculate_next_review(
            $user_id,
            $flashcard_id,
            $quality_numeric
        );

        wp_send_json_success(array(
            'message' => __('Pokrok uložený.', 'maturitka-flashcards'),
            'progress' => $progress,
            'next_review' => self::format_next_review_message($progress),
        ));
    }

    /**
     * Get next batch of flashcards
     */
    public static function get_next_cards() {
        check_ajax_referer('maturitka_flashcards_nonce', 'nonce');

        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => __('Musíte byť prihlásený.', 'maturitka-flashcards')));
        }

        $user_id = get_current_user_id();

        $category = isset($_POST['category']) ? intval($_POST['category']) : null;
        $subject = isset($_POST['subject']) ? intval($_POST['subject']) : null;
        $limit = isset($_POST['limit']) ? intval($_POST['limit']) : 20;

        $filters = array();
        if ($category) {
            $filters['category'] = $category;
        }
        if ($subject) {
            $filters['subject'] = $subject;
        }

        $flashcards = Maturitka_Flashcards_Spaced_Repetition::get_review_session(
            $user_id,
            $filters,
            $limit
        );

        wp_send_json_success(array(
            'flashcards' => $flashcards,
            'count' => count($flashcards),
        ));
    }

    /**
     * Get user statistics
     */
    public static function get_stats() {
        check_ajax_referer('maturitka_flashcards_nonce', 'nonce');

        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => __('Musíte byť prihlásený.', 'maturitka-flashcards')));
        }

        $user_id = get_current_user_id();
        $stats = Maturitka_Flashcards_Spaced_Repetition::get_study_stats($user_id);

        wp_send_json_success(array(
            'stats' => $stats,
        ));
    }

    /**
     * Reset user progress
     */
    public static function reset_progress() {
        check_ajax_referer('maturitka_flashcards_nonce', 'nonce');

        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => __('Musíte byť prihlásený.', 'maturitka-flashcards')));
        }

        $flashcard_id = isset($_POST['flashcard_id']) ? intval($_POST['flashcard_id']) : null;
        $user_id = get_current_user_id();

        Maturitka_Flashcards_Database::reset_user_progress($user_id, $flashcard_id);

        wp_send_json_success(array(
            'message' => $flashcard_id
                ? __('Pokrok pre túto kartičku bol resetovaný.', 'maturitka-flashcards')
                : __('Celý pokrok bol resetovaný.', 'maturitka-flashcards'),
        ));
    }

    /**
     * Format next review message
     */
    private static function format_next_review_message($progress) {
        $interval = $progress['interval_days'];

        if ($interval === 0) {
            return __('Zopakovať hneď', 'maturitka-flashcards');
        } elseif ($interval === 1) {
            return __('Zopakovať zajtra', 'maturitka-flashcards');
        } elseif ($interval < 7) {
            return sprintf(__('Zopakovať o %d dní', 'maturitka-flashcards'), $interval);
        } elseif ($interval < 30) {
            $weeks = round($interval / 7);
            return sprintf(_n('Zopakovať o %d týždeň', 'Zopakovať o %d týždne', $weeks, 'maturitka-flashcards'), $weeks);
        } else {
            $months = round($interval / 30);
            return sprintf(_n('Zopakovať o %d mesiac', 'Zopakovať o %d mesiace', $months, 'maturitka-flashcards'), $months);
        }
    }
}

// Initialize
Maturitka_Flashcards_Ajax::init();
