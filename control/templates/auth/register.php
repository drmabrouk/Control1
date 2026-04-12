<div id="auth-register-mode" class="auth-mode">
    <h3>إنشاء حساب جديد</h3>
    <form id="control-register-form">
        <div id="registration-step-1">
            <div class="form-group">
                <label>الاسم الكامل</label>
                <input type="text" name="display_name" required />
            </div>
            <div class="form-group">
                <label>البريد الإلكتروني</label>
                <input type="email" name="user_email" required />
            </div>
            <div class="form-group">
                <label>كلمة المرور</label>
                <input type="password" name="user_pass" required />
            </div>
            <button type="button" id="next-to-otp" class="button button-primary full-width">التالي (تفعيل عبر OTP)</button>
        </div>

        <div id="registration-step-2" style="display:none;">
            <p>تم إرسال رمز التفعيل إلى بريدك الإلكتروني.</p>
            <div class="form-group">
                <label>رمز التحقق (OTP)</label>
                <input type="text" name="otp_code" maxlength="6" />
            </div>
            <button type="submit" class="button button-primary full-width">تأكيد التسجيل</button>
        </div>
    </form>
    <div class="auth-footer">
        <span>لديك حساب بالفعل؟ <a href="#" class="switch-mode" data-mode="login">تسجيل الدخول</a></span>
    </div>
</div>
