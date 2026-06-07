<?php
/**
 * Plugin Name: Multi-Step Form Builder
 * Plugin URI: https://example.com/multi-step-form-builder
 * Description: Create and manage multi-step forms with CSV data export.
 * Version: 1.0.3
 * Author: Md.Tanvir ahmed
 * Author URI: https://i-am-tanvir.netlify.app/
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: msfb
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

// Define constants
define('MSFB_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('MSFB_PLUGIN_URL', plugin_dir_url(__FILE__));
define('MSFB_VERSION', '1.0.3');

// Include necessary files
require_once MSFB_PLUGIN_DIR . 'includes/class-msfb-core.php';
require_once MSFB_PLUGIN_DIR . 'includes/class-msfb-admin.php';
require_once MSFB_PLUGIN_DIR . 'includes/class-msfb-frontend.php';
require_once MSFB_PLUGIN_DIR . 'includes/class-msfb-submissions.php';

// Load plugin textdomain for translations
function msfb_load_textdomain() {
    load_plugin_textdomain('msfb', false, dirname(plugin_basename(__FILE__)) . '/languages');
}
add_action('plugins_loaded', 'msfb_load_textdomain');

// Initialize plugin
function msfb_init() {
    // Initialize core
    new MSFB_Core();
    
    // Initialize admin
    if (is_admin()) {
        new MSFB_Admin();
    }
    
    // Initialize frontend
    new MSFB_Frontend();
    
    // Initialize submissions
    new MSFB_Submissions();
}

add_action('plugins_loaded', 'msfb_init');

// Activation hook
register_activation_hook(__FILE__, 'msfb_activate');

function msfb_activate() {
    // Create database table for submissions
    require_once MSFB_PLUGIN_DIR . 'includes/class-msfb-db.php';
    MSFB_DB::create_tables();
    
    // Flush rewrite rules
    flush_rewrite_rules();
}

// Deactivation hook
register_deactivation_hook(__FILE__, 'msfb_deactivate');

function msfb_deactivate() {
    flush_rewrite_rules();
}

// Uninstall hook
register_uninstall_hook(__FILE__, 'msfb_uninstall');

function msfb_uninstall() {
    global $wpdb;

    $tables = array(
        $wpdb->prefix . 'msfb_forms',
        $wpdb->prefix . 'msfb_form_fields',
        $wpdb->prefix . 'msfb_submissions',
    );

    foreach ($tables as $table) {
        $wpdb->query("DROP TABLE IF EXISTS $table");
    }
}
