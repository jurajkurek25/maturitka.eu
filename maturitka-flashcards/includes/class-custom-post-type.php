<?php
/**
 * Custom Post Type for Flashcards
 */

if (!defined('ABSPATH')) {
    exit;
}

class Maturitka_Flashcards_CPT {

    /**
     * Initialize
     */
    public static function init() {
        add_action('init', array(__CLASS__, 'register_post_type'));
        add_action('init', array(__CLASS__, 'register_taxonomies'));
        add_action('add_meta_boxes', array(__CLASS__, 'add_meta_boxes'));
        add_action('save_post_maturitka_flashcard', array(__CLASS__, 'save_meta_boxes'), 10, 2);
    }

    /**
     * Register custom post type
     */
    public static function register_post_type() {
        $labels = array(
            'name'               => __('Flashcards', 'maturitka-flashcards'),
            'singular_name'      => __('Flashcard', 'maturitka-flashcards'),
            'menu_name'          => __('Flashcards', 'maturitka-flashcards'),
            'add_new'            => __('Pridať novú', 'maturitka-flashcards'),
            'add_new_item'       => __('Pridať novú kartičku', 'maturitka-flashcards'),
            'edit_item'          => __('Upraviť kartičku', 'maturitka-flashcards'),
            'new_item'           => __('Nová kartička', 'maturitka-flashcards'),
            'view_item'          => __('Zobraziť kartičku', 'maturitka-flashcards'),
            'search_items'       => __('Hľadať kartičky', 'maturitka-flashcards'),
            'not_found'          => __('Nenašli sa žiadne kartičky', 'maturitka-flashcards'),
            'not_found_in_trash' => __('V koši sa nenašli žiadne kartičky', 'maturitka-flashcards'),
        );

        $args = array(
            'labels'              => $labels,
            'public'              => false,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'menu_icon'           => 'dashicons-index-card',
            'capability_type'     => 'post',
            'hierarchical'        => false,
            'supports'            => array('title', 'thumbnail'),
            'has_archive'         => false,
            'rewrite'             => false,
            'query_var'           => false,
            'show_in_rest'        => true,
        );

        register_post_type('maturitka_flashcard', $args);
    }

    /**
     * Register taxonomies
     */
    public static function register_taxonomies() {
        // Category taxonomy
        $labels = array(
            'name'              => __('Kategórie kartičiek', 'maturitka-flashcards'),
            'singular_name'     => __('Kategória', 'maturitka-flashcards'),
            'search_items'      => __('Hľadať kategórie', 'maturitka-flashcards'),
            'all_items'         => __('Všetky kategórie', 'maturitka-flashcards'),
            'parent_item'       => __('Nadradená kategória', 'maturitka-flashcards'),
            'parent_item_colon' => __('Nadradená kategória:', 'maturitka-flashcards'),
            'edit_item'         => __('Upraviť kategóriu', 'maturitka-flashcards'),
            'update_item'       => __('Aktualizovať kategóriu', 'maturitka-flashcards'),
            'add_new_item'      => __('Pridať novú kategóriu', 'maturitka-flashcards'),
            'new_item_name'     => __('Nová kategória', 'maturitka-flashcards'),
            'menu_name'         => __('Kategórie', 'maturitka-flashcards'),
        );

        register_taxonomy('flashcard_category', 'maturitka_flashcard', array(
            'hierarchical'      => true,
            'labels'            => $labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'show_in_rest'      => true,
        ));

        // Subject taxonomy (for subjects like Slovak, Math, English, etc.)
        $subject_labels = array(
            'name'              => __('Predmety', 'maturitka-flashcards'),
            'singular_name'     => __('Predmet', 'maturitka-flashcards'),
            'search_items'      => __('Hľadať predmety', 'maturitka-flashcards'),
            'all_items'         => __('Všetky predmety', 'maturitka-flashcards'),
            'edit_item'         => __('Upraviť predmet', 'maturitka-flashcards'),
            'update_item'       => __('Aktualizovať predmet', 'maturitka-flashcards'),
            'add_new_item'      => __('Pridať nový predmet', 'maturitka-flashcards'),
            'new_item_name'     => __('Nový predmet', 'maturitka-flashcards'),
            'menu_name'         => __('Predmety', 'maturitka-flashcards'),
        );

        register_taxonomy('flashcard_subject', 'maturitka_flashcard', array(
            'hierarchical'      => false,
            'labels'            => $subject_labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'show_in_rest'      => true,
        ));

        // Difficulty level taxonomy
        $difficulty_labels = array(
            'name'              => __('Úroveň obtiažnosti', 'maturitka-flashcards'),
            'singular_name'     => __('Úroveň', 'maturitka-flashcards'),
            'search_items'      => __('Hľadať úrovne', 'maturitka-flashcards'),
            'all_items'         => __('Všetky úrovne', 'maturitka-flashcards'),
            'edit_item'         => __('Upraviť úroveň', 'maturitka-flashcards'),
            'update_item'       => __('Aktualizovať úroveň', 'maturitka-flashcards'),
            'add_new_item'      => __('Pridať novú úroveň', 'maturitka-flashcards'),
            'new_item_name'     => __('Nová úroveň', 'maturitka-flashcards'),
            'menu_name'         => __('Obtiažnosť', 'maturitka-flashcards'),
        );

        register_taxonomy('flashcard_difficulty', 'maturitka_flashcard', array(
            'hierarchical'      => false,
            'labels'            => $difficulty_labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'show_in_rest'      => true,
        ));
    }

    /**
     * Add meta boxes
     */
    public static function add_meta_boxes() {
        add_meta_box(
            'maturitka_flashcard_content',
            __('Obsah kartičky', 'maturitka-flashcards'),
            array(__CLASS__, 'render_content_meta_box'),
            'maturitka_flashcard',
            'normal',
            'high'
        );

        add_meta_box(
            'maturitka_flashcard_settings',
            __('Nastavenia', 'maturitka-flashcards'),
            array(__CLASS__, 'render_settings_meta_box'),
            'maturitka_flashcard',
            'side',
            'default'
        );
    }

    /**
     * Render content meta box
     */
    public static function render_content_meta_box($post) {
        wp_nonce_field('maturitka_flashcard_meta_box', 'maturitka_flashcard_meta_box_nonce');

        $question = get_post_meta($post->ID, '_flashcard_question', true);
        $answer = get_post_meta($post->ID, '_flashcard_answer', true);
        $hint = get_post_meta($post->ID, '_flashcard_hint', true);
        $explanation = get_post_meta($post->ID, '_flashcard_explanation', true);
        ?>
        <div class="maturitka-flashcard-fields">
            <p>
                <label for="flashcard_question"><strong><?php _e('Otázka (predná strana)', 'maturitka-flashcards'); ?></strong></label>
                <textarea id="flashcard_question" name="flashcard_question" rows="4" style="width:100%;"><?php echo esc_textarea($question); ?></textarea>
                <span class="description"><?php _e('Text, ktorý sa zobrazí na prednej strane kartičky.', 'maturitka-flashcards'); ?></span>
            </p>

            <p>
                <label for="flashcard_answer"><strong><?php _e('Odpoveď (zadná strana)', 'maturitka-flashcards'); ?></strong></label>
                <textarea id="flashcard_answer" name="flashcard_answer" rows="4" style="width:100%;"><?php echo esc_textarea($answer); ?></textarea>
                <span class="description"><?php _e('Text, ktorý sa zobrazí po otočení kartičky.', 'maturitka-flashcards'); ?></span>
            </p>

            <p>
                <label for="flashcard_hint"><strong><?php _e('Nápoveda (voliteľné)', 'maturitka-flashcards'); ?></strong></label>
                <textarea id="flashcard_hint" name="flashcard_hint" rows="2" style="width:100%;"><?php echo esc_textarea($hint); ?></textarea>
                <span class="description"><?php _e('Krátka nápoveda, ktorá sa môže zobraziť pred otočením kartičky.', 'maturitka-flashcards'); ?></span>
            </p>

            <p>
                <label for="flashcard_explanation"><strong><?php _e('Podrobné vysvetlenie (voliteľné)', 'maturitka-flashcards'); ?></strong></label>
                <textarea id="flashcard_explanation" name="flashcard_explanation" rows="4" style="width:100%;"><?php echo esc_textarea($explanation); ?></textarea>
                <span class="description"><?php _e('Rozšírené vysvetlenie alebo poznámky k odpovedi.', 'maturitka-flashcards'); ?></span>
            </p>
        </div>
        <?php
    }

    /**
     * Render settings meta box
     */
    public static function render_settings_meta_box($post) {
        $enabled = get_post_meta($post->ID, '_flashcard_enabled', true);
        $order = get_post_meta($post->ID, '_flashcard_order', true);

        $enabled = ($enabled === '') ? '1' : $enabled;
        $order = ($order === '') ? '0' : $order;
        ?>
        <div class="maturitka-flashcard-settings">
            <p>
                <label>
                    <input type="checkbox" name="flashcard_enabled" value="1" <?php checked($enabled, '1'); ?> />
                    <?php _e('Aktívna kartička', 'maturitka-flashcards'); ?>
                </label>
                <br />
                <span class="description"><?php _e('Deaktivované kartičky sa nezobrazujú študentom.', 'maturitka-flashcards'); ?></span>
            </p>

            <p>
                <label for="flashcard_order"><strong><?php _e('Poradie', 'maturitka-flashcards'); ?></strong></label>
                <input type="number" id="flashcard_order" name="flashcard_order" value="<?php echo esc_attr($order); ?>" style="width:100%;" />
                <span class="description"><?php _e('Číslo určuje poradie zobrazenia (nižšie = skôr).', 'maturitka-flashcards'); ?></span>
            </p>
        </div>
        <?php
    }

    /**
     * Save meta boxes
     */
    public static function save_meta_boxes($post_id, $post) {
        // Check if nonce is set
        if (!isset($_POST['maturitka_flashcard_meta_box_nonce'])) {
            return;
        }

        // Verify nonce
        if (!wp_verify_nonce($_POST['maturitka_flashcard_meta_box_nonce'], 'maturitka_flashcard_meta_box')) {
            return;
        }

        // Check if this is an autosave
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        // Check user permissions
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        // Save question
        if (isset($_POST['flashcard_question'])) {
            update_post_meta($post_id, '_flashcard_question', wp_kses_post($_POST['flashcard_question']));
        }

        // Save answer
        if (isset($_POST['flashcard_answer'])) {
            update_post_meta($post_id, '_flashcard_answer', wp_kses_post($_POST['flashcard_answer']));
        }

        // Save hint
        if (isset($_POST['flashcard_hint'])) {
            update_post_meta($post_id, '_flashcard_hint', wp_kses_post($_POST['flashcard_hint']));
        }

        // Save explanation
        if (isset($_POST['flashcard_explanation'])) {
            update_post_meta($post_id, '_flashcard_explanation', wp_kses_post($_POST['flashcard_explanation']));
        }

        // Save enabled status
        $enabled = isset($_POST['flashcard_enabled']) ? '1' : '0';
        update_post_meta($post_id, '_flashcard_enabled', $enabled);

        // Save order
        if (isset($_POST['flashcard_order'])) {
            update_post_meta($post_id, '_flashcard_order', intval($_POST['flashcard_order']));
        }
    }
}

// Initialize
Maturitka_Flashcards_CPT::init();
