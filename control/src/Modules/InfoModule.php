<?php
namespace Control\Modules;

class InfoModule implements ModuleInterface {
    public function get_id(): string {
        return 'dashboard';
    }
    public function get_label(): string {
        return 'لوحة المعلومات';
    }
    public function render(): string {
        return '<div class="module-placeholder">محتوى لوحة المعلومات (قيد التطوير)</div>';
    }
}
