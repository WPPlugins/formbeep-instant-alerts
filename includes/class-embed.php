<?php
/**
 * FormBeep Embed Script Injection
 *
 * Handles injecting the FormBeep embed script into the frontend.
 *
 * @package FormBeep
 * @since 1.0.0
 */

// Prevent direct file access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * FormBeep Embed Class
 */
class FormBeep_Embed {

    /**
     * Single instance of the class
     *
     * @var FormBeep_Embed
     */
    private static $instance = null;

    /**
     * Embed script URL
     *
     * @var string
     */
    const EMBED_SCRIPT_URL = 'https://api.formbeep.com/v1/s/formbeep.js';

    /**
     * API key validation pattern (must match admin class)
     *
     * @var string
     */
    const API_KEY_PATTERN = '/^fbp_[a-zA-Z0-9]{28}$/';

    /**
     * Validated API key stored for use in the script_loader_tag filter
     *
     * @var string
     */
    private $api_key = '';

    /**
     * Get single instance of the class
     *
     * @return FormBeep_Embed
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
        add_action('wp_enqueue_scripts', array($this, 'enqueue_embed_script'));
    }

    /**
     * Enqueue the FormBeep embed script
     */
    public function enqueue_embed_script() {
        $api_key = get_option('formbeep_api_key', '');

        if (empty($api_key)) {
            return;
        }

        if (!preg_match(self::API_KEY_PATTERN, $api_key)) {
            return;
        }

        $this->api_key = $api_key;

        wp_enqueue_script(
            'formbeep-embed',
            self::EMBED_SCRIPT_URL,
            array(),
            FORMBEEP_VERSION,
            false // load in <head>
        );

        add_filter('script_loader_tag', array($this, 'add_script_attributes'), 10, 2);
    }

    /**
     * Add data-api-key and async attributes to the FormBeep script tag
     *
     * @param string $tag    The full <script> HTML tag.
     * @param string $handle The registered script handle.
     * @return string
     */
    public function add_script_attributes($tag, $handle) {
        if ('formbeep-embed' !== $handle) {
            return $tag;
        }

        return str_replace(
            '<script ',
            '<script data-api-key="' . esc_attr($this->api_key) . '" async ',
            $tag
        );
    }
}
