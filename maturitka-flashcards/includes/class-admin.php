<?php
/**
 * Admin Interface for Flashcards
 */

if (!defined('ABSPATH')) {
    exit;
}

class Maturitka_Flashcards_Admin {

    /**
     * Initialize
     */
    public static function init() {
        add_action('admin_menu', array(__CLASS__, 'add_admin_menu'));
        add_filter('manage_maturitka_flashcard_posts_columns', array(__CLASS__, 'add_custom_columns'));
        add_action('manage_maturitka_flashcard_posts_custom_column', array(__CLASS__, 'render_custom_columns'), 10, 2);
    }

    /**
     * Add admin menu
     */
    public static function add_admin_menu() {
        add_submenu_page(
            'edit.php?post_type=maturitka_flashcard',
            __('Nápoveda a shortcodes', 'maturitka-flashcards'),
            __('Nápoveda', 'maturitka-flashcards'),
            'manage_options',
            'maturitka-flashcards-help',
            array(__CLASS__, 'render_help_page')
        );

        add_submenu_page(
            'edit.php?post_type=maturitka_flashcard',
            __('Štatistiky', 'maturitka-flashcards'),
            __('Štatistiky', 'maturitka-flashcards'),
            'manage_options',
            'maturitka-flashcards-stats',
            array(__CLASS__, 'render_stats_page')
        );
    }

    /**
     * Add custom columns to flashcards list
     */
    public static function add_custom_columns($columns) {
        $new_columns = array();
        $new_columns['cb'] = $columns['cb'];
        $new_columns['title'] = $columns['title'];
        $new_columns['question'] = __('Otázka', 'maturitka-flashcards');
        $new_columns['answer'] = __('Odpoveď', 'maturitka-flashcards');
        $new_columns['taxonomy-flashcard_category'] = __('Kategória', 'maturitka-flashcards');
        $new_columns['taxonomy-flashcard_subject'] = __('Predmet', 'maturitka-flashcards');
        $new_columns['enabled'] = __('Aktívna', 'maturitka-flashcards');
        $new_columns['order'] = __('Poradie', 'maturitka-flashcards');
        $new_columns['date'] = $columns['date'];

        return $new_columns;
    }

    /**
     * Render custom columns
     */
    public static function render_custom_columns($column, $post_id) {
        switch ($column) {
            case 'question':
                $question = get_post_meta($post_id, '_flashcard_question', true);
                echo wp_trim_words(wp_strip_all_tags($question), 10, '...');
                break;

            case 'answer':
                $answer = get_post_meta($post_id, '_flashcard_answer', true);
                echo wp_trim_words(wp_strip_all_tags($answer), 10, '...');
                break;

            case 'enabled':
                $enabled = get_post_meta($post_id, '_flashcard_enabled', true);
                if ($enabled === '1' || $enabled === '') {
                    echo '<span style="color: green;">✓</span>';
                } else {
                    echo '<span style="color: red;">✗</span>';
                }
                break;

            case 'order':
                $order = get_post_meta($post_id, '_flashcard_order', true);
                echo esc_html($order ?: '0');
                break;
        }
    }

    /**
     * Render help page
     */
    public static function render_help_page() {
        ?>
        <div class="wrap">
            <h1><?php _e('Maturitka Flashcards - Nápoveda a shortcodes', 'maturitka-flashcards'); ?></h1>

            <div class="card" style="max-width: 900px;">
                <h2><?php _e('Ako používať plugin', 'maturitka-flashcards'); ?></h2>
                <p><?php _e('Tento plugin vám umožňuje vytvárať flashcards (kartičky) s inteligentným opakovaním pomocou algoritmu Spaced Repetition (SM-2).', 'maturitka-flashcards'); ?></p>
            </div>

            <div class="card" style="max-width: 900px;">
                <h2><?php _e('Shortcodes', 'maturitka-flashcards'); ?></h2>

                <h3>1. Hlavné rozhranie flashcards</h3>
                <p><?php _e('Zobrazí interaktívne kartičky s možnosťou opakovania:', 'maturitka-flashcards'); ?></p>
                <pre><code>[maturitka_flashcards]</code></pre>

                <p><?php _e('S parametrami:', 'maturitka-flashcards'); ?></p>
                <pre><code>[maturitka_flashcards category="5" subject="10" limit="20" show_stats="yes"]</code></pre>

                <table class="widefat">
                    <thead>
                        <tr>
                            <th><?php _e('Parameter', 'maturitka-flashcards'); ?></th>
                            <th><?php _e('Popis', 'maturitka-flashcards'); ?></th>
                            <th><?php _e('Predvolené', 'maturitka-flashcards'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>category</code></td>
                            <td><?php _e('ID kategórie kartičiek', 'maturitka-flashcards'); ?></td>
                            <td><?php _e('všetky', 'maturitka-flashcards'); ?></td>
                        </tr>
                        <tr>
                            <td><code>subject</code></td>
                            <td><?php _e('ID predmetu', 'maturitka-flashcards'); ?></td>
                            <td><?php _e('všetky', 'maturitka-flashcards'); ?></td>
                        </tr>
                        <tr>
                            <td><code>limit</code></td>
                            <td><?php _e('Maximálny počet kartičiek na relácii', 'maturitka-flashcards'); ?></td>
                            <td>20</td>
                        </tr>
                        <tr>
                            <td><code>show_stats</code></td>
                            <td><?php _e('Zobraziť štatistiky (yes/no)', 'maturitka-flashcards'); ?></td>
                            <td>yes</td>
                        </tr>
                    </tbody>
                </table>

                <h3>2. Štatistiky používateľa</h3>
                <p><?php _e('Zobrazí prehľad pokroku používateľa:', 'maturitka-flashcards'); ?></p>
                <pre><code>[maturitka_flashcards_stats]</code></pre>

                <h3>3. Samostatná kartička</h3>
                <p><?php _e('Zobrazí jednu konkrétnu kartičku (bez spaced repetition):', 'maturitka-flashcards'); ?></p>
                <pre><code>[maturitka_single_flashcard id="123"]</code></pre>
            </div>

            <div class="card" style="max-width: 900px;">
                <h2><?php _e('Ako nájsť ID kategórie alebo predmetu?', 'maturitka-flashcards'); ?></h2>
                <ol>
                    <li><?php _e('Prejdite na Flashcards → Kategórie (alebo Predmety)', 'maturitka-flashcards'); ?></li>
                    <li><?php _e('Najaďte myšou na názov kategórie/predmetu', 'maturitka-flashcards'); ?></li>
                    <li><?php _e('V spodnej lište prehliadača uvidíte URL s parametrom "tag_ID=X" - to X je ID', 'maturitka-flashcards'); ?></li>
                </ol>
            </div>

            <div class="card" style="max-width: 900px;">
                <h2><?php _e('Ako funguje inteligentné opakovanie?', 'maturitka-flashcards'); ?></h2>
                <p><?php _e('Plugin používa algoritmus SuperMemo 2 (SM-2):', 'maturitka-flashcards'); ?></p>
                <ul>
                    <li><strong><?php _e('Ľahké:', 'maturitka-flashcards'); ?></strong> <?php _e('Kartičku zopakovať o dlhší čas (vedel som okamžite)', 'maturitka-flashcards'); ?></li>
                    <li><strong><?php _e('OK:', 'maturitka-flashcards'); ?></strong> <?php _e('Štandardný interval (vedel som po premýšľaní)', 'maturitka-flashcards'); ?></li>
                    <li><strong><?php _e('Ťažké:', 'maturitka-flashcards'); ?></strong> <?php _e('Kratší interval (vedel som s námahou)', 'maturitka-flashcards'); ?></li>
                    <li><strong><?php _e('Nevedel/Nesprávne:', 'maturitka-flashcards'); ?></strong> <?php _e('Resetovať pokrok, opakovať čoskoro', 'maturitka-flashcards'); ?></li>
                </ul>
                <p><?php _e('Čím častejšie označíte kartičku ako "Ľahké", tým dlhší bude interval medzi opakovaním.', 'maturitka-flashcards'); ?></p>
            </div>

            <div class="card" style="max-width: 900px;">
                <h2><?php _e('Príklad použitia', 'maturitka-flashcards'); ?></h2>
                <p><?php _e('Vytvorte stránku "Slovenský jazyk - kartičky" a vložte:', 'maturitka-flashcards'); ?></p>
                <pre><code>&lt;h2&gt;Precvič si slovenčinu&lt;/h2&gt;
[maturitka_flashcards subject="2" limit="30"]

&lt;h2&gt;Tvoj pokrok&lt;/h2&gt;
[maturitka_flashcards_stats]</code></pre>
            </div>
        </div>
        <?php
    }

    /**
     * Render stats page
     */
    public static function render_stats_page() {
        global $wpdb;
        $table_name = Maturitka_Flashcards_Database::get_table_name();

        // Overall statistics
        $total_flashcards = wp_count_posts('maturitka_flashcard')->publish;
        $total_users = $wpdb->get_var("SELECT COUNT(DISTINCT user_id) FROM $table_name");
        $total_reviews = $wpdb->get_var("SELECT SUM(total_reviews) FROM $table_name");

        // Most active users
        $active_users = $wpdb->get_results("
            SELECT u.display_name, SUM(p.total_reviews) as reviews, COUNT(DISTINCT p.flashcard_id) as cards_studied
            FROM $table_name p
            JOIN {$wpdb->users} u ON p.user_id = u.ID
            GROUP BY p.user_id
            ORDER BY reviews DESC
            LIMIT 10
        ");

        ?>
        <div class="wrap">
            <h1><?php _e('Štatistiky Flashcards', 'maturitka-flashcards'); ?></h1>

            <div class="card" style="max-width: 900px;">
                <h2><?php _e('Celkový přehľad', 'maturitka-flashcards'); ?></h2>
                <table class="widefat">
                    <tr>
                        <td><strong><?php _e('Celkom kartičiek:', 'maturitka-flashcards'); ?></strong></td>
                        <td><?php echo esc_html($total_flashcards); ?></td>
                    </tr>
                    <tr>
                        <td><strong><?php _e('Aktívnych používateľov:', 'maturitka-flashcards'); ?></strong></td>
                        <td><?php echo esc_html($total_users); ?></td>
                    </tr>
                    <tr>
                        <td><strong><?php _e('Celkom opakovaní:', 'maturitka-flashcards'); ?></strong></td>
                        <td><?php echo esc_html($total_reviews); ?></td>
                    </tr>
                </table>
            </div>

            <?php if ($active_users) : ?>
            <div class="card" style="max-width: 900px;">
                <h2><?php _e('Najaktívnejší používatelia', 'maturitka-flashcards'); ?></h2>
                <table class="widefat striped">
                    <thead>
                        <tr>
                            <th><?php _e('Používateľ', 'maturitka-flashcards'); ?></th>
                            <th><?php _e('Celkom opakovaní', 'maturitka-flashcards'); ?></th>
                            <th><?php _e('Študovaných kartičiek', 'maturitka-flashcards'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($active_users as $user) : ?>
                        <tr>
                            <td><?php echo esc_html($user->display_name); ?></td>
                            <td><?php echo esc_html($user->reviews); ?></td>
                            <td><?php echo esc_html($user->cards_studied); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
        <?php
    }
}

// Initialize
Maturitka_Flashcards_Admin::init();
