<?php
namespace Control\Modules;

class UsersModule implements ModuleInterface {
    public function get_id(): string {
        return 'users';
    }
    public function get_label(): string {
        return 'إدارة مستخدمي النظام';
    }
    public function render(): string {
        return '<div class="module-placeholder">محتوى إدارة المستخدمين (قيد التطوير)</div>';
    }
}
