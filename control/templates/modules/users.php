<div class="module-header">
    <h2><?php _e('إدارة المستخدمين', 'control'); ?></h2>
</div>
<div class="module-content">
    <div class="user-controls">
        <input type="text" id="user-search" placeholder="<?php _e('بحث عن مستخدم...', 'control'); ?>">
        <select id="user-status-filter">
            <option value="all"><?php _e('جميع الحالات', 'control'); ?></option>
            <option value="active"><?php _e('نشط', 'control'); ?></option>
            <option value="restricted"><?php _e('مقيد', 'control'); ?></option>
            <option value="suspended"><?php _e('موقوف', 'control'); ?></option>
        </select>
    </div>

    <table class="control-table">
        <thead>
            <tr>
                <th><?php _e('اسم المستخدم', 'control'); ?></th>
                <th><?php _e('البريد الإلكتروني', 'control'); ?></th>
                <th><?php _e('الحالة', 'control'); ?></th>
                <th><?php _e('الإجراءات', 'control'); ?></th>
            </tr>
        </thead>
        <tbody id="user-table-body">
            <?php
            $users = get_users(['number' => 10]);
            foreach ($users as $user) {
                $status = get_user_meta($user->ID, 'control_account_status', true) ?: 'active';
                echo "<tr data-user-id='" . esc_attr($user->ID) . "'>";
                echo "<td>" . esc_html($user->user_login) . "</td>";
                echo "<td>" . esc_html($user->user_email) . "</td>";
                echo "<td><span class='status-badge " . esc_attr($status) . "'>" . esc_html($status) . "</span></td>";
                echo "<td>
                    <select class='change-status' data-id='" . esc_attr($user->ID) . "'>
                        <option value='active' " . selected($status, 'active', false) . ">" . esc_html__('نشط', 'control') . "</option>
                        <option value='restricted' " . selected($status, 'restricted', false) . ">" . esc_html__('مقيد', 'control') . "</option>
                        <option value='suspended' " . selected($status, 'suspended', false) . ">" . esc_html__('موقوف', 'control') . "</option>
                    </select>
                </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>
