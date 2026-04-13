<?php
namespace Control\modules\auth;

use Control\modules\ModuleInterface;
use Control\modules\auth\UI\Renderer;
use Control\modules\auth\Handlers\AjaxHandler;

class AuthModule implements ModuleInterface {
    public function __construct() {
        if (wp_doing_ajax()) {
            new AjaxHandler();
        }
    }

    public function get_id(): string {
        return 'auth';
    }

    public function get_label(): string {
        return 'نظام المصادقة';
    }

    public function render(): string {
        if (is_user_logged_in()) {
            $redirect = current_user_can('manage_options') ?
                (get_permalink(get_page_by_path('control-dashboard')) ?: home_url('/control-dashboard')) :
                home_url();

            return '<script>window.location.href="' . esc_url($redirect) . '";</script>';
        }

        $renderer = new Renderer();
        return $renderer->render();
    }
}
