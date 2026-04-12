<?php
/**
 * Plugin Name: Control
 * Description: A professional, scalable, modular control system framework.
 * Version: 1.0.0
 * Author: Control System Team
 * Text Domain: control
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CONTROL_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'CONTROL_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Basic PSR-4 Autoloader
spl_autoload_register( function ( $class ) {
	$prefix = 'Control\\';
	$base_dir = __DIR__ . '/src/';

	$len = strlen( $prefix );
	if ( strncmp( $prefix, $class, $len ) !== 0 ) {
		return;
	}

	$relative_class = substr( $class, $len );
	$file = $base_dir . str_replace( '\\', '/', $relative_class ) . '.php';

	if ( file_exists( $file ) ) {
		require $file;
	}
} );

/**
 * Initialize the plugin
 */
function control_init() {
	load_plugin_textdomain( 'control', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	\Control\Core\Plugin::get_instance()->init();
}
add_action( 'plugins_loaded', 'control_init' );

/**
 * Enforce User Restrictions
 */
add_filter( 'wp_authenticate_user', function( $user ) {
	if ( is_wp_error( $user ) ) {
		return $user;
	}

	$status = get_user_meta( $user->ID, 'control_user_status', true );
	if ( 'restricted' === $status || 'suspended' === $status ) {
		return new \WP_Error( 'account_restricted', __( 'عذراً، حسابك مقيد ولا يمكنك تسجيل الدخول.', 'control' ) );
	}

	return $user;
}, 10, 1 );

/**
 * Activation Hook
 */
register_activation_hook( __FILE__, [ \Control\Core\Plugin::class, 'activate' ] );
