<?php
namespace Control\UI;

class Dashboard {
    private $modules;

    public function __construct($modules = []) {
        $this->modules = $modules;
    }

    public function render() {
        if (!is_user_logged_in()) {
            $auth = new \Control\Modules\Auth\AuthModule();
            return $auth->render();
        }

        ob_start();
        ?>
        <div id="control-dashboard" class="control-dashboard-container" dir="rtl">
            <?php $this->render_sidebar(); ?>
            <div class="control-content">
                <header class="control-header">
                    <h1 id="control-page-title">لوحة المعلومات</h1>
                </header>
                <main id="control-main-content" class="control-module-container">
                    <?php foreach($this->modules as $module): ?>
                        <div class="control-module-section" id="module-<?php echo esc_attr($module->get_id()); ?>" style="display: none;">
                            <?php echo $module->render(); ?>
                        </div>
                    <?php endforeach; ?>
                </main>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    private function render_sidebar() {
        $sidebar = new Sidebar($this->modules);
        echo $sidebar->render();
    }
}
