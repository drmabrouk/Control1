<?php

namespace Control\Engine;

/**
 * Import/Export Engine
 */
class ImportExport {
    private static $instance = null;

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {}

    public function init() {
        add_action('wp_ajax_control_export_settings', [$this, 'handle_export']);
        add_action('wp_ajax_control_import_settings', [$this, 'handle_import']);
    }

    /**
     * Handle Export
     */
    public function handle_export() {
        check_ajax_referer('control_dashboard_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_die();
        }

        $data = [
            'system_name' => get_option('control_system_name'),
            'version'     => CONTROL_VERSION,
            'timestamp'   => time(),
        ];

        wp_send_json_success($data);
    }

    /**
     * Handle Import
     */
    public function handle_import() {
        check_ajax_referer('control_dashboard_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_die();
        }

        $import_data = json_decode(stripslashes($_POST['import_data']), true);

        if (!$import_data) {
            wp_send_json_error(['message' => __('بيانات غير صالحة', 'control')]);
        }

        if (isset($import_data['system_name'])) {
            update_option('control_system_name', sanitize_text_field($import_data['system_name']));
        }

        wp_send_json_success(['message' => __('تم استيراد البيانات بنجاح', 'control')]);
    }
}
