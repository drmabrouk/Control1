jQuery(document).ready(function($) {
    const authContent = $('#auth-content-area');
    const authMessage = $('#auth-message');

    function showMessage(msg, type = 'error') {
        authMessage.text(msg).removeClass('error success').addClass(type).fadeIn();
    }

    function hideMessage() {
        authMessage.hide();
    }

    // Switch between modes
    $(document).on('click', '.switch-mode', function(e) {
        e.preventDefault();
        const mode = $(this).data('mode');
        hideMessage();

        $.post(controlAuth.ajaxurl, {
            action: 'control_auth_switch',
            mode: mode
        }, function(response) {
            authContent.html(response);
        });
    });

    // Handle Login
    $(document).on('submit', '#control-login-form', function(e) {
        e.preventDefault();
        hideMessage();
        const data = $(this).serialize() + '&action=control_login&nonce=' + controlAuth.nonce;

        $.post(controlAuth.ajaxurl, data, function(response) {
            if (response.success) {
                showMessage('جاري تسجيل الدخول...', 'success');
                window.location.href = response.data.redirect === 'admin' ? controlAuth.dashboard_url : controlAuth.home_url;
            } else {
                showMessage(response.data);
            }
        });
    });

    // Handle Registration - Step 1 (Send OTP)
    $(document).on('click', '#next-to-otp', function() {
        hideMessage();
        const data = $('#control-register-form').serialize() + '&action=control_send_otp&nonce=' + controlAuth.nonce;

        $.post(controlAuth.ajaxurl, data, function(response) {
            if (response.success) {
                $('#registration-step-1').hide();
                $('#registration-step-2').fadeIn();
                showMessage(response.data, 'success');
            } else {
                showMessage(response.data);
            }
        });
    });

    // Handle Registration - Step 2 (Submit)
    $(document).on('submit', '#control-register-form', function(e) {
        e.preventDefault();
        hideMessage();
        const data = $(this).serialize() + '&action=control_register&nonce=' + controlAuth.nonce;

        $.post(controlAuth.ajaxurl, data, function(response) {
            if (response.success) {
                showMessage('تم التسجيل بنجاح! جاري التحويل...', 'success');
                window.location.href = controlAuth.home_url;
            } else {
                showMessage(response.data);
            }
        });
    });

    // Handle Forgot Password
    $(document).on('submit', '#control-forgot-form', function(e) {
        e.preventDefault();
        hideMessage();
        const data = $(this).serialize() + '&action=control_forgot&nonce=' + controlAuth.nonce;

        $.post(controlAuth.ajaxurl, data, function(response) {
            if (response.success) {
                showMessage(response.data, 'success');
            } else {
                showMessage(response.data);
            }
        });
    });
});
