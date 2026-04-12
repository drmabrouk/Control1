<div id="control-dashboard" class="rtl">
    <aside class="control-sidebar">
        <div class="sidebar-header">
            <h3><?php _e('لوحة التحكم', 'control'); ?></h3>
        </div>
        <nav class="sidebar-nav">
            <ul>
                <li><a href="#overview" class="active" data-module="overview"><span class="dashicons dashicons-dashboard"></span> <?php _e('نظرة عامة', 'control'); ?></a></li>
                <li><a href="#users" data-module="users"><span class="dashicons dashicons-users"></span> <?php _e('إدارة المستخدمين', 'control'); ?></a></li>
                <li><a href="#settings" data-module="settings"><span class="dashicons dashicons-admin-settings"></span> <?php _e('إعدادات النظام', 'control'); ?></a></li>
            </ul>
        </nav>
        <div class="sidebar-footer">
            <a href="<?php echo wp_logout_url(home_url()); ?>"><?php _e('تسجيل الخروج', 'control'); ?></a>
        </div>
    </aside>
    <main class="control-content">
        <div id="module-container">
            <!-- Dynamic Content Loaded Here -->
            <div class="loader-container">
                <div class="spinner"></div>
            </div>
        </div>
    </main>
</div>
