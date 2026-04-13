<?php
namespace Control\modules\settings;

class SettingsModule implements ModuleInterface {
    public function get_id(): string {
        return 'settings';
    }
    public function get_label(): string {
        return 'الإعدادات';
    }
    public function render(): string {
        if (!current_user_can('manage_options')) {
            return '<div class="module-placeholder">عذراً، لا تملك الصلاحيات الكافية للوصول إلى هذه الصفحة.</div>';
        }

        ob_start();
        ?>
        <div class="settings-module">
            <h3>إعدادات النظام</h3>
            <div class="settings-section">
                <h4>تصدير واستيراد البيانات</h4>
                <p>يمكنك تصدير تهيئة النظام الحالية أو استيراد ملف تهيئة جديد.</p>
                <div class="action-buttons">
                    <button class="button button-primary">تصدير الإعدادات</button>
                    <button class="button">استيراد الإعدادات</button>
                </div>
            </div>
            <div class="module-placeholder" style="margin-top: 20px;">
                محتوى الإعدادات الإضافية (قيد التطوير)
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}
