<?php

namespace Control\UI;

/**
 * Dashboard UI Class
 */
class Dashboard {
    private static $instance = null;

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {}

    public function init() {
        add_action('template_redirect', [$this, 'handle_dashboard_redirect']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
        add_shortcode('control_dashboard', [$this, 'render_dashboard']);

        // AJAX for dynamic loading
        add_action('wp_ajax_control_load_module', [$this, 'handle_load_module']);
    }

    /**
     * Handle Dashboard Redirect
     */
    public function handle_dashboard_redirect() {
        if (defined('DOING_AJAX') && DOING_AJAX) return;

        $dashboard_id = (int) get_option('control_page_control_dashboard');
        if (!$dashboard_id || !is_page($dashboard_id)) return;

        if (!is_user_logged_in() || !current_user_can('manage_options')) {
            $auth_id = (int) get_option('control_page_control_auth');
            $target = $auth_id ? get_permalink($auth_id) : home_url();

            // Prevent redirect loop: only redirect if target is different from current page
            if (untrailingslashit(get_permalink($dashboard_id)) !== untrailingslashit($target)) {
                error_log("Control Dashboard Redirect: From page {$dashboard_id} to {$target}");
                wp_redirect($target);
                exit;
            }
        }
    }

    /**
     * Enqueue Assets
     */
    public function enqueue_assets() {
        if (!has_shortcode(get_post()->post_content, 'control_dashboard')) {
            return;
        }

        wp_enqueue_style('control-dashboard-css', CONTROL_URL . 'assets/css/dashboard.css', [], CONTROL_VERSION);
        wp_enqueue_script('control-dashboard-js', CONTROL_URL . 'assets/js/dashboard.js', ['jquery'], CONTROL_VERSION, true);
        wp_localize_script('control-dashboard-js', 'control_dashboard', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('control_dashboard_nonce'),
            'strings'  => [
                'confirm_save'   => __('هل أنت متأكد من حفظ التغييرات؟', 'control'),
                'success'        => __('تمت العملية بنجاح', 'control'),
                'error'          => __('حدث خطأ ما', 'control'),
                'select_file'    => __('يرجى اختيار ملف', 'control'),
                'confirm_import' => __('سيتم استبدال الإعدادات الحالية، هل أنت متأكد؟', 'control'),
            ]
        ]);
    }

    /**
     * Render Dashboard
     */
    public function render_dashboard() {
        ob_start();
        include CONTROL_PATH . 'templates/dashboard-layout.php';
        return ob_get_clean();
    }

    /**
     * Handle Module Loading AJAX
     */
    public function handle_load_module() {
        check_ajax_referer('control_dashboard_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_die(__('ليس لديك صلاحية الوصول', 'control'));
        }

        $module = sanitize_text_field($_POST['module']);

        switch ($module) {
            case 'overview':
                include CONTROL_PATH . 'templates/modules/overview.php';
                break;
            case 'users':
                include CONTROL_PATH . 'templates/modules/users.php';
                break;
            case 'settings':
                include CONTROL_PATH . 'templates/modules/settings.php';
                break;
            default:
                echo 'Module not found.';
                break;
        }
        wp_die();
    }
}
