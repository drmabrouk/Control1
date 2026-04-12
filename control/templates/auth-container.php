<div id="control-auth-container" class="control-auth-card rtl">
    <div class="auth-header">
        <h2 id="auth-title"><?php _e('تسجيل الدخول', 'control'); ?></h2>
    </div>

    <div id="auth-message" class="auth-message"></div>

    <!-- Login Form -->
    <form id="control-login-form" class="auth-form">
        <div class="form-group">
            <label><?php _e('اسم المستخدم', 'control'); ?></label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label><?php _e('كلمة المرور', 'control'); ?></label>
            <input type="password" name="password" required>
        </div>
        <button type="submit"><?php _e('دخول', 'control'); ?></button>
        <div class="auth-links">
            <a href="#" id="show-register"><?php _e('إنشاء حساب جديد', 'control'); ?></a>
            <a href="#" id="show-recovery"><?php _e('نسيت كلمة المرور؟', 'control'); ?></a>
        </div>
    </form>

    <!-- Registration Form (Multi-step) -->
    <form id="control-register-form" class="auth-form hidden" data-step="1">
        <div class="step step-1">
            <div class="form-group">
                <label><?php _e('اسم المستخدم', 'control'); ?></label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label><?php _e('البريد الإلكتروني', 'control'); ?></label>
                <input type="email" name="email" required>
            </div>
            <button type="button" class="next-step"><?php _e('التالي', 'control'); ?></button>
        </div>
        <div class="step step-2 hidden">
            <div class="form-group">
                <label><?php _e('كلمة المرور', 'control'); ?></label>
                <input type="password" name="password" required>
            </div>
            <button type="submit"><?php _e('إتمام التسجيل', 'control'); ?></button>
            <button type="button" class="prev-step"><?php _e('رجوع', 'control'); ?></button>
        </div>
        <div class="auth-links">
            <a href="#" id="show-login"><?php _e('لديك حساب بالفعل؟ سجل دخولك', 'control'); ?></a>
        </div>
    </form>

    <!-- Recovery Form -->
    <form id="control-recovery-form" class="auth-form hidden">
        <div class="form-group">
            <label><?php _e('البريد الإلكتروني أو اسم المستخدم', 'control'); ?></label>
            <input type="text" name="user_data" required>
        </div>
        <button type="submit"><?php _e('إرسال رمز التحقق', 'control'); ?></button>
        <div class="auth-links">
            <a href="#" id="show-login-2"><?php _e('العودة لتسجيل الدخول', 'control'); ?></a>
        </div>
    </form>

    <!-- OTP Form -->
    <form id="control-otp-form" class="auth-form hidden">
        <input type="hidden" name="user_id" id="otp-user-id">
        <div class="form-group">
            <label><?php _e('رمز التحقق', 'control'); ?></label>
            <input type="text" name="otp" required>
        </div>
        <div class="form-group">
            <label><?php _e('كلمة المرور الجديدة', 'control'); ?></label>
            <input type="password" name="new_password" required>
        </div>
        <button type="submit"><?php _e('تغيير كلمة المرور', 'control'); ?></button>
    </form>
</div>
