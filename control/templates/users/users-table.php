<table class="control-table users-list">
    <thead>
        <tr>
            <th>المستخدم</th>
            <th>البريد الإلكتروني</th>
            <th>الدور</th>
            <th>تاريخ التسجيل</th>
            <th>الحالة</th>
            <th>الإجراءات</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($data['users'])): ?>
            <?php foreach ($data['users'] as $user): ?>
                <?php
                $status = get_user_meta($user->ID, 'control_account_status', true) ?: 'active';
                $status_label = ['active' => 'نشط', 'restricted' => 'مقيد', 'suspended' => 'موقوف'][$status];
                ?>
                <tr data-user-id="<?php echo esc_attr($user->ID); ?>">
                    <td>
                        <div class="user-info-cell">
                            <?php echo get_avatar($user->ID, 32); ?>
                            <span><?php echo esc_html($user->display_name); ?></span>
                        </div>
                    </td>
                    <td><?php echo esc_html($user->user_email); ?></td>
                    <td><?php echo esc_html(implode(', ', $user->roles)); ?></td>
                    <td><?php echo esc_html(date_i18n(get_option('date_format'), strtotime($user->user_registered))); ?></td>
                    <td><span class="status-badge status-<?php echo esc_attr($status); ?>"><?php echo esc_html($status_label); ?></span></td>
                    <td class="row-actions">
                        <button class="action-edit" title="تعديل"><i class="dashicons dashicons-edit"></i></button>
                        <button class="action-restrict" title="تقييد"><i class="dashicons dashicons-lock"></i></button>
                        <button class="action-delete" title="حذف"><i class="dashicons dashicons-trash"></i></button>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6" style="text-align:center;">لا يوجد مستخدمين مطابقين للبحث.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
