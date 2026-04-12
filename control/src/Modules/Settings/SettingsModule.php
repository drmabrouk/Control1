<?php

namespace Control\Modules\Settings;

/**
 * Settings Module
 */
class SettingsModule {
    private static $instance = null;

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {}

    public function init() {
        add_action('wp_ajax_control_save_settings', [$this, 'handle_save_settings']);
    }

    /**
     * Handle Save Settings AJAX
     */
    public function handle_save_settings() {
        check_ajax_referer('control_dashboard_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_die();
        }

        $system_name = sanitize_text_field($_POST['system_name']);
        update_option('control_system_name', $system_name);

        wp_send_json_success(['message' => __('تم حفظ الإعدادات بنجاح', 'control')]);
    }
}
