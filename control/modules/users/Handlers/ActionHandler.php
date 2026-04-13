<?php
namespace Control\modules\users\Handlers;

class ActionHandler {
    public function create_user($data) {
        if (!current_user_can('create_users')) {
            return false;
        }

        $user_id = wp_insert_user([
            'user_login' => sanitize_user($data['user_login']),
            'user_email' => sanitize_email($data['user_email']),
            'user_pass'  => !empty($data['user_pass']) ? $data['user_pass'] : wp_generate_password(),
            'role'       => sanitize_text_field($data['role']),
        ]);

        if (!is_wp_error($user_id)) {
            $this->log_action('create', $user_id);
            return $user_id;
        }

        return false;
    }

    public function delete_user($user_id) {
        if (!current_user_can('delete_users') || $user_id == get_current_user_id()) {
            return false;
        }

        require_once(ABSPATH . 'wp-admin/includes/user.php');
        $result = wp_delete_user($user_id);

        if ($result) {
            $this->log_action('delete', $user_id);
        }

        return $result;
    }

    public function restrict_user($user_id) {
        if (!current_user_can('edit_users')) {
            return false;
        }

        $current_status = get_user_meta($user_id, 'control_account_status', true);
        $new_status = ($current_status === 'restricted') ? 'active' : 'restricted';

        $result = update_user_meta($user_id, 'control_account_status', $new_status);

        if ($result) {
            $this->log_action('restrict', $user_id, ['status' => $new_status]);
        }

        return true;
    }

    private function log_action($action, $target_id, $data = []) {
        // Logging logic (e.g., to a custom table or file)
        // For now, placeholder for enterprise logging requirement
    }
}
