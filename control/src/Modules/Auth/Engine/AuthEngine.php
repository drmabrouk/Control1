<?php
namespace Control\Modules\Auth\Engine;

class AuthEngine {
    public static function generate_otp($email) {
        $otp = sprintf("%06d", mt_rand(1, 999999));
        set_transient('control_otp_' . md5($email), $otp, 10 * MINUTE_IN_SECONDS);

        // In a real system, send email here
        // wp_mail($email, 'رمز التفعيل الخاص بك', 'رمزك هو: ' . $otp);

        return $otp;
    }

    public static function verify_otp($email, $otp) {
        $stored_otp = get_transient('control_otp_' . md5($email));
        return $stored_otp && $stored_otp === $otp;
    }

    public static function validate_registration($data) {
        if (empty($data['user_email']) || !is_email($data['user_email'])) {
            return new \WP_Error('invalid_email', 'البريد الإلكتروني غير صالح.');
        }
        if (email_exists($data['user_email'])) {
            return new \WP_Error('email_exists', 'هذا البريد الإلكتروني مسجل بالفعل.');
        }
        return true;
    }
}
