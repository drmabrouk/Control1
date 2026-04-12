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
        $renderer = new Renderer();
        return $renderer->render();
    }
}
