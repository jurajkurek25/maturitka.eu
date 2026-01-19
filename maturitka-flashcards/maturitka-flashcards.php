<?php
/**
 * Plugin Name: Maturitka Flashcards
 * Plugin URI: https://maturitka.eu
 * Description: Inteligentné kartičky s algoritmom opakovania pre prípravu na maturitu. Obsahuje spaced repetition (SM-2), shortcodes a kompletný frontend.
 * Version: 1.0.0
 * Author: Maturitka
 * Author URI: https://maturitka.eu
 * License: GPL v2 or later
 * Text Domain: maturitka-flashcards
 * Domain Path: /languages
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('MATURITKA_FLASHCARDS_VERSION', '1.0.0');
define('MATURITKA_FLASHCARDS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('MATURITKA_FLASHCARDS_PLUGIN_URL', plugin_dir_url(__FILE__));
define('MATURITKA_FLASHCARDS_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Main Maturitka Flashcards Class
 */
class Maturitka_Flashcards {

    /**
     * Instance of this class
     */
    private static $instance = null;

    /**
     * Get instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        $this->includes();
        $this->init_hooks();
    }

    /**
     * Include required files
     */
    private function includes() {
        require_once MATURITKA_FLASHCARDS_PLUGIN_DIR . 'includes/class-custom-post-type.php';
        require_once MATURITKA_FLASHCARDS_PLUGIN_DIR . 'includes/class-database.php';
        require_once MATURITKA_FLASHCARDS_PLUGIN_DIR . 'includes/class-spaced-repetition.php';
        require_once MATURITKA_FLASHCARDS_PLUGIN_DIR . 'includes/class-shortcodes.php';
        require_once MATURITKA_FLASHCARDS_PLUGIN_DIR . 'includes/class-ajax-handlers.php';
        require_once MATURITKA_FLASHCARDS_PLUGIN_DIR . 'includes/class-admin.php';
    }

    /**
     * Initialize hooks
     */
    private function init_hooks() {
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));

        add_action('plugins_loaded', array($this, 'load_textdomain'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
    }

    /**
     * Plugin activation
     */
    public function activate() {
        // Create database tables
        Maturitka_Flashcards_Database::create_tables();

        // Register custom post type
        Maturitka_Flashcards_CPT::register_post_type();

        // Flush rewrite rules
        flush_rewrite_rules();
    }

    /**
     * Plugin deactivation
     */
    public function deactivate() {
        flush_rewrite_rules();
    }

    /**
     * Load plugin textdomain
     */
    public function load_textdomain() {
        load_plugin_textdomain('maturitka-flashcards', false, dirname(MATURITKA_FLASHCARDS_PLUGIN_BASENAME) . '/languages');
    }

    /**
     * Enqueue frontend assets
     */
    public function enqueue_frontend_assets() {
        // CSS
        wp_enqueue_style(
            'maturitka-flashcards',
            MATURITKA_FLASHCARDS_PLUGIN_URL . 'assets/css/flashcards.css',
            array(),
            MATURITKA_FLASHCARDS_VERSION
        );

        // JavaScript
        wp_enqueue_script(
            'maturitka-flashcards',
            MATURITKA_FLASHCARDS_PLUGIN_URL . 'assets/js/flashcards.js',
            array('jquery'),
            MATURITKA_FLASHCARDS_VERSION,
            true
        );

        // Localize script
        wp_localize_script('maturitka-flashcards', 'maturitkaFlashcards', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('maturitka_flashcards_nonce'),
            'strings' => array(
                'loading' => __('Načítava sa...', 'maturitka-flashcards'),
                'error' => __('Nastala chyba. Skúste to prosím znova.', 'maturitka-flashcards'),
                'easy' => __('Ľahké', 'maturitka-flashcards'),
                'good' => __('OK', 'maturitka-flashcards'),
                'hard' => __('Ťažké', 'maturitka-flashcards'),
                'showAnswer' => __('Zobraziť odpoveď', 'maturitka-flashcards'),
                'nextCard' => __('Ďalšia kartička', 'maturitka-flashcards'),
                'completed' => __('Dokončené! Výborne.', 'maturitka-flashcards'),
                'noCards' => __('Žiadne kartičky na opakovanie.', 'maturitka-flashcards'),
            )
        ));
    }

    /**
     * Enqueue admin assets
     */
    public function enqueue_admin_assets($hook) {
        // Only load on flashcard edit screens
        if ('post.php' !== $hook && 'post-new.php' !== $hook) {
            return;
        }

        global $post_type;
        if ('maturitka_flashcard' !== $post_type) {
            return;
        }

        wp_enqueue_style(
            'maturitka-flashcards-admin',
            MATURITKA_FLASHCARDS_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            MATURITKA_FLASHCARDS_VERSION
        );

        wp_enqueue_script(
            'maturitka-flashcards-admin',
            MATURITKA_FLASHCARDS_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery'),
            MATURITKA_FLASHCARDS_VERSION,
            true
        );
    }
}

/**
 * Initialize the plugin
 */
function maturitka_flashcards_init() {
    return Maturitka_Flashcards::get_instance();
}

// Start the plugin
maturitka_flashcards_init();
