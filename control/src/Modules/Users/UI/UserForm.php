<?php

namespace Control\Modules\Users\UI;

class UserForm {
	/**
	 * Render the manual user creation form.
	 */
	public function render_create_form() {
		?>
		<div class="control-user-form-container control-card">
			<h4><?php echo esc_html__( 'إضافة مستخدم جديد يدوياً', 'control' ); ?></h4>
			<form id="control-create-user-form">
				<div class="form-group">
					<label for="new-user-login"><?php echo esc_html__( 'اسم المستخدم', 'control' ); ?></label>
					<input type="text" id="new-user-login" name="user_login" required />
				</div>
				<div class="form-group">
					<label for="new-user-email"><?php echo esc_html__( 'البريد الإلكتروني', 'control' ); ?></label>
					<input type="email" id="new-user-email" name="user_email" required />
				</div>
				<div class="form-group">
					<label for="new-user-role"><?php echo esc_html__( 'الدور', 'control' ); ?></label>
					<select id="new-user-role" name="role">
						<?php wp_dropdown_roles(); ?>
					</select>
				</div>
				<div class="form-group">
					<label for="new-user-pass"><?php echo esc_html__( 'كلمة المرور', 'control' ); ?></label>
					<input type="password" id="new-user-pass" name="user_pass" />
					<p class="description"><?php echo esc_html__( 'اتركه فارغاً للتوليد التلقائي.', 'control' ); ?></p>
				</div>
				<?php wp_nonce_field( 'control_create_user', 'control_nonce' ); ?>
				<button type="submit" class="button button-primary"><?php echo esc_html__( 'إنشاء المستخدم', 'control' ); ?></button>
			</form>
		</div>
		<?php
	}
}
