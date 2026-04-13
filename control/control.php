<?php
/**
 * Plugin Name: Control
 * Plugin URI:  #
 * Description: A professional, modular control system for WordPress.
 * Version:     1.0.0
 * Author:      Jules
 * License:     GPL-2.0-or-later
 * Text Domain: control
 * Domain Path: /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

define( 'CONTROL_PATH', plugin_dir_path( __FILE__ ) );

// Load Autoloader
if ( file_exists( plugin_dir_path( __FILE__ ) . 'vendor/autoload.php' ) ) {
	require_once plugin_dir_path( __FILE__ ) . 'vendor/autoload.php';
}

/**
 * The code that runs during plugin activation.
 */
function activate_control() {
	require_once plugin_dir_path( __FILE__ ) . 'src/Core/Activator.php';
	Control\Core\Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 */
function deactivate_control() {
	require_once plugin_dir_path( __FILE__ ) . 'src/Core/Deactivator.php';
	Control\Core\Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_control' );
register_deactivation_hook( __FILE__, 'deactivate_control' );

/**
 * Begins execution of the plugin.
 */
function run_control() {
	$plugin = Control\Core\Plugin::get_instance();
	$plugin->run();
}

run_control();
