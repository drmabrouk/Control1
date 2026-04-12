<?php
namespace Control\Modules\Auth\Handlers;

use Control\Modules\Auth\Engine\AuthEngine;
use Control\Modules\Auth\UI\Renderer;

class AjaxHandler {
    public function __construct() {
        add_action('wp_ajax_nopriv_control_auth_switch', [$this, 'switch_mode']);
        add_action('wp_ajax_nopriv_control_login', [$this, 'handle_login']);
        add_action('wp_ajax_nopriv_control_send_otp', [$this, 'handle_send_otp']);
        add_action('wp_ajax_nopriv_control_register', [$this, 'handle_register']);
        add_action('wp_ajax_nopriv_control_forgot', [$this, 'handle_forgot']);
    }

    public function switch_mode() {
        $mode = $_POST['mode'] ?? 'login';
        $renderer = new Renderer();

        switch ($mode) {
            case 'register': $renderer->render_registration_form(); break;
            case 'forgot': $renderer->render_forgot_password_form(); break;
            default: $renderer->render_login_form(); break;
        }
        wp_die();
    }

    public function handle_login() {
        check_ajax_referer('control_auth_nonce', 'nonce');

        $info = array();
        $info['user_login'] = $_POST['user_login'];
        $info['user_password'] = $_POST['user_password'];
        $info['remember'] = true;

        $user_signon = wp_signon($info, is_ssl());

        if (is_wp_error($user_signon)) {
            wp_send_json_error('خطأ في اسم المستخدم أو كلمة المرور.');
        } else {
            $redirect = current_user_can('manage_options') ? 'admin' : 'home';
            wp_send_json_success(['redirect' => $redirect]);
        }
    }

    public function handle_send_otp() {
        check_ajax_referer('control_auth_nonce', 'nonce');
        $validation = AuthEngine::validate_registration($_POST);

        if (is_wp_error($validation)) {
            wp_send_json_error($validation->get_error_message());
        }

        AuthEngine::generate_otp($_POST['user_email']);
        wp_send_json_success('تم إرسال رمز التفعيل.');
    }

    public function handle_register() {
        check_ajax_referer('control_auth_nonce', 'nonce');

        if (!AuthEngine::verify_otp($_POST['user_email'], $_POST['otp_code'])) {
            wp_send_json_error('رمز التفعيل غير صحيح أو منتهي الصلاحية.');
        }

        $user_id = wp_insert_user([
            'user_login'   => sanitize_user(str_replace('@', '_', $_POST['user_email'])),
            'user_email'   => sanitize_email($_POST['user_email']),
            'user_pass'    => $_POST['user_pass'],
            'display_name' => sanitize_text_field($_POST['display_name']),
            'role'         => 'subscriber'
        ]);

        if (is_wp_error($user_id)) {
            wp_send_json_error($user_id->get_error_message());
        }

        update_user_meta($user_id, 'control_account_status', 'active');

        // Auto login
        wp_set_current_user($user_id);
        wp_set_auth_cookie($user_id);

        wp_send_json_success(['redirect' => 'home']);
    }

    public function handle_forgot() {
        check_ajax_referer('control_auth_nonce', 'nonce');
        $email = sanitize_email($_POST['user_email']);

        if (!email_exists($email)) {
            wp_send_json_error('هذا البريد الإلكتروني غير موجود لدينا.');
        }

        // Logic for reset link
        wp_send_json_success('تم إرسال رابط استعادة كلمة المرور.');
    }
}
