<?php
namespace Control\modules\auth\UI;

class Renderer {
    public function render() {
        ob_start();
        ?>
        <div id="control-auth-container" class="control-auth-wrapper">
            <div class="auth-box">
                <div class="auth-header">
                    <h2>CONTROL</h2>
                </div>

                <div id="auth-content-area">
                    <?php $this->render_login_form(); ?>
                </div>

                <div id="auth-message" class="auth-msg" style="display:none;"></div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    public function render_login_form() {
        include CONTROL_PATH . 'templates/auth/login.php';
    }

    public function render_registration_form() {
        include CONTROL_PATH . 'templates/auth/register.php';
    }

    public function render_forgot_password_form() {
        include CONTROL_PATH . 'templates/auth/forgot-password.php';
    }
}
