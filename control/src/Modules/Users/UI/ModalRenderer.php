<?php
namespace Control\Modules\Users\UI;

class ModalRenderer {
    public function render_create_form() {
        ob_start();
        ?>
        <div class="control-modal" id="create-user-modal">
            <div class="modal-content">
                <h3>إضافة مستخدم جديد</h3>
                <form id="create-user-form">
                    <div class="form-group">
                        <label>اسم المستخدم</label>
                        <input type="text" name="user_login" required />
                    </div>
                    <div class="form-group">
                        <label>البريد الإلكتروني</label>
                        <input type="email" name="user_email" required />
                    </div>
                    <div class="form-group">
                        <label>الدور</label>
                        <select name="role">
                            <?php wp_dropdown_roles(); ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>كلمة المرور (اختياري)</label>
                        <input type="password" name="user_pass" placeholder="اتركه فارغاً للتوليد التلقائي" />
                    </div>
                    <div class="modal-actions">
                        <button type="submit" class="button button-primary">إنشاء</button>
                        <button type="button" class="button cancel-modal">إلغاء</button>
                    </div>
                </form>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}
