<?php
namespace Control\UI;

class Sidebar {
    private $modules = [];

    public function __construct($modules = []) {
        $this->modules = $modules;
    }

    public function render() {
        ob_start();
        ?>
        <aside class="control-sidebar">
            <div class="sidebar-brand">
                <h2>CONTROL</h2>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <?php foreach ($this->modules as $module): ?>
                        <li class="nav-item" data-id="<?php echo esc_attr($module->get_id()); ?>">
                            <span class="nav-label"><?php echo esc_html($module->get_label()); ?></span>
                            <span class="nav-status">قيد التطوير</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </aside>
        <?php
        return ob_get_clean();
    }
}
