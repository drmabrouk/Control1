jQuery(document).ready(function($) {
    function showMessage(msg, type) {
        $('#auth-message').text(msg).removeClass('error success').addClass(type).show();
    }

    // Navigation
    $('#show-register').click(function(e) {
        e.preventDefault();
        $('.auth-form').addClass('hidden');
        $('#control-register-form').removeClass('hidden');
        $('#auth-title').text('إنشاء حساب جديد');
    });

    $('#show-login, #show-login-2').click(function(e) {
        e.preventDefault();
        $('.auth-form').addClass('hidden');
        $('#control-login-form').removeClass('hidden');
        $('#auth-title').text('تسجيل الدخول');
    });

    $('#show-recovery').click(function(e) {
        e.preventDefault();
        $('.auth-form').addClass('hidden');
        $('#control-recovery-form').removeClass('hidden');
        $('#auth-title').text('استعادة كلمة المرور');
    });

    // Login Handle
    $('#control-login-form').submit(function(e) {
        e.preventDefault();
        const data = $(this).serialize() + '&action=control_login&nonce=' + control_auth.nonce;
        $.post(control_auth.ajax_url, data, function(res) {
            if (res.success) {
                window.location.href = res.data.redirect;
            } else {
                showMessage(res.data.message, 'error');
            }
        });
    });

    // Register Handle
    $('.next-step').click(function() {
        const form = $('#control-register-form');
        const data = form.serialize() + '&action=control_register&step=1&nonce=' + control_auth.nonce;
        $.post(control_auth.ajax_url, data, function(res) {
            if (res.success) {
                $('.step-1').addClass('hidden');
                $('.step-2').removeClass('hidden');
                form.attr('data-step', 2);
            } else {
                showMessage(res.data.message, 'error');
            }
        });
    });

    $('#control-register-form').submit(function(e) {
        e.preventDefault();
        const data = $(this).serialize() + '&action=control_register&step=2&nonce=' + control_auth.nonce;
        $.post(control_auth.ajax_url, data, function(res) {
            if (res.success) {
                window.location.href = res.data.redirect;
            } else {
                showMessage(res.data.message, 'error');
            }
        });
    });

    $('.prev-step').click(function() {
        $('.step-2').addClass('hidden');
        $('.step-1').removeClass('hidden');
        $('#control-register-form').attr('data-step', 1);
    });

    // Recovery Handle
    $('#control-recovery-form').submit(function(e) {
        e.preventDefault();
        const data = $(this).serialize() + '&action=control_recovery&nonce=' + control_auth.nonce;
        $.post(control_auth.ajax_url, data, function(res) {
            if (res.success) {
                $('#control-recovery-form').addClass('hidden');
                $('#control-otp-form').removeClass('hidden');
                $('#otp-user-id').val(res.data.user_id);
                showMessage(res.data.message, 'success');
            } else {
                showMessage(res.data.message, 'error');
            }
        });
    });

    $('#control-otp-form').submit(function(e) {
        e.preventDefault();
        const data = $(this).serialize() + '&action=control_verify_otp&nonce=' + control_auth.nonce;
        $.post(control_auth.ajax_url, data, function(res) {
            if (res.success) {
                showMessage(res.data.message, 'success');
                setTimeout(() => $('#show-login').click(), 2000);
            } else {
                showMessage(res.data.message, 'error');
            }
        });
    });
});
