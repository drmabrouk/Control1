<?php

namespace Control\Modules\Users\Handlers;

use Control\Modules\Users\Logic\UserEngine;
use Control\Modules\Users\UI\UsersRenderer;

class ActionHandler {
	private $engine;
	private $renderer;

	public function __construct( UserEngine $engine, UsersRenderer $renderer ) {
		$this->engine   = $engine;
		$this->renderer = $renderer;
	}

	public function init() {
		add_action( 'wp_ajax_control_fetch_users', [ $this, 'ajax_fetch_users' ] );
		add_action( 'wp_ajax_control_delete_user', [ $this, 'ajax_delete_user' ] );
		add_action( 'wp_ajax_control_restrict_user', [ $this, 'ajax_restrict_user' ] );
		add_action( 'wp_ajax_control_create_user', [ $this, 'ajax_create_user' ] );
		add_action( 'wp_ajax_control_get_user_info', [ $this, 'ajax_get_user_info' ] );
		add_action( 'wp_ajax_control_export_users', [ $this, 'ajax_export_users' ] );
		add_action( 'wp_ajax_control_update_user', [ $this, 'ajax_update_user' ] );
		add_action( 'wp_ajax_control_import_users', [ $this, 'ajax_import_users' ] );
		add_action( 'wp_ajax_control_system_export', [ $this, 'ajax_system_export' ] );
		add_action( 'wp_ajax_control_system_import', [ $this, 'ajax_system_import' ] );
	}

	public function ajax_system_export() {
		check_ajax_referer( 'control_dashboard_nonce', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) wp_die();

		$module = new \Control\Modules\ImportExport\ImportExportModule();
		$json = $module->export();

		header( 'Content-Type: application/json; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=system-export.json' );
		echo $json;
		exit;
	}

	public function ajax_system_import() {
		check_ajax_referer( 'control_dashboard_nonce', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error();

		if ( ! empty( $_FILES['config_json']['tmp_name'] ) ) {
			$json = file_get_contents( $_FILES['config_json']['tmp_name'] );
			$module = new \Control\Modules\ImportExport\ImportExportModule();
			if ( $module->import( $json ) ) {
				wp_send_json_success();
			}
		}
		wp_send_json_error();
	}

	public function ajax_import_users() {
		check_ajax_referer( 'control_dashboard_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( 'Unauthorized' );
		}

		if ( ! empty( $_FILES['users_csv']['tmp_name'] ) ) {
			$import_export = new \Control\Modules\Users\Logic\ImportExportEngine();
			$results = $import_export->import_from_csv( $_FILES['users_csv']['tmp_name'] );
			wp_send_json_success( $results );
		}

		wp_send_json_error( 'No file uploaded' );
	}

	public function ajax_export_users() {
		check_ajax_referer( 'control_dashboard_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Unauthorized' );
		}

		$engine = new \Control\Modules\Users\Logic\UserEngine();
		$import_export = new \Control\Modules\Users\Logic\ImportExportEngine();

		$query = $engine->get_users( [ 'number' => -1 ] );
		$csv = $import_export->export_to_csv( $query->get_results() );

		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=users-export.csv' );
		echo $csv;
		exit;
	}

	public function ajax_get_user_info() {
		check_ajax_referer( 'control_dashboard_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( 'Unauthorized' );
		}

		$user_id = isset( $_POST['user_id'] ) ? absint( $_POST['user_id'] ) : 0;
		$type    = isset( $_POST['type'] ) ? sanitize_text_field( $_POST['type'] ) : 'view';
		$user    = get_userdata( $user_id );

		if ( $user ) {
			ob_start();
			if ( 'view' === $type ) : ?>
				<h4><?php echo esc_html__( 'معلومات المستخدم', 'control' ); ?>: <?php echo esc_html( $user->display_name ); ?></h4>
				<p><strong><?php echo esc_html__( 'اسم المستخدم', 'control' ); ?>:</strong> <?php echo esc_html( $user->user_login ); ?></p>
				<p><strong><?php echo esc_html__( 'البريد الإلكتروني', 'control' ); ?>:</strong> <?php echo esc_html( $user->user_email ); ?></p>
				<p><strong><?php echo esc_html__( 'تاريخ التسجيل', 'control' ); ?>:</strong> <?php echo esc_html( $user->user_registered ); ?></p>
				<p><strong><?php echo esc_html__( 'الدور', 'control' ); ?>:</strong> <?php echo esc_html( implode( ', ', $user->roles ) ); ?></p>
			<?php else : ?>
				<h4><?php echo esc_html__( 'تعديل المستخدم', 'control' ); ?>: <?php echo esc_html( $user->user_login ); ?></h4>
				<form id="control-edit-user-form">
					<input type="hidden" name="user_id" value="<?php echo esc_attr( $user->ID ); ?>" />
					<div class="form-group">
						<label><?php echo esc_html__( 'البريد الإلكتروني', 'control' ); ?></label>
						<input type="email" name="user_email" value="<?php echo esc_attr( $user->user_email ); ?>" required />
					</div>
					<div class="form-group">
						<label><?php echo esc_html__( 'الدور', 'control' ); ?></label>
						<select name="role">
							<?php wp_dropdown_roles( $user->roles[0] ); ?>
						</select>
					</div>
					<button type="submit" class="button button-primary"><?php echo esc_html__( 'حفظ التغييرات', 'control' ); ?></button>
				</form>
			<?php endif;
			$html = ob_get_clean();
			wp_send_json_success( [ 'html' => $html ] );
		}

		wp_send_json_error();
	}

	public function ajax_update_user() {
		check_ajax_referer( 'control_dashboard_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( 'Unauthorized' );
		}

		$user_id    = absint( $_POST['user_id'] );
		$user_email = sanitize_email( $_POST['user_email'] );
		$role       = sanitize_text_field( $_POST['role'] );

		$result = wp_update_user( [
			'ID'         => $user_id,
			'user_email' => $user_email,
			'role'       => $role,
		] );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( $result->get_error_message() );
		}

		wp_send_json_success();
	}

	public function ajax_fetch_users() {
		check_ajax_referer( 'control_dashboard_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( 'Unauthorized' );
		}

		$page   = isset( $_POST['page'] ) ? absint( $_POST['page'] ) : 1;
		$search = isset( $_POST['search'] ) ? sanitize_text_field( $_POST['search'] ) : '';
		$role   = isset( $_POST['role'] ) ? sanitize_text_field( $_POST['role'] ) : '';
		$status = isset( $_POST['status'] ) ? sanitize_text_field( $_POST['status'] ) : '';

		$query = $this->engine->get_users( [
			'number' => 10,
			'offset' => ( $page - 1 ) * 10,
			'search' => $search,
			'role'   => $role,
			'status' => $status,
		] );

		ob_start();
		$this->renderer->render_list( $query->get_results(), $query->total_users, $page );
		$html = ob_get_clean();

		wp_send_json_success( [ 'html' => $html ] );
	}

	public function ajax_delete_user() {
		check_ajax_referer( 'control_dashboard_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( 'Unauthorized' );
		}

		$user_id = isset( $_POST['user_id'] ) ? absint( $_POST['user_id'] ) : 0;
		if ( $user_id && $user_id !== get_current_user_id() ) {
			require_once( ABSPATH . 'wp-admin/includes/user.php' );
			if ( wp_delete_user( $user_id ) ) {
				wp_send_json_success();
			}
		}

		wp_send_json_error();
	}

	public function ajax_restrict_user() {
		check_ajax_referer( 'control_dashboard_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( 'Unauthorized' );
		}

		$user_id = isset( $_POST['user_id'] ) ? absint( $_POST['user_id'] ) : 0;
		if ( $user_id ) {
			$current_status = $this->engine->get_user_status( $user_id );
			$new_status = ( $current_status === 'restricted' ) ? 'active' : 'restricted';
			$this->engine->set_user_status( $user_id, $new_status );
			wp_send_json_success( [ 'new_status' => $new_status ] );
		}

		wp_send_json_error();
	}

	public function ajax_create_user() {
		check_ajax_referer( 'control_create_user', 'control_nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( 'Unauthorized' );
		}

		$user_data = [
			'user_login' => sanitize_user( $_POST['user_login'] ),
			'user_email' => sanitize_email( $_POST['user_email'] ),
			'user_pass'  => ! empty( $_POST['user_pass'] ) ? $_POST['user_pass'] : wp_generate_password(),
			'role'       => sanitize_text_field( $_POST['role'] ),
		];

		$user_id = wp_insert_user( $user_data );

		if ( is_wp_error( $user_id ) ) {
			wp_send_json_error( $user_id->get_error_message() );
		}

		wp_send_json_success();
	}
}
