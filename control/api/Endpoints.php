<?php
namespace Control\api;

class Endpoints {
    public function __construct() {
        add_action('rest_api_init', [$this, 'register_routes']);
    }

    public function register_routes() {
        register_rest_route('control/v1', '/module/(?P<id>[a-zA-Z0-9-]+)', [
            'methods' => 'GET',
            'callback' => [$this, 'get_module_content'],
            'permission_callback' => [$this, 'check_permission'],
        ]);
    }

    public function check_permission() {
        return is_user_logged_in();
    }

    public function get_module_content($request) {
        $id = $request['id'];
        $loader = new Loader();
        $modules = $loader->get_modules();

        if (isset($modules[$id])) {
            return [
                'success' => true,
                'html' => $modules[$id]->render(),
                'label' => $modules[$id]->get_label()
            ];
        }

        return new \WP_Error('module_not_found', 'Module not found', ['status' => 404]);
    }
}
