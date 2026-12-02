<?php
/**
 * Plugin Name: FormBeep — Instant Form Alerts to Your Phone
 * Plugin URI: https://formbeep.com/integrations/wordpress/
 * Description: Get instant WhatsApp notifications when someone submits a form on your WordPress site. Works with Contact Form 7, WPForms, Gravity Forms, and any HTML form.
 * Version: 1.0.0
 * Author: FormBeep
 * Author URI: https://formbeep.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: formbeep-instant-alerts
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 7.4
 */

// Prevent direct file access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('FORMBEEP_VERSION', '1.0.0');
define('FORMBEEP_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('FORMBEEP_PLUGIN_URL', plugin_dir_url(__FILE__));
define('FORMBEEP_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Main FormBeep Plugin Class
 */
class FormBeep_Plugin {

    /**
     * Single instance of the class
     *
     * @var FormBeep_Plugin
     */
    private static $instance = null;

    /**
     * Admin instance
     *
     * @var FormBeep_Admin
     */
    public $admin;

    /**
     * Embed instance
     *
     * @var FormBeep_Embed
     */
    public $embed;

    /**
     * Get single instance of the class
     *
     * @return FormBeep_Plugin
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
        $this->init();
    }

    /**
     * Include required files
     */
    private function includes() {
        require_once FORMBEEP_PLUGIN_DIR . 'includes/class-admin.php';
        require_once FORMBEEP_PLUGIN_DIR . 'includes/class-embed.php';
    }

    /**
     * Initialize plugin components
     */
    private function init() {
        // Initialize admin interface (only in admin area)
        if (is_admin()) {
            $this->admin = FormBeep_Admin::get_instance();
        }

        // Initialize embed script injection (frontend only)
        if (!is_admin()) {
            $this->embed = FormBeep_Embed::get_instance();
        }
    }
}

/**
 * Initialize the plugin
 */
function formbeep_init() {
    return FormBeep_Plugin::get_instance();
}

// Start the plugin
add_action('plugins_loaded', 'formbeep_init');

/**
 * Activation hook
 * No database tables needed - just using WordPress options
 */
function formbeep_activate() {
    // Nothing to do on activation
    // Options will be created when user saves settings
}
register_activation_hook(__FILE__, 'formbeep_activate');

/**
 * Deactivation hook
 * Preserve settings when plugin is deactivated
 */
function formbeep_deactivate() {
    // Keep the settings - user might reactivate
}
register_deactivation_hook(__FILE__, 'formbeep_deactivate');
