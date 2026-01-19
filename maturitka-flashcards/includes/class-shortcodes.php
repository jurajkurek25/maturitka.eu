<?php
/**
 * Shortcodes for Flashcards
 */

if (!defined('ABSPATH')) {
    exit;
}

class Maturitka_Flashcards_Shortcodes {

    /**
     * Initialize
     */
    public static function init() {
        add_shortcode('maturitka_flashcards', array(__CLASS__, 'flashcards_shortcode'));
        add_shortcode('maturitka_flashcards_stats', array(__CLASS__, 'stats_shortcode'));
        add_shortcode('maturitka_single_flashcard', array(__CLASS__, 'single_flashcard_shortcode'));
    }

    /**
     * Main flashcards review interface
     *
     * Usage: [maturitka_flashcards category="5" subject="10" limit="20"]
     *
     * @param array $atts Shortcode attributes
     * @return string HTML output
     */
    public static function flashcards_shortcode($atts) {
        // Check if user is logged in
        if (!is_user_logged_in()) {
            return '<div class="maturitka-flashcards-notice">' .
                   __('Pre prístup ku kartičkám sa musíte prihlásiť.', 'maturitka-flashcards') .
                   '</div>';
        }

        $atts = shortcode_atts(array(
            'category' => '',
            'subject' => '',
            'difficulty' => '',
            'limit' => 20,
            'show_stats' => 'yes',
        ), $atts, 'maturitka_flashcards');

        $user_id = get_current_user_id();

        // Prepare filters
        $filters = array();
        if (!empty($atts['category'])) {
            $filters['category'] = intval($atts['category']);
        }
        if (!empty($atts['subject'])) {
            $filters['subject'] = intval($atts['subject']);
        }

        // Get flashcards for review
        $flashcards = Maturitka_Flashcards_Spaced_Repetition::get_review_session(
            $user_id,
            $filters,
            intval($atts['limit'])
        );

        // Start output
        ob_start();
        ?>
        <div class="maturitka-flashcards-container" data-category="<?php echo esc_attr($atts['category']); ?>" data-subject="<?php echo esc_attr($atts['subject']); ?>" data-limit="<?php echo esc_attr($atts['limit']); ?>">

            <?php if ($atts['show_stats'] === 'yes') : ?>
                <div class="maturitka-flashcards-stats-bar">
                    <?php echo self::render_stats_bar($user_id); ?>
                </div>
            <?php endif; ?>

            <?php if (empty($flashcards)) : ?>
                <div class="maturitka-flashcards-empty">
                    <div class="maturitka-flashcards-empty-icon">🎉</div>
                    <h3><?php _e('Výborne!', 'maturitka-flashcards'); ?></h3>
                    <p><?php _e('Momentálne nemáte žiadne kartičky na opakovanie.', 'maturitka-flashcards'); ?></p>
                    <p class="description"><?php _e('Skontrolujte neskôr alebo si pridajte nové kartičky.', 'maturitka-flashcards'); ?></p>
                </div>
            <?php else : ?>
                <div class="maturitka-flashcards-progress">
                    <div class="maturitka-flashcards-progress-text">
                        <span class="current">1</span> / <span class="total"><?php echo count($flashcards); ?></span>
                    </div>
                    <div class="maturitka-flashcards-progress-bar">
                        <div class="maturitka-flashcards-progress-fill" style="width: 0%"></div>
                    </div>
                </div>

                <div class="maturitka-flashcards-deck" data-flashcards='<?php echo esc_attr(wp_json_encode($flashcards)); ?>'>
                    <div class="maturitka-flashcard-wrapper">
                        <div class="maturitka-flashcard">
                            <div class="maturitka-flashcard-inner">
                                <div class="maturitka-flashcard-front">
                                    <div class="maturitka-flashcard-header">
                                        <span class="maturitka-flashcard-badge maturitka-flashcard-new"><?php _e('Nové', 'maturitka-flashcards'); ?></span>
                                        <span class="maturitka-flashcard-title"></span>
                                    </div>
                                    <div class="maturitka-flashcard-content">
                                        <div class="maturitka-flashcard-question"></div>
                                        <div class="maturitka-flashcard-hint" style="display:none;"></div>
                                    </div>
                                    <div class="maturitka-flashcard-actions">
                                        <button class="maturitka-flashcard-btn maturitka-flashcard-hint-btn" style="display:none;">
                                            <?php _e('💡 Zobraziť nápovedu', 'maturitka-flashcards'); ?>
                                        </button>
                                        <button class="maturitka-flashcard-btn maturitka-flashcard-btn-primary maturitka-flashcard-flip-btn">
                                            <?php _e('Zobraziť odpoveď', 'maturitka-flashcards'); ?>
                                        </button>
                                    </div>
                                </div>
                                <div class="maturitka-flashcard-back">
                                    <div class="maturitka-flashcard-header">
                                        <span class="maturitka-flashcard-title"></span>
                                    </div>
                                    <div class="maturitka-flashcard-content">
                                        <div class="maturitka-flashcard-question-reminder"></div>
                                        <div class="maturitka-flashcard-answer"></div>
                                        <div class="maturitka-flashcard-explanation" style="display:none;"></div>
                                    </div>
                                    <div class="maturitka-flashcard-rating">
                                        <p class="maturitka-flashcard-rating-title"><?php _e('Ako dobre ste poznali odpoveď?', 'maturitka-flashcards'); ?></p>
                                        <div class="maturitka-flashcard-rating-buttons">
                                            <button class="maturitka-flashcard-btn maturitka-flashcard-rating-btn" data-quality="hard">
                                                <span class="emoji">😰</span>
                                                <span class="label"><?php _e('Ťažké', 'maturitka-flashcards'); ?></span>
                                                <span class="description"><?php _e('Vedel som, ale s veľkou námahou', 'maturitka-flashcards'); ?></span>
                                            </button>
                                            <button class="maturitka-flashcard-btn maturitka-flashcard-rating-btn" data-quality="good">
                                                <span class="emoji">😊</span>
                                                <span class="label"><?php _e('OK', 'maturitka-flashcards'); ?></span>
                                                <span class="description"><?php _e('Vedel som po krátkom premýšľaní', 'maturitka-flashcards'); ?></span>
                                            </button>
                                            <button class="maturitka-flashcard-btn maturitka-flashcard-rating-btn" data-quality="easy">
                                                <span class="emoji">🎯</span>
                                                <span class="label"><?php _e('Ľahké', 'maturitka-flashcards'); ?></span>
                                                <span class="description"><?php _e('Vedel som okamžite', 'maturitka-flashcards'); ?></span>
                                            </button>
                                        </div>
                                        <button class="maturitka-flashcard-btn-text maturitka-flashcard-wrong-btn" data-quality="wrong">
                                            <?php _e('❌ Nevedel som / Nesprávne', 'maturitka-flashcards'); ?>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="maturitka-flashcards-completed" style="display:none;">
                        <div class="maturitka-flashcards-completed-icon">✅</div>
                        <h3><?php _e('Výborne!', 'maturitka-flashcards'); ?></h3>
                        <p><?php _e('Dokončili ste všetky kartičky v tejto relácii.', 'maturitka-flashcards'); ?></p>
                        <div class="maturitka-flashcards-session-stats"></div>
                        <button class="maturitka-flashcard-btn maturitka-flashcard-btn-primary maturitka-flashcard-restart-btn">
                            <?php _e('🔄 Ďalšia relácii', 'maturitka-flashcards'); ?>
                        </button>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Stats shortcode
     *
     * Usage: [maturitka_flashcards_stats]
     *
     * @param array $atts Shortcode attributes
     * @return string HTML output
     */
    public static function stats_shortcode($atts) {
        if (!is_user_logged_in()) {
            return '<div class="maturitka-flashcards-notice">' .
                   __('Pre zobrazenie štatistík sa musíte prihlásiť.', 'maturitka-flashcards') .
                   '</div>';
        }

        $user_id = get_current_user_id();
        $stats = Maturitka_Flashcards_Spaced_Repetition::get_study_stats($user_id);

        ob_start();
        ?>
        <div class="maturitka-flashcards-stats">
            <h3><?php _e('Vaše štatistiky', 'maturitka-flashcards'); ?></h3>
            <?php echo self::render_stats_grid($stats); ?>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Single flashcard shortcode (for displaying one specific card)
     *
     * Usage: [maturitka_single_flashcard id="123"]
     *
     * @param array $atts Shortcode attributes
     * @return string HTML output
     */
    public static function single_flashcard_shortcode($atts) {
        $atts = shortcode_atts(array(
            'id' => 0,
        ), $atts, 'maturitka_single_flashcard');

        $flashcard_id = intval($atts['id']);
        if (!$flashcard_id) {
            return '';
        }

        $question = get_post_meta($flashcard_id, '_flashcard_question', true);
        $answer = get_post_meta($flashcard_id, '_flashcard_answer', true);

        if (empty($question) || empty($answer)) {
            return '';
        }

        ob_start();
        ?>
        <div class="maturitka-single-flashcard">
            <div class="maturitka-single-flashcard-inner">
                <div class="maturitka-single-flashcard-front">
                    <div class="maturitka-single-flashcard-content"><?php echo wp_kses_post($question); ?></div>
                    <button class="maturitka-single-flashcard-flip-btn"><?php _e('Zobraziť odpoveď', 'maturitka-flashcards'); ?></button>
                </div>
                <div class="maturitka-single-flashcard-back" style="display:none;">
                    <div class="maturitka-single-flashcard-content"><?php echo wp_kses_post($answer); ?></div>
                    <button class="maturitka-single-flashcard-flip-btn"><?php _e('Skryť odpoveď', 'maturitka-flashcards'); ?></button>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Render stats bar (compact)
     */
    private static function render_stats_bar($user_id) {
        $stats = Maturitka_Flashcards_Spaced_Repetition::get_study_stats($user_id);

        ob_start();
        ?>
        <div class="maturitka-stats-bar-items">
            <div class="maturitka-stats-bar-item">
                <span class="value"><?php echo esc_html($stats['due_today']); ?></span>
                <span class="label"><?php _e('Na opakovanie', 'maturitka-flashcards'); ?></span>
            </div>
            <div class="maturitka-stats-bar-item">
                <span class="value"><?php echo esc_html($stats['reviewed_cards']); ?> / <?php echo esc_html($stats['total_cards']); ?></span>
                <span class="label"><?php _e('Precvičené', 'maturitka-flashcards'); ?></span>
            </div>
            <div class="maturitka-stats-bar-item">
                <span class="value"><?php echo esc_html(number_format($stats['accuracy'], 1)); ?>%</span>
                <span class="label"><?php _e('Úspešnosť', 'maturitka-flashcards'); ?></span>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Render stats grid (detailed)
     */
    private static function render_stats_grid($stats) {
        ob_start();
        ?>
        <div class="maturitka-stats-grid">
            <div class="maturitka-stat-card">
                <div class="maturitka-stat-value"><?php echo esc_html($stats['total_cards']); ?></div>
                <div class="maturitka-stat-label"><?php _e('Celkom kartičiek', 'maturitka-flashcards'); ?></div>
            </div>
            <div class="maturitka-stat-card">
                <div class="maturitka-stat-value"><?php echo esc_html($stats['reviewed_cards']); ?></div>
                <div class="maturitka-stat-label"><?php _e('Precvičené', 'maturitka-flashcards'); ?></div>
            </div>
            <div class="maturitka-stat-card">
                <div class="maturitka-stat-value"><?php echo esc_html($stats['due_today']); ?></div>
                <div class="maturitka-stat-label"><?php _e('Na opakovanie dnes', 'maturitka-flashcards'); ?></div>
            </div>
            <div class="maturitka-stat-card">
                <div class="maturitka-stat-value"><?php echo esc_html($stats['mastered_cards']); ?></div>
                <div class="maturitka-stat-label"><?php _e('Zvládnuté', 'maturitka-flashcards'); ?></div>
            </div>
            <div class="maturitka-stat-card">
                <div class="maturitka-stat-value"><?php echo esc_html($stats['total_reviews']); ?></div>
                <div class="maturitka-stat-label"><?php _e('Celkom opakovaní', 'maturitka-flashcards'); ?></div>
            </div>
            <div class="maturitka-stat-card">
                <div class="maturitka-stat-value"><?php echo esc_html(number_format($stats['accuracy'], 1)); ?>%</div>
                <div class="maturitka-stat-label"><?php _e('Úspešnosť', 'maturitka-flashcards'); ?></div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}

// Initialize
Maturitka_Flashcards_Shortcodes::init();
