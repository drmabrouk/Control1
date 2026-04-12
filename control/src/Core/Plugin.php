<?php

namespace Control\Core;

/**
 * Main Plugin Class
 */
class Plugin {
    /**
     * Singleton instance
     */
    private static $instance = null;

    /**
     * Get instance
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        // Initialization logic
    }

    /**
     * Run the plugin
     */
    public function run() {
        add_action('init', [$this, 'init_localization']);

        // Initialize Modules
        $this->load_modules();
    }

    /**
     * Initialize localization
     */
    public function init_localization() {
        load_plugin_textdomain('control', false, dirname(CONTROL_BASENAME) . '/languages');
    }

    /**
     * Load Modules
     */
    private function load_modules() {
        // Dashboard
        if (class_exists('\Control\UI\Dashboard')) {
            \Control\UI\Dashboard::getInstance()->init();
        }

        // Auth
        if (class_exists('\Control\Modules\Auth\AuthModule')) {
            \Control\Modules\Auth\AuthModule::getInstance()->init();
        }

        // Users
        if (class_exists('\Control\Modules\Users\UserModule')) {
            \Control\Modules\Users\UserModule::getInstance()->init();
        }

        // Engine
        if (class_exists('\Control\Engine\ImportExport')) {
            \Control\Engine\ImportExport::getInstance()->init();
        }

        // Settings
        if (class_exists('\Control\Modules\Settings\SettingsModule')) {
            \Control\Modules\Settings\SettingsModule::getInstance()->init();
        }
    }
}
