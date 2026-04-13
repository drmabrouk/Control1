<?php
namespace Control\modules\users\Handlers;

use Control\modules\users\UI\Renderer;
use Control\modules\users\Engine\Query;

class AjaxHandler {
    public function __construct() {
        add_action('wp_ajax_control_fetch_users', [$this, 'fetch_users']);
        add_action('wp_ajax_control_user_action', [$this, 'handle_user_action']);
        add_action('wp_ajax_control_get_create_form', [$this, 'get_create_form']);
        add_action('wp_ajax_control_create_user', [$this, 'create_user']);
        add_action('admin_post_control_export_users', [$this, 'handle_export']);
    }

    public function fetch_users() {
        check_ajax_referer('control_users_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }

        $paged = isset($_POST['paged']) ? intval($_POST['paged']) : 1;
        $filters = [
            'search'     => isset($_POST['search']) ? sanitize_text_field($_POST['search']) : '',
            'role'       => isset($_POST['role']) ? sanitize_text_field($_POST['role']) : '',
            'status'     => isset($_POST['status']) ? sanitize_text_field($_POST['status']) : '',
            'date_start' => isset($_POST['date_start']) ? sanitize_text_field($_POST['date_start']) : '',
            'date_end'   => isset($_POST['date_end']) ? sanitize_text_field($_POST['date_end']) : '',
        ];

        $data = Query::get_users(array_merge(['paged' => $paged], $filters));

        ob_start();
        $renderer = new Renderer();
        $renderer->render_table($paged, $filters, $data);
        $table_html = ob_get_clean();

        ob_start();
        $renderer->render_pagination($data['pages'], $paged);
        $pagination_html = ob_get_clean();

        wp_send_json_success([
            'table' => $table_html,
            'pagination' => $pagination_html,
            'total' => $data['total']
        ]);
    }

    public function get_create_form() {
        check_ajax_referer('control_users_nonce', 'nonce');
        if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized');

        $modal_renderer = new \Control\modules\users\UI\ModalRenderer();
        wp_send_json_success($modal_renderer->render_create_form());
    }

    public function create_user() {
        check_ajax_referer('control_users_nonce', 'nonce');
        if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized');

        $handler = new ActionHandler();
        $result = $handler->create_user($_POST);

        if ($result) {
            wp_send_json_success('User created successfully');
        } else {
            wp_send_json_error('Failed to create user');
        }
    }

    public function handle_export() {
        if (!current_user_can('manage_options')) wp_die('Unauthorized');
        check_admin_referer('control_export_action', 'nonce');

        $filters = [
            'search' => $_GET['search'] ?? '',
            'role'   => $_GET['role'] ?? '',
            'status' => $_GET['status'] ?? '',
        ];

        $data = Query::get_users(array_merge(['number' => -1], $filters));

        $exporter = new \Control\modules\users\Engine\ImportExport();
        $exporter->export_to_csv($data['users']);
    }

    public function handle_user_action() {
        check_ajax_referer('control_users_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }

        $user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
        $action = isset($_POST['user_action']) ? sanitize_text_field($_POST['user_action']) : '';

        if (!$user_id) {
            wp_send_json_error('Invalid user ID');
        }

        $handler = new ActionHandler();
        $result = false;

        switch ($action) {
            case 'delete':
                $result = $handler->delete_user($user_id);
                break;
            case 'restrict':
                $result = $handler->restrict_user($user_id);
                break;
            case 'edit':
                // logic for edit (usually returns form or saves data)
                break;
        }

        if ($result) {
            wp_send_json_success('Action performed successfully');
        } else {
            wp_send_json_error('Action failed');
        }
    }
}
