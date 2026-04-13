<?php
namespace Control\includes\UI;

class Sidebar {
    private $modules = [];

    public function __construct($modules = []) {
        $this->modules = $modules;
    }

    public function render() {
        $current_user = wp_get_current_user();
        ob_start();
        ?>
        <aside class="control-sidebar">
            <div class="sidebar-brand">
                <h2>CONTROL</h2>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <?php foreach ($this->modules as $module): ?>
                        <?php
                        // Simple capability check for sidebar visibility
                        if ($module->get_id() === 'users' || $module->get_id() === 'settings') {
                            if (!current_user_can('manage_options')) continue;
                        }
                        ?>
                        <li class="nav-item" data-id="<?php echo esc_attr($module->get_id()); ?>">
                            <i class="dashicons <?php echo $this->get_module_icon($module->get_id()); ?>"></i>
                            <span class="nav-label"><?php echo esc_html($module->get_label()); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </aside>
        <?php
        return ob_get_clean();
    }

    private function get_module_icon($id) {
        $icons = [
            'dashboard' => 'dashicons-dashboard',
            'users'     => 'dashicons-admin-users',
            'settings'  => 'dashicons-admin-generic',
            'auth'      => 'dashicons-lock'
        ];
        return $icons[$id] ?? 'dashicons-admin-plugins';
    }
}
