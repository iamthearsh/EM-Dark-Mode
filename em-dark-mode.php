<?php
/**
 * Plugin Name: EM Dark Mode
 * Plugin URI: https://github.com/iamthearsh/EM-Dark-Mode
 * Description: Add a beautiful dark/light mode toggle to your WordPress site. Lightweight, customizable, and respects user preferences.
 * Version: 1.0.0
 * Author: Emrys
 * Author URI: https://github.com/iamthearsh
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: em-dark-mode
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('EM_DARK_MODE_VERSION', '1.0.0');
define('EM_DARK_MODE_PATH', plugin_dir_path(__FILE__));
define('EM_DARK_MODE_URL', plugin_dir_url(__FILE__));

/**
 * Main Plugin Class
 */
class EM_Dark_Mode {
    
    private static $instance = null;
    
    /**
     * Get singleton instance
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
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
        add_action('wp_footer', array($this, 'render_toggle_button'));
    }
    
    /**
     * Enqueue frontend CSS and JS
     */
    public function enqueue_frontend_assets() {
        wp_enqueue_style(
            'em-dark-mode',
            EM_DARK_MODE_URL . 'assets/css/dark-mode.css',
            array(),
            EM_DARK_MODE_VERSION
        );
        
        wp_enqueue_script(
            'em-dark-mode',
            EM_DARK_MODE_URL . 'assets/js/dark-mode.js',
            array(),
            EM_DARK_MODE_VERSION,
            true
        );
        
        // Pass settings to JavaScript
        wp_localize_script('em-dark-mode', 'emDarkMode', array(
            'position' => get_option('em_dark_mode_position', 'bottom-right'),
            'defaultMode' => get_option('em_dark_mode_default', 'light'),
            'respectSystem' => get_option('em_dark_mode_respect_system', '1'),
            'transition' => get_option('em_dark_mode_transition', '0.3'),
        ));
    }
    
    /**
     * Enqueue admin assets
     */
    public function enqueue_admin_assets($hook) {
        if ('settings_page_em-dark-mode' !== $hook) {
            return;
        }
        
        wp_enqueue_style(
            'em-dark-mode-admin',
            EM_DARK_MODE_URL . 'assets/css/admin.css',
            array(),
            EM_DARK_MODE_VERSION
        );
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_options_page(
            __('EM Dark Mode Settings', 'em-dark-mode'),
            __('EM Dark Mode', 'em-dark-mode'),
            'manage_options',
            'em-dark-mode',
            array($this, 'render_settings_page')
        );
    }
    
    /**
     * Register plugin settings
     */
    public function register_settings() {
        register_setting('em_dark_mode_settings', 'em_dark_mode_enabled');
        register_setting('em_dark_mode_settings', 'em_dark_mode_position');
        register_setting('em_dark_mode_settings', 'em_dark_mode_default');
        register_setting('em_dark_mode_settings', 'em_dark_mode_respect_system');
        register_setting('em_dark_mode_settings', 'em_dark_mode_transition');
        register_setting('em_dark_mode_settings', 'em_dark_mode_primary_color');
        register_setting('em_dark_mode_settings', 'em_dark_mode_bg_dark');
        register_setting('em_dark_mode_settings', 'em_dark_mode_text_dark');
    }
    
    /**
     * Render settings page
     */
    public function render_settings_page() {
        if (!current_user_can('manage_options')) {
            return;
        }
        ?>
        <div class="wrap em-dark-mode-settings">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            
            <form action="options.php" method="post">
                <?php
                settings_fields('em_dark_mode_settings');
                ?>
                
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row">
                            <label for="em_dark_mode_enabled"><?php _e('Enable Dark Mode', 'em-dark-mode'); ?></label>
                        </th>
                        <td>
                            <input type="checkbox" id="em_dark_mode_enabled" name="em_dark_mode_enabled" value="1" <?php checked(1, get_option('em_dark_mode_enabled', 1)); ?>>
                            <p class="description"><?php _e('Show the dark mode toggle on your site.', 'em-dark-mode'); ?></p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="em_dark_mode_position"><?php _e('Button Position', 'em-dark-mode'); ?></label>
                        </th>
                        <td>
                            <select id="em_dark_mode_position" name="em_dark_mode_position">
                                <option value="bottom-right" <?php selected('bottom-right', get_option('em_dark_mode_position', 'bottom-right')); ?>><?php _e('Bottom Right', 'em-dark-mode'); ?></option>
                                <option value="bottom-left" <?php selected('bottom-left', get_option('em_dark_mode_position')); ?>><?php _e('Bottom Left', 'em-dark-mode'); ?></option>
                                <option value="top-right" <?php selected('top-right', get_option('em_dark_mode_position')); ?>><?php _e('Top Right', 'em-dark-mode'); ?></option>
                                <option value="top-left" <?php selected('top-left', get_option('em_dark_mode_position')); ?>><?php _e('Top Left', 'em-dark-mode'); ?></option>
                            </select>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="em_dark_mode_default"><?php _e('Default Mode', 'em-dark-mode'); ?></label>
                        </th>
                        <td>
                            <select id="em_dark_mode_default" name="em_dark_mode_default">
                                <option value="light" <?php selected('light', get_option('em_dark_mode_default', 'light')); ?>><?php _e('Light', 'em-dark-mode'); ?></option>
                                <option value="dark" <?php selected('dark', get_option('em_dark_mode_default')); ?>><?php _e('Dark', 'em-dark-mode'); ?></option>
                            </select>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="em_dark_mode_respect_system"><?php _e('Respect System Preference', 'em-dark-mode'); ?></label>
                        </th>
                        <td>
                            <input type="checkbox" id="em_dark_mode_respect_system" name="em_dark_mode_respect_system" value="1" <?php checked(1, get_option('em_dark_mode_respect_system', 1)); ?>>
                            <p class="description"><?php _e('Auto-detect user\'s system dark mode preference.', 'em-dark-mode'); ?></p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="em_dark_mode_transition"><?php _e('Transition Speed (seconds)', 'em-dark-mode'); ?></label>
                        </th>
                        <td>
                            <input type="number" id="em_dark_mode_transition" name="em_dark_mode_transition" value="<?php echo esc_attr(get_option('em_dark_mode_transition', '0.3')); ?>" step="0.1" min="0" max="2">
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="em_dark_mode_bg_dark"><?php _e('Dark Mode Background', 'em-dark-mode'); ?></label>
                        </th>
                        <td>
                            <input type="color" id="em_dark_mode_bg_dark" name="em_dark_mode_bg_dark" value="<?php echo esc_attr(get_option('em_dark_mode_bg_dark', '#1a1a2e')); ?>">
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="em_dark_mode_text_dark"><?php _e('Dark Mode Text Color', 'em-dark-mode'); ?></label>
                        </th>
                        <td>
                            <input type="color" id="em_dark_mode_text_dark" name="em_dark_mode_text_dark" value="<?php echo esc_attr(get_option('em_dark_mode_text_dark', '#eaeaea')); ?>">
                        </td>
                    </tr>
                </table>
                
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
    
    /**
     * Render toggle button in footer
     */
    public function render_toggle_button() {
        if (!get_option('em_dark_mode_enabled', 1)) {
            return;
        }
        
        $position = get_option('em_dark_mode_position', 'bottom-right');
        $bg_dark = get_option('em_dark_mode_bg_dark', '#1a1a2e');
        $text_dark = get_option('em_dark_mode_text_dark', '#eaeaea');
        $transition = get_option('em_dark_mode_transition', '0.3');
        ?>
        <style>
            :root {
                --em-dark-bg: <?php echo esc_attr($bg_dark); ?>;
                --em-dark-text: <?php echo esc_attr($text_dark); ?>;
                --em-transition: <?php echo esc_attr($transition); ?>s;
            }
        </style>
        <button id="em-dark-mode-toggle" class="em-dark-mode-toggle <?php echo esc_attr($position); ?>" aria-label="Toggle dark mode">
            <span class="em-icon-sun">☀️</span>
            <span class="em-icon-moon">🌙</span>
        </button>
        <?php
    }
}

// Initialize plugin
function em_dark_mode_init() {
    EM_Dark_Mode::get_instance();
}
add_action('plugins_loaded', 'em_dark_mode_init');

// Activation hook
function em_dark_mode_activate() {
    add_option('em_dark_mode_enabled', 1);
    add_option('em_dark_mode_position', 'bottom-right');
    add_option('em_dark_mode_default', 'light');
    add_option('em_dark_mode_respect_system', 1);
    add_option('em_dark_mode_transition', '0.3');
    add_option('em_dark_mode_bg_dark', '#1a1a2e');
    add_option('em_dark_mode_text_dark', '#eaeaea');
}
register_activation_hook(__FILE__, 'em_dark_mode_activate');

// Deactivation hook
function em_dark_mode_deactivate() {
    // Keep settings on deactivation for reactivation
}
register_deactivation_hook(__FILE__, 'em_dark_mode_deactivate');
