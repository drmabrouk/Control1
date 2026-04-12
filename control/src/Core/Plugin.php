<?php

namespace Control\Core;

class Plugin {
	/**
	 * @var Plugin|null
	 */
	private static $instance = null;

	/**
	 * @var ModuleInterface[]
	 */
	private $modules = [];

	/**
	 * Get singleton instance.
	 *
	 * @return Plugin
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		// Private constructor to enforce singleton
	}

	/**
	 * Initialize the plugin.
	 */
	public function init() {
		$this->load_modules();
		
		// Initialize UI
		$dashboard = new \Control\UI\Dashboard();
		$dashboard->init();
	}

	/**
	 * Load all modules.
	 */
	private function load_modules() {
		$module_classes = [
			\Control\Modules\Dashboard\DashboardModule::class,
			\Control\Modules\Users\UsersModule::class,
			\Control\Modules\Settings\SettingsModule::class,
			\Control\Modules\ImportExport\ImportExportModule::class,
		];

		foreach ( $module_classes as $class ) {
			if ( class_exists( $class ) ) {
				$module = new $class();
				if ( $module instanceof ModuleInterface ) {
					$this->modules[ $module->get_id() ] = $module;
				}
			}
		}
	}

	/**
	 * Get registered modules.
	 *
	 * @return ModuleInterface[]
	 */
	public function get_modules() {
		return $this->modules;
	}

	/**
	 * Plugin activation logic.
	 */
	public static function activate() {
		$page_title = 'Control Dashboard';
		$page_content = '[control_dashboard]';
		
		$page_check = get_posts( [
			'post_type'  => 'page',
			'title'      => $page_title,
			'post_status' => 'any',
			'numberposts' => 1,
		] );

		if ( empty( $page_check ) ) {
			$new_page = [
				'post_type'    => 'page',
				'post_title'   => $page_title,
				'post_content' => $page_content,
				'post_status'  => 'publish',
				'post_author'  => 1,
			];
			wp_insert_post( $new_page );
		}
	}
}
