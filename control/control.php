<?php
/**
 * Plugin Name: Control
 * Plugin URI: https://example.com/control
 * Description: A professional, enterprise-level WordPress control system framework.
 * Version: 1.0.0
 * Author: Jules
 * Author URI: https://example.com
 * Text Domain: control
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 */

if (!defined('ABSPATH')) {
    exit;
}

// Define constants
define('CONTROL_VERSION', '1.0.0');
define('CONTROL_PATH', plugin_dir_path(__FILE__));
define('CONTROL_URL', plugin_dir_url(__FILE__));
define('CONTROL_BASENAME', plugin_basename(__FILE__));

// Load Autoloader
if (file_exists(CONTROL_PATH . 'vendor/autoload.php')) {
    require_once CONTROL_PATH . 'vendor/autoload.php';
}

/**
 * Initialize the plugin
 */
function run_control() {
    $plugin = \Control\Core\Plugin::getInstance();
    $plugin->run();
}

register_activation_hook(__FILE__, function() {
    \Control\Core\Activator::activate();
});

register_deactivation_hook(__FILE__, function() {
    \Control\Core\Deactivator::deactivate();
});

run_control();
