<?php

namespace Control\Modules\Users;

/**
 * User Management Module
 */
class UserModule {
    private static $instance = null;

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {}

    public function init() {
        add_filter('wp_authenticate_user', [$this, 'check_user_status'], 10, 2);
        add_action('wp_ajax_control_get_users', [$this, 'handle_get_users']);
        add_action('wp_ajax_control_update_user_status', [$this, 'handle_update_status']);
    }

    /**
     * Prevent login if user is restricted or suspended
     */
    /**
     * Handle Get Users AJAX
     */
    public function handle_get_users() {
        check_ajax_referer('control_dashboard_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_die();
        }

        $search = sanitize_text_field($_POST['search']);
        $status = sanitize_text_field($_POST['status']);
        $page   = isset($_POST['page']) ? intval($_POST['page']) : 1;
        $number = 10;

        $args = [
            'search'         => $search ? '*' . $search . '*' : '',
            'search_columns' => ['user_login', 'user_email'],
            'number'         => $number,
            'offset'         => ($page - 1) * $number,
        ];

        if ($status !== 'all') {
            if ($status === 'active') {
                $args['meta_query'] = [
                    'relation' => 'OR',
                    [
                        'key'     => 'control_account_status',
                        'value'   => 'active',
                        'compare' => '=',
                    ],
                    [
                        'key'     => 'control_account_status',
                        'compare' => 'NOT EXISTS',
                    ],
                ];
            } else {
                $args['meta_key']   = 'control_account_status';
                $args['meta_value'] = $status;
            }
        }

        $users = get_users($args);
        $html = '';

        foreach ($users as $user) {
            $user_status = get_user_meta($user->ID, 'control_account_status', true) ?: 'active';
            $html .= "<tr data-user-id='" . esc_attr($user->ID) . "'>";
            $html .= "<td>" . esc_html($user->user_login) . "</td>";
            $html .= "<td>" . esc_html($user->user_email) . "</td>";
            $html .= "<td><span class='status-badge " . esc_attr($user_status) . "'>" . esc_html($user_status) . "</span></td>";
            $html .= "<td>
                <select class='change-status' data-id='" . esc_attr($user->ID) . "'>
                    <option value='active' " . selected($user_status, 'active', false) . ">" . esc_html__('نشط', 'control') . "</option>
                    <option value='restricted' " . selected($user_status, 'restricted', false) . ">" . esc_html__('مقيد', 'control') . "</option>
                    <option value='suspended' " . selected($user_status, 'suspended', false) . ">" . esc_html__('موقوف', 'control') . "</option>
                </select>
            </td>";
            $html .= "</tr>";
        }

        wp_send_json_success(['html' => $html]);
    }

    /**
     * Handle Update Status AJAX
     */
    public function handle_update_status() {
        check_ajax_referer('control_dashboard_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_die();
        }

        $user_id = intval($_POST['user_id']);
        $status  = sanitize_text_field($_POST['status']);

        update_user_meta($user_id, 'control_account_status', $status);
        wp_send_json_success(['message' => __('تم تحديث الحالة بنجاح', 'control')]);
    }

    public function check_user_status($user, $password) {
        if (is_wp_error($user)) {
            return $user;
        }

        $status = get_user_meta($user->ID, 'control_account_status', true);

        if ($status === 'suspended') {
            return new \WP_Error('account_suspended', __('هذا الحساب موقوف', 'control'));
        }

        return $user;
    }
}
