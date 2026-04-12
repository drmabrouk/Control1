<?php
namespace Control\Modules\Users\UI;

use Control\Modules\Users\Engine\Query;

class Renderer {
    public function render() {
        ob_start();
        ?>
        <div class="users-management-module">
            <!-- Search & Filter Header -->
            <div class="users-header-actions">
                <div class="search-box">
                    <input type="text" id="user-search-input" placeholder="بحث عن مستخدم (اسم، بريد...)" />
                </div>
                <div class="filter-actions">
                    <select id="filter-role">
                        <option value="">كل الأدوار</option>
                        <?php wp_dropdown_roles(); ?>
                    </select>
                    <select id="filter-status">
                        <option value="">كل الحالات</option>
                        <option value="active">نشط</option>
                        <option value="restricted">مقيد</option>
                        <option value="suspended">موقوف</option>
                    </select>
                    <input type="date" id="filter-date-start" placeholder="من تاريخ" />
                    <input type="date" id="filter-date-end" placeholder="إلى تاريخ" />

                    <div class="header-buttons">
                        <button id="add-user-btn" class="button button-primary">إضافة مستخدم</button>
                        <button id="import-users-btn" class="button">استيراد</button>
                        <button id="export-users-btn" class="button">تصدير</button>
                    </div>
                </div>
            </div>

            <!-- Users Table Container -->
            <div id="users-table-container">
                <?php $this->render_table(); ?>
            </div>

            <!-- Pagination Container -->
            <div id="users-pagination-container">
                <?php $this->render_pagination(); ?>
            </div>

            <!-- Modals Placeholders -->
            <div id="user-modal-container" style="display:none;"></div>
        </div>
        <?php
        return ob_get_clean();
    }

    public function render_table($paged = 1, $filters = [], $data = null) {
        if ($data === null) {
            $args = array_merge(['paged' => $paged], $filters);
            $data = Query::get_users($args);
        }

        include dirname(__FILE__, 5) . '/templates/users-table.php';
    }

    public function render_pagination($total_pages = 1, $current_page = 1) {
        include dirname(__FILE__, 5) . '/templates/users-pagination.php';
    }
}
