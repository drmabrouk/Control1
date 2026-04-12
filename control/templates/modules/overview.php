<div class="module-header">
    <h2><?php _e('نظرة عامة', 'control'); ?></h2>
</div>
<div class="module-content">
    <div class="stats-grid">
        <div class="stat-card">
            <h3><?php _e('إجمالي المستخدمين', 'control'); ?></h3>
            <p><?php echo count_users()['total_users']; ?></p>
        </div>
        <!-- Add more stats as needed -->
    </div>
</div>
