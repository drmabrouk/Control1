<?php
namespace Control\Core;

use Control\UI\Dashboard;

class Plugin {
    private static $instance = null;
    private $modules = [];

    private function __construct() {
        $this->define_hooks();
        $this->load_modules();
    }

    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function define_hooks() {
        add_shortcode('control_dashboard', array($this, 'render_dashboard'));
        add_shortcode('control_auth', array($this, 'render_auth'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
        add_filter('wp_authenticate_user', array($this, 'check_user_status'), 10, 2);
    }

    private function load_modules() {
        $this->modules = [
            new \Control\Modules\InfoModule(),
            new \Control\Modules\Users\UsersModule(),
            new \Control\Modules\SettingsModule(),
        ];
    }

    public function get_modules() {
        return $this->modules;
    }

    public function render_dashboard($atts) {
        $dashboard = new Dashboard($this->modules);
        return $dashboard->render();
    }

    public function render_auth($atts) {
        $auth = new \Control\Modules\Auth\AuthModule();
        return $auth->render();
    }

    public function enqueue_assets() {
        global $post;
        $url = plugin_dir_url( dirname( __FILE__, 3 ) );

        if ( is_a( $post, 'WP_Post' ) && (has_shortcode( $post->post_content, 'control_dashboard') || has_shortcode( $post->post_content, 'control_auth')) ) {
            wp_enqueue_style('dashicons');
            wp_enqueue_style('control-dashboard', $url . 'assets/css/dashboard.css', array('dashicons'), '1.0.0');
            wp_enqueue_style('control-users', $url . 'assets/css/modules/users.css', array('control-dashboard'), '1.0.0');
            wp_enqueue_style('control-auth', $url . 'assets/css/modules/auth.css', array('control-dashboard'), '1.0.0');

            wp_enqueue_script('control-dashboard', $url . 'assets/js/dashboard.js', array('jquery'), '1.0.0', true);
            wp_enqueue_script('control-users', $url . 'assets/js/modules/users.js', array('jquery', 'control-dashboard'), '1.0.0', true);
            wp_enqueue_script('control-auth', $url . 'assets/js/modules/auth.js', array('jquery'), '1.0.0', true);

            wp_localize_script('control-users', 'controlUsers', [
                'ajaxurl' => admin_url('admin-ajax.php'),
                'posturl' => admin_url('admin-post.php'),
                'nonce'   => wp_create_nonce('control_users_nonce'),
                'export_nonce' => wp_create_nonce('control_export_action'),
                'labels'  => [
                    'confirm_delete' => 'هل أنت متأكد من حذف هذا المستخدم؟',
                    'confirm_restrict' => 'هل أنت متأكد من تقييد هذا الحساب؟',
                ]
            ]);

            wp_localize_script('control-auth', 'controlAuth', [
                'ajaxurl' => admin_url('admin-ajax.php'),
                'nonce'   => wp_create_nonce('control_auth_nonce'),
                'home_url' => home_url(),
                'dashboard_url' => get_permalink(get_page_by_path('control-dashboard')) ?: home_url('/control-dashboard')
            ]);
        }
    }

    public function check_user_status($user, $password) {
        if (is_wp_error($user)) {
            return $user;
        }

        $status = get_user_meta($user->ID, 'control_account_status', true);
        if ($status === 'restricted' || $status === 'suspended') {
            return new \WP_Error('account_restricted', 'عذراً، هذا الحساب مقيد أو موقوف. يرجى التواصل مع الإدارة.');
        }

        return $user;
    }

    public function run() {
        // Run logic
    }
}
