<?php
namespace Control\modules\dashboard;

class InfoModule implements ModuleInterface {
    public function get_id(): string {
        return 'dashboard';
    }
    public function get_label(): string {
        return 'لوحة المعلومات';
    }
    public function render(): string {
        ob_start();
        ?>
        <div class="control-dashboard-info">
            <div class="control-card">
                <h3>أهلاً بك في نظام التحكم</h3>
                <p>هذا هو الإطار الأساسي لإدارة نظامك. يمكنك استخدام القائمة الجانبية للوصول إلى الوحدات المختلفة.</p>
            </div>
            <div class="info-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                <div class="control-card">
                    <h4>إحصائيات المستخدمين</h4>
                    <p>عدد المستخدمين النشطين: <?php echo count_users()['total_users']; ?></p>
                </div>
                <div class="control-card">
                    <h4>حالة النظام</h4>
                    <p>النظام يعمل بشكل طبيعي وقيد التطوير.</p>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}
