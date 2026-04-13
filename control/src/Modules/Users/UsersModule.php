<?php
namespace Control\Modules\Users;

use Control\Modules\ModuleInterface;
use Control\Modules\Users\UI\Renderer;
use Control\Modules\Users\Handlers\AjaxHandler;

class UsersModule implements ModuleInterface {
    public function __construct() {
        if (is_admin() || wp_doing_ajax()) {
            new AjaxHandler();
        }
    }

    public function get_id(): string {
        return 'users';
    }

    public function get_label(): string {
        return 'إدارة مستخدمي النظام';
    }

    public function render(): string {
        if (!current_user_can('manage_options')) {
            return '<div class="module-placeholder">عذراً، لا تملك الصلاحيات الكافية للوصول إلى هذه الصفحة.</div>';
        }

        $renderer = new Renderer();
        return $renderer->render();
    }
}
