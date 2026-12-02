<?php
/**
 * FormBeep Admin Settings
 *
 * Handles the WordPress admin settings page for FormBeep configuration.
 *
 * @package FormBeep
 * @since 1.0.0
 */

// Prevent direct file access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * FormBeep Admin Class
 */
class FormBeep_Admin {

    /**
     * Single instance of the class
     *
     * @var FormBeep_Admin
     */
    private static $instance = null;

    /**
     * Option name for storing API key
     *
     * @var string
     */
    const OPTION_NAME = 'formbeep_api_key';

    /**
     * API key validation pattern
     *
     * @var string
     */
    const API_KEY_PATTERN = '/^fbp_[a-zA-Z0-9]{28}$/';

    /**
     * Get single instance of the class
     *
     * @return FormBeep_Admin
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
        add_action('admin_menu', array($this, 'add_settings_page'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
        add_action('wp_ajax_formbeep_get_stats', array($this, 'ajax_get_stats'));
        add_filter('plugin_action_links_' . FORMBEEP_PLUGIN_BASENAME, array($this, 'add_action_links'));
    }

    /**
     * Add "Configure" link on the Plugins page
     *
     * @param array $links Existing action links
     * @return array
     */
    public function add_action_links($links) {
        $configure_link = '<a href="' . esc_url(admin_url('options-general.php?page=formbeep-instant-alerts')) . '">'
            . esc_html__('Configure', 'formbeep-instant-alerts') . '</a>';
        array_unshift($links, $configure_link);
        return $links;
    }

    /**
     * Add settings page to WordPress admin menu
     */
    public function add_settings_page() {
        add_options_page(
            esc_html__('FormBeep Settings', 'formbeep-instant-alerts'),
            esc_html__('FormBeep', 'formbeep-instant-alerts'),
            'manage_options',
            'formbeep-instant-alerts',
            array($this, 'render_settings_page')
        );
    }

    /**
     * Register plugin settings
     */
    public function register_settings() {
        register_setting(
            'formbeep_settings',
            self::OPTION_NAME,
            array(
                'type'              => 'string',
                'sanitize_callback' => array($this, 'sanitize_api_key'),
                'default'           => '',
            )
        );

        add_settings_section(
            'formbeep_main_section',
            esc_html__('API Configuration', 'formbeep-instant-alerts'),
            array($this, 'render_section_description'),
            'formbeep-instant-alerts'
        );

        add_settings_field(
            'formbeep_api_key_field',
            esc_html__('API Key', 'formbeep-instant-alerts'),
            array($this, 'render_api_key_field'),
            'formbeep-instant-alerts',
            'formbeep_main_section'
        );
    }

    /**
     * Sanitize and validate API key
     *
     * @param string $value The API key value to sanitize
     * @return string Sanitized API key or empty string if invalid
     */
    public function sanitize_api_key($value) {
        $value = sanitize_text_field($value);

        if (empty($value)) {
            return '';
        }

        if (!preg_match(self::API_KEY_PATTERN, $value)) {
            add_settings_error(
                self::OPTION_NAME,
                'formbeep_invalid_api_key',
                esc_html__('Invalid API key format. API key must start with "fbp_" followed by 28 alphanumeric characters.', 'formbeep-instant-alerts'),
                'error'
            );
            return get_option(self::OPTION_NAME, '');
        }

        return $value;
    }

    /**
     * Render settings section description
     */
    public function render_section_description() {
        echo '<p>' . esc_html__('Enter your FormBeep API key to start receiving WhatsApp notifications for form submissions.', 'formbeep-instant-alerts') . '</p>';
    }

    /**
     * Render API key input field
     */
    public function render_api_key_field() {
        $api_key = get_option(self::OPTION_NAME, '');
        $is_configured = !empty($api_key) && preg_match(self::API_KEY_PATTERN, $api_key);
        ?>
        <input
            type="text"
            id="formbeep_api_key"
            name="<?php echo esc_attr(self::OPTION_NAME); ?>"
            value="<?php echo esc_attr($api_key); ?>"
            class="regular-text formbeep-api-key-input"
            placeholder="fbp_xxxxxxxxxxxxxxxxxxxxxxxxxx"
            pattern="fbp_[a-zA-Z0-9]{28}"
            maxlength="32"
        />
        <span class="formbeep-status-badge <?php echo $is_configured ? 'configured' : 'not-configured'; ?>">
            <?php echo esc_html($is_configured ? '✅ Configured' : '⚠️ Not Configured'); ?>
        </span>
        <p class="description">
            <?php
            echo wp_kses_post(sprintf(
                /* translators: %s: URL to the FormBeep app dashboard */
                __('Get your API key from <a href="%s" target="_blank" rel="noopener noreferrer">app.formbeep.com</a>', 'formbeep-instant-alerts'),
                esc_url('https://app.formbeep.com')
            ));
            ?>
        </p>
        <?php
    }

    /**
     * Render the settings page
     */
    public function render_settings_page() {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'formbeep-instant-alerts'));
        }

        $api_key = get_option(self::OPTION_NAME, '');
        $is_configured = !empty($api_key) && preg_match(self::API_KEY_PATTERN, $api_key);
        ?>
        <div class="wrap formbeep-settings">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

            <?php settings_errors(); ?>

            <div class="formbeep-settings-container">
                <div class="formbeep-main-content">

                    <?php if ($is_configured): ?>
                        <div class="formbeep-stats-card">
                            <div class="formbeep-stats-header">
                                <h3><?php esc_html_e('Monthly Usage', 'formbeep-instant-alerts'); ?></h3>
                                <a href="https://app.formbeep.com/billing.html" target="_blank" rel="noopener noreferrer" class="formbeep-upgrade-btn">
                                    ⚡ <?php esc_html_e('Upgrade', 'formbeep-instant-alerts'); ?>
                                </a>
                            </div>

                            <p class="formbeep-stats-loading"><?php esc_html_e('Loading stats...', 'formbeep-instant-alerts'); ?></p>
                            <p class="formbeep-stats-error" style="display:none;"></p>

                            <div class="formbeep-stats-content" style="display:none;">
                                <div class="formbeep-metrics-grid">
                                    <div class="formbeep-metric">
                                        <span class="formbeep-metric-value" id="formbeep-messages-sent">-</span>
                                        <span class="formbeep-metric-label"><?php esc_html_e('Sent', 'formbeep-instant-alerts'); ?></span>
                                    </div>
                                    <div class="formbeep-metric">
                                        <span class="formbeep-metric-value" id="formbeep-messages-remaining">-</span>
                                        <span class="formbeep-metric-label"><?php esc_html_e('Remaining', 'formbeep-instant-alerts'); ?></span>
                                    </div>
                                    <div class="formbeep-metric">
                                        <span class="formbeep-metric-value formbeep-metric-date" id="formbeep-reset-date">-</span>
                                        <span class="formbeep-metric-label"><?php esc_html_e('Resets on', 'formbeep-instant-alerts'); ?></span>
                                    </div>
                                </div>

                                <div class="formbeep-progress-wrap">
                                    <div class="formbeep-progress-bar">
                                        <div class="formbeep-progress-fill" id="formbeep-progress-fill"></div>
                                    </div>
                                    <span class="formbeep-progress-label" id="formbeep-progress-label"></span>
                                </div>

                                <div class="formbeep-notif-warning notice notice-warning inline" style="display:none;">
                                    <p>
                                        ⚠️ <strong><?php esc_html_e('Notifications are turned off.', 'formbeep-instant-alerts'); ?></strong>
                                        <a href="https://app.formbeep.com/home" target="_blank" rel="noopener noreferrer">
                                            <?php esc_html_e('Turn on in dashboard →', 'formbeep-instant-alerts'); ?>
                                        </a>
                                    </p>
                                </div>

                                <div class="formbeep-limit-warning notice notice-error inline" style="display:none;">
                                    <p>
                                        🚫 <strong><?php esc_html_e('Monthly limit reached.', 'formbeep-instant-alerts'); ?></strong>
                                        <a href="https://app.formbeep.com/billing.html" target="_blank" rel="noopener noreferrer">
                                            <?php esc_html_e('Upgrade for more messages →', 'formbeep-instant-alerts'); ?>
                                        </a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="options.php">
                        <?php
                        settings_fields('formbeep_settings');
                        do_settings_sections('formbeep-instant-alerts');
                        submit_button(esc_html__('Save Settings', 'formbeep-instant-alerts'));
                        ?>
                    </form>

                    <div class="formbeep-setup-instructions">
                        <h2><?php esc_html_e('Setup Instructions', 'formbeep-instant-alerts'); ?></h2>
                        <ol>
                            <li>
                                <strong><?php esc_html_e('Sign up for FormBeep', 'formbeep-instant-alerts'); ?></strong><br>
                                <?php
                                echo wp_kses_post(sprintf(
                                    /* translators: %s: URL to formbeep.com */
                                    __('Create an account at <a href="%s" target="_blank" rel="noopener noreferrer">formbeep.com</a>', 'formbeep-instant-alerts'),
                                    esc_url('https://formbeep.com')
                                ));
                                ?>
                            </li>
                            <li>
                                <strong><?php esc_html_e('Verify your WhatsApp number', 'formbeep-instant-alerts'); ?></strong><br>
                                <?php esc_html_e('Follow the QR code verification process to connect your WhatsApp account.', 'formbeep-instant-alerts'); ?>
                            </li>
                            <li>
                                <strong><?php esc_html_e('Add your WordPress domain', 'formbeep-instant-alerts'); ?></strong><br>
                                <?php
                                echo wp_kses_post(sprintf(
                                    /* translators: %s: the current site's domain name */
                                    __('Add <code>%s</code> to your Allowed Domains in the FormBeep dashboard.', 'formbeep-instant-alerts'),
                                    esc_html(wp_parse_url(home_url(), PHP_URL_HOST))
                                ));
                                ?>
                            </li>
                            <li>
                                <strong><?php esc_html_e('Copy your API key', 'formbeep-instant-alerts'); ?></strong><br>
                                <?php esc_html_e('Find your API key in the FormBeep dashboard and paste it above.', 'formbeep-instant-alerts'); ?>
                            </li>
                            <li>
                                <strong><?php esc_html_e('Test it out', 'formbeep-instant-alerts'); ?></strong><br>
                                <?php esc_html_e('Submit any form on your site to receive your first WhatsApp notification!', 'formbeep-instant-alerts'); ?>
                            </li>
                        </ol>
                    </div>

                    <div class="formbeep-compatibility">
                        <h3><?php esc_html_e('Works With All Form Builders', 'formbeep-instant-alerts'); ?></h3>
                        <p><?php esc_html_e('FormBeep automatically detects and monitors all forms on your WordPress site, including:', 'formbeep-instant-alerts'); ?></p>
                        <ul>
                            <li>Contact Form 7</li>
                            <li>WPForms</li>
                            <li>Gravity Forms</li>
                            <li>Ninja Forms</li>
                            <li>Formidable Forms</li>
                            <li>Elementor Forms</li>
                            <li>Gutenberg Form Blocks</li>
                            <li>Custom HTML forms</li>
                        </ul>
                    </div>
                </div>

                <div class="formbeep-sidebar">
                    <div class="formbeep-card">
                        <h3><?php esc_html_e('📚 Documentation', 'formbeep-instant-alerts'); ?></h3>
                        <p><?php esc_html_e('Learn more about FormBeep features and configuration.', 'formbeep-instant-alerts'); ?></p>
                        <a href="https://docs.formbeep.com/site-builders/wordpress/" target="_blank" rel="noopener noreferrer" class="button button-secondary">
                            <?php esc_html_e('View Documentation', 'formbeep-instant-alerts'); ?>
                        </a>
                    </div>

                    <div class="formbeep-card">
                        <h3><?php esc_html_e('💬 Need Help?', 'formbeep-instant-alerts'); ?></h3>
                        <p><?php esc_html_e('Get support from our team.', 'formbeep-instant-alerts'); ?></p>
                        <a href="mailto:hello@formbeep.com" class="button button-secondary">
                            <?php esc_html_e('Contact Support', 'formbeep-instant-alerts'); ?>
                        </a>
                    </div>

                    <div class="formbeep-card">
                        <h3><?php esc_html_e('⚡ Quick Tip', 'formbeep-instant-alerts'); ?></h3>
                        <p><?php esc_html_e('To exclude a specific form from monitoring, add the attribute:', 'formbeep-instant-alerts'); ?></p>
                        <code>data-formbeep-ignore</code>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    /**
     * Enqueue admin assets (CSS + JS)
     *
     * @param string $hook Current admin page hook
     */
    public function enqueue_admin_assets($hook) {
        if ('settings_page_formbeep-instant-alerts' !== $hook) {
            return;
        }

        wp_enqueue_style(
            'formbeep-admin',
            FORMBEEP_PLUGIN_URL . 'assets/admin.css',
            array(),
            FORMBEEP_VERSION
        );

        $api_key = get_option(self::OPTION_NAME, '');
        $is_configured = !empty($api_key) && preg_match(self::API_KEY_PATTERN, $api_key);

        if ($is_configured) {
            wp_enqueue_script(
                'formbeep-admin',
                FORMBEEP_PLUGIN_URL . 'assets/admin.js',
                array('jquery'),
                FORMBEEP_VERSION,
                true
            );

            wp_localize_script('formbeep-admin', 'formbeepAdmin', array(
                'ajaxUrl'      => admin_url('admin-ajax.php'),
                'nonce'        => wp_create_nonce('formbeep_stats'),
                'apiKey'       => $api_key,
                'dashboardUrl' => 'https://app.formbeep.com',
            ));
        }
    }

    /**
     * AJAX handler: fetch usage stats from FormBeep API
     */
    public function ajax_get_stats() {
        check_ajax_referer('formbeep_stats', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission denied');
        }

        $api_key = get_option(self::OPTION_NAME, '');
        if (empty($api_key)) {
            wp_send_json_error('API key not configured');
        }

        $response = wp_remote_get(
            'https://api.formbeep.com/v1/user/stats/' . rawurlencode($api_key),
            array('timeout' => 10)
        );

        if (is_wp_error($response)) {
            wp_send_json_error('Unable to fetch stats');
        }

        $body = json_decode(wp_remote_retrieve_body($response), true);

        if (isset($body['success']) && $body['success'] === true
            && isset($body['messagesRemaining'])
        ) {
            wp_send_json_success(array(
                'messagesThisMonth'    => (int) ($body['messagesThisMonth'] ?? 0),
                'messagesRemaining'    => (int) $body['messagesRemaining'],
                'messagesPerMonth'     => (int) ($body['messagesPerMonth'] ?? 50),
                'nextResetAt'          => isset($body['nextResetAt']) ? (int) $body['nextResetAt'] : null,
                'notificationsEnabled' => (bool) ($body['notificationsEnabled'] ?? true),
            ));
        } else {
            wp_send_json_error('Invalid response from API');
        }
    }
}
