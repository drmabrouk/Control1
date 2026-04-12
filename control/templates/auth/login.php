<div id="auth-login-mode" class="auth-mode">
    <h3>تسجيل الدخول</h3>
    <form id="control-login-form">
        <div class="form-group">
            <label>اسم المستخدم أو البريد الإلكتروني</label>
            <input type="text" name="user_login" required />
        </div>
        <div class="form-group">
            <label>كلمة المرور</label>
            <input type="password" name="user_password" required />
        </div>
        <button type="submit" class="button button-primary full-width">دخول</button>
    </form>
    <div class="auth-footer">
        <a href="#" class="switch-mode" data-mode="forgot">نسيت كلمة المرور؟</a>
        <span>ليس لديك حساب؟ <a href="#" class="switch-mode" data-mode="register">سجل الآن</a></span>
    </div>
</div>
