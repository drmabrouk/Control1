<?php
namespace Control\core;

class Loader {
    private $modules = [];

    public function __construct() {
        $this->load_modules();
    }

    private function load_modules() {
        $this->modules = [
            'dashboard' => new \Control\modules\dashboard\InfoModule(),
            'users'     => new \Control\modules\users\UsersModule(),
            'settings'  => new \Control\modules\settings\SettingsModule(),
        ];
    }

    public function get_modules() {
        return $this->modules;
    }

    public function init() {
        foreach ($this->modules as $module) {
            if (method_exists($module, 'init')) {
                $module->init();
            }
        }
    }
}
