<div class="module-header">
    <h2><?php _e('إعدادات النظام', 'control'); ?></h2>
</div>
<div class="module-content">
    <form id="system-settings-form">
        <div class="form-group">
            <label><?php _e('اسم النظام', 'control'); ?></label>
            <input type="text" name="system_name" value="<?php echo get_option('control_system_name', 'Control System'); ?>">
        </div>
        <button type="submit" class="save-settings"><?php _e('حفظ التغييرات', 'control'); ?></button>
    </form>

    <hr>

    <div class="import-export-section">
        <h3><?php _e('تصدير واستيراد البيانات', 'control'); ?></h3>
        <button id="export-data" class="btn-secondary"><?php _e('تصدير الإعدادات', 'control'); ?></button>
        <div class="import-group">
            <input type="file" id="import-file" accept=".json">
            <button id="import-data" class="btn-secondary"><?php _e('استيراد البيانات', 'control'); ?></button>
        </div>
    </div>
</div>
