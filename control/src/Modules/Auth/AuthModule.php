<?php

namespace Control\Modules\Auth;

/**
 * Authentication Module
 */
class AuthModule {
    private static $instance = null;

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {}

    public function init() {
        add_action('template_redirect', [$this, 'handle_auth_redirect']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
        add_shortcode('control_auth', [$this, 'render_auth_page']);
        add_action('wp_ajax_nopriv_control_login', [$this, 'handle_login']);
        add_action('wp_ajax_nopriv_control_register', [$this, 'handle_register']);
        add_action('wp_ajax_nopriv_control_recovery', [$this, 'handle_recovery']);
        add_action('wp_ajax_nopriv_control_verify_otp', [$this, 'handle_verify_otp']);

        add_action('wp_ajax_control_login', [$this, 'handle_login']);
        add_action('wp_ajax_control_register', [$this, 'handle_register']);
        add_action('wp_ajax_control_recovery', [$this, 'handle_recovery']);
        add_action('wp_ajax_control_verify_otp', [$this, 'handle_verify_otp']);

        add_filter('login_redirect', [$this, 'custom_login_redirect'], 10, 3);
    }

    /**
     * Handle Auth Redirect
     */
    public function handle_auth_redirect() {
        if (defined('DOING_AJAX') && DOING_AJAX) return;

        $auth_page_id = (int) get_option('control_page_control_auth');
        if (!$auth_page_id || !is_page($auth_page_id)) return;

        if (is_user_logged_in()) {
            $target = home_url();
            // Prevent redirecting to the same page
            if (untrailingslashit(get_permalink($auth_page_id)) !== untrailingslashit($target)) {
                error_log("Control Auth Redirect: From page {$auth_page_id} to {$target}");
                wp_redirect($target);
                exit;
            }
        }
    }

    /**
     * Custom redirect after login
     */
    /**
     * Enqueue Assets
     */
    public function enqueue_assets() {
        if (!has_shortcode(get_post()->post_content, 'control_auth')) {
            return;
        }

        wp_enqueue_style('control-auth-css', CONTROL_URL . 'assets/css/auth.css', [], CONTROL_VERSION);
        wp_enqueue_script('control-auth-js', CONTROL_URL . 'assets/js/auth.js', ['jquery'], CONTROL_VERSION, true);
        wp_localize_script('control-auth-js', 'control_auth', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('control_auth_nonce'),
        ]);
    }

    public function custom_login_redirect($redirect_to, $request, $user) {
        if (isset($user->roles) && is_array($user->roles)) {
            if (in_array('administrator', $user->roles)) {
                $dashboard_id = get_option('control_page_control_dashboard');
                return $dashboard_id ? get_permalink($dashboard_id) : home_url();
            } else {
                return home_url();
            }
        }
        return $redirect_to;
    }

    /**
     * Render Auth Shortcode
     */
    public function render_auth_page() {
        ob_start();
        include CONTROL_PATH . 'templates/auth-container.php';
        return ob_get_clean();
    }

    /**
     * Handle Login AJAX
     */
    public function handle_login() {
        check_ajax_referer('control_auth_nonce', 'nonce');

        $creds = [
            'user_login'    => sanitize_text_field($_POST['username']),
            'user_password' => $_POST['password'],
            'remember'      => isset($_POST['remember']),
        ];

        $user = wp_signon($creds, false);

        if (is_wp_error($user)) {
            wp_send_json_error(['message' => __('اسم المستخدم أو كلمة المرور غير صحيحة', 'control')]);
        }

        $dashboard_id = get_option('control_page_control_dashboard');
        $redirect = in_array('administrator', (array) $user->roles) ? get_permalink($dashboard_id) : home_url();

        wp_send_json_success(['redirect' => esc_url_raw($redirect)]);
    }

    /**
     * Handle Registration AJAX
     */
    public function handle_register() {
        check_ajax_referer('control_auth_nonce', 'nonce');

        $username = sanitize_user($_POST['username']);
        $email    = sanitize_email($_POST['email']);
        $password = $_POST['password'];
        $step     = intval($_POST['step']);

        // Multi-step validation logic
        if ($step === 1) {
            if (username_exists($username)) {
                wp_send_json_error(['message' => __('اسم المستخدم موجود مسبقاً', 'control')]);
            }
            if (email_exists($email)) {
                wp_send_json_error(['message' => __('البريد الإلكتروني موجود مسبقاً', 'control')]);
            }
            wp_send_json_success(['next_step' => 2]);
        }

        if ($step === 2) {
            $user_id = wp_create_user($username, $password, $email);
            if (is_wp_error($user_id)) {
                wp_send_json_error(['message' => $user_id->get_error_message()]);
            }

            // Set account status to active by default
            update_user_meta($user_id, 'control_account_status', 'active');

            wp_set_auth_cookie($user_id);
            wp_send_json_success(['redirect' => home_url()]);
        }
    }

    /**
     * Handle Password Recovery (Send OTP)
     */
    public function handle_recovery() {
        check_ajax_referer('control_auth_nonce', 'nonce');

        $user_data = sanitize_text_field($_POST['user_data']);
        $user = is_email($user_data) ? get_user_by('email', $user_data) : get_user_by('login', $user_data);

        if (!$user) {
            wp_send_json_error(['message' => __('المستخدم غير موجود', 'control')]);
        }

        $otp = rand(100000, 999999);
        update_user_meta($user->ID, '_control_otp', $otp);
        update_user_meta($user->ID, '_control_otp_time', time());

        // In a real system, you'd send this via email/SMS
        // For now, we'll simulate the modular integration
        do_action('control_send_otp', $user, $otp);

        wp_send_json_success(['message' => __('تم إرسال رمز التحقق بنجاح', 'control'), 'user_id' => $user->ID]);
    }

    /**
     * Handle OTP Verification & Password Reset
     */
    public function handle_verify_otp() {
        check_ajax_referer('control_auth_nonce', 'nonce');

        $user_id  = intval($_POST['user_id']);
        $otp      = sanitize_text_field($_POST['otp']);
        $password = $_POST['new_password'];

        $saved_otp  = get_user_meta($user_id, '_control_otp', true);
        $otp_time   = get_user_meta($user_id, '_control_otp_time', true);

        if ($saved_otp !== $otp || (time() - $otp_time) > 600) { // 10 min expiry
            wp_send_json_error(['message' => __('رمز التحقق غير صحيح أو انتهت صلاحيته', 'control')]);
        }

        reset_password(get_user_by('id', $user_id), $password);
        delete_user_meta($user_id, '_control_otp');
        delete_user_meta($user_id, '_control_otp_time');

        wp_send_json_success(['message' => __('تم تغيير كلمة المرور بنجاح', 'control')]);
    }
}
