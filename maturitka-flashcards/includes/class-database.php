<?php
/**
 * Database operations for Flashcards
 */

if (!defined('ABSPATH')) {
    exit;
}

class Maturitka_Flashcards_Database {

    /**
     * Table name for user progress
     */
    public static function get_table_name() {
        global $wpdb;
        return $wpdb->prefix . 'maturitka_flashcard_progress';
    }

    /**
     * Create database tables
     */
    public static function create_tables() {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();
        $table_name = self::get_table_name();

        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            user_id bigint(20) UNSIGNED NOT NULL,
            flashcard_id bigint(20) UNSIGNED NOT NULL,
            easiness_factor float NOT NULL DEFAULT 2.5,
            repetition_number int(11) NOT NULL DEFAULT 0,
            interval_days int(11) NOT NULL DEFAULT 0,
            next_review_date datetime NOT NULL,
            last_reviewed datetime DEFAULT NULL,
            last_quality int(1) DEFAULT NULL,
            total_reviews int(11) NOT NULL DEFAULT 0,
            correct_reviews int(11) NOT NULL DEFAULT 0,
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            UNIQUE KEY user_flashcard (user_id, flashcard_id),
            KEY user_id (user_id),
            KEY flashcard_id (flashcard_id),
            KEY next_review_date (next_review_date)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }

    /**
     * Get user progress for a flashcard
     */
    public static function get_progress($user_id, $flashcard_id) {
        global $wpdb;
        $table_name = self::get_table_name();

        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table_name WHERE user_id = %d AND flashcard_id = %d",
            $user_id,
            $flashcard_id
        ), ARRAY_A);
    }

    /**
     * Update or create progress
     */
    public static function update_progress($user_id, $flashcard_id, $data) {
        global $wpdb;
        $table_name = self::get_table_name();

        $existing = self::get_progress($user_id, $flashcard_id);

        $defaults = array(
            'user_id' => $user_id,
            'flashcard_id' => $flashcard_id,
            'easiness_factor' => 2.5,
            'repetition_number' => 0,
            'interval_days' => 0,
            'next_review_date' => current_time('mysql'),
            'last_reviewed' => current_time('mysql'),
            'total_reviews' => 0,
            'correct_reviews' => 0,
        );

        $data = wp_parse_args($data, $defaults);

        if ($existing) {
            $wpdb->update(
                $table_name,
                $data,
                array(
                    'user_id' => $user_id,
                    'flashcard_id' => $flashcard_id
                ),
                array(
                    '%d', // user_id
                    '%d', // flashcard_id
                    '%f', // easiness_factor
                    '%d', // repetition_number
                    '%d', // interval_days
                    '%s', // next_review_date
                    '%s', // last_reviewed
                    '%d', // last_quality
                    '%d', // total_reviews
                    '%d', // correct_reviews
                ),
                array('%d', '%d')
            );
        } else {
            $wpdb->insert(
                $table_name,
                $data,
                array(
                    '%d', // user_id
                    '%d', // flashcard_id
                    '%f', // easiness_factor
                    '%d', // repetition_number
                    '%d', // interval_days
                    '%s', // next_review_date
                    '%s', // last_reviewed
                    '%d', // last_quality
                    '%d', // total_reviews
                    '%d', // correct_reviews
                )
            );
        }

        return $wpdb->insert_id ?: $existing['id'];
    }

    /**
     * Get flashcards due for review
     */
    public static function get_due_flashcards($user_id, $category = null, $subject = null, $limit = 20) {
        global $wpdb;
        $table_name = self::get_table_name();

        // Build the query
        $sql = "SELECT p.*, fc.ID as flashcard_id, fc.post_title
                FROM {$wpdb->posts} fc
                LEFT JOIN $table_name p ON fc.ID = p.flashcard_id AND p.user_id = %d
                WHERE fc.post_type = 'maturitka_flashcard'
                AND fc.post_status = 'publish'";

        $params = array($user_id);

        // Filter by category
        if ($category) {
            $sql .= " AND fc.ID IN (
                SELECT object_id FROM {$wpdb->term_relationships}
                WHERE term_taxonomy_id IN (
                    SELECT term_taxonomy_id FROM {$wpdb->term_taxonomy}
                    WHERE taxonomy = 'flashcard_category' AND term_id = %d
                )
            )";
            $params[] = $category;
        }

        // Filter by subject
        if ($subject) {
            $sql .= " AND fc.ID IN (
                SELECT object_id FROM {$wpdb->term_relationships}
                WHERE term_taxonomy_id IN (
                    SELECT term_taxonomy_id FROM {$wpdb->term_taxonomy}
                    WHERE taxonomy = 'flashcard_subject' AND term_id = %d
                )
            )";
            $params[] = $subject;
        }

        // Only show enabled flashcards
        $sql .= " AND fc.ID IN (
            SELECT post_id FROM {$wpdb->postmeta}
            WHERE meta_key = '_flashcard_enabled' AND meta_value = '1'
        )";

        // Get cards that are due OR new cards (never reviewed)
        $sql .= " AND (p.next_review_date IS NULL OR p.next_review_date <= NOW())";

        // Order by priority: cards never seen first, then by next review date
        $sql .= " ORDER BY
                  CASE WHEN p.next_review_date IS NULL THEN 0 ELSE 1 END,
                  p.next_review_date ASC,
                  RAND()
                  LIMIT %d";

        $params[] = $limit;

        return $wpdb->get_results($wpdb->prepare($sql, $params), ARRAY_A);
    }

    /**
     * Get user statistics
     */
    public static function get_user_stats($user_id) {
        global $wpdb;
        $table_name = self::get_table_name();

        $stats = array(
            'total_cards' => 0,
            'reviewed_cards' => 0,
            'due_today' => 0,
            'mastered_cards' => 0,
            'average_easiness' => 0,
            'total_reviews' => 0,
            'accuracy' => 0,
        );

        // Total flashcards
        $stats['total_cards'] = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->posts}
             WHERE post_type = 'maturitka_flashcard'
             AND post_status = 'publish'
             AND ID IN (
                SELECT post_id FROM {$wpdb->postmeta}
                WHERE meta_key = '_flashcard_enabled' AND meta_value = '1'
             )"
        ));

        // Reviewed cards
        $stats['reviewed_cards'] = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name WHERE user_id = %d AND total_reviews > 0",
            $user_id
        ));

        // Due today
        $stats['due_today'] = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name
             WHERE user_id = %d
             AND next_review_date <= NOW()",
            $user_id
        ));

        // Mastered cards (repetition_number >= 5 and easiness_factor >= 2.5)
        $stats['mastered_cards'] = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name
             WHERE user_id = %d
             AND repetition_number >= 5
             AND easiness_factor >= 2.5",
            $user_id
        ));

        // Average easiness factor
        $stats['average_easiness'] = $wpdb->get_var($wpdb->prepare(
            "SELECT AVG(easiness_factor) FROM $table_name WHERE user_id = %d AND total_reviews > 0",
            $user_id
        ));

        // Total reviews
        $stats['total_reviews'] = $wpdb->get_var($wpdb->prepare(
            "SELECT SUM(total_reviews) FROM $table_name WHERE user_id = %d",
            $user_id
        ));

        // Accuracy (correct reviews / total reviews)
        $correct = $wpdb->get_var($wpdb->prepare(
            "SELECT SUM(correct_reviews) FROM $table_name WHERE user_id = %d",
            $user_id
        ));

        if ($stats['total_reviews'] > 0) {
            $stats['accuracy'] = ($correct / $stats['total_reviews']) * 100;
        }

        return $stats;
    }

    /**
     * Reset user progress
     */
    public static function reset_user_progress($user_id, $flashcard_id = null) {
        global $wpdb;
        $table_name = self::get_table_name();

        if ($flashcard_id) {
            $wpdb->delete(
                $table_name,
                array(
                    'user_id' => $user_id,
                    'flashcard_id' => $flashcard_id
                ),
                array('%d', '%d')
            );
        } else {
            $wpdb->delete(
                $table_name,
                array('user_id' => $user_id),
                array('%d')
            );
        }
    }
}
