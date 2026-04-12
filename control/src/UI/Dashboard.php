<?php

namespace Control\UI;

use Control\Core\Plugin;

class Dashboard {
	/**
	 * Initialize UI hooks.
	 */
	public function init() {
		add_shortcode( 'control_dashboard', [ $this, 'render_shortcode' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ] );
	}

	/**
	 * Enqueue dashboard assets.
	 */
	public function enqueue_assets() {
		// Only enqueue if the shortcode is present on the page (simple check)
		global $post;
		if ( is_a( $post, 'WP_Post' ) && has_shortcode( $post->post_content, 'control_dashboard' ) ) {
			wp_enqueue_style( 'control-dashboard-css', CONTROL_PLUGIN_URL . 'assets/css/dashboard.css', [], '1.0.0' );
			wp_enqueue_script( 'control-dashboard-js', CONTROL_PLUGIN_URL . 'assets/js/dashboard.js', [ 'jquery' ], '1.0.0', true );
			wp_localize_script( 'control-dashboard-js', 'controlData', [
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'control_dashboard_nonce' ),
				'confirmDelete' => __( 'هل أنت متأكد من حذف هذا المستخدم؟', 'control' ),
			] );
		}
	}

	/**
	 * Render the dashboard shortcode.
	 *
	 * @return string
	 */
	public function render_shortcode() {
		$modules = Plugin::get_instance()->get_modules();
		
		ob_start();
		?>
		<div class="control-dashboard-container">
			<aside class="control-sidebar">
				<h2><?php echo esc_html__( 'نظام التحكم', 'control' ); ?></h2>
				<ul>
					<?php foreach ( $modules as $module ) : ?>
						<li class="control-sidebar-item" data-module="<?php echo esc_attr( $module->get_id() ); ?>">
							<span class="label"><?php echo esc_html( $module->get_label() ); ?></span>
							<span class="status"><?php echo esc_html( $module->get_status() ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</aside>
			<main class="control-main-content">
				<div id="control-welcome-screen" class="control-welcome">
					<h1><?php echo esc_html__( 'مرحباً بك في نظام التحكم', 'control' ); ?></h1>
					<p><?php echo esc_html__( 'يرجى اختيار قسم من القائمة اليمنى للبدء.', 'control' ); ?></p>
				</div>
				<div id="control-module-display">
					<?php foreach ( $modules as $module ) : ?>
						<div class="control-module-section" id="module-<?php echo esc_attr( $module->get_id() ); ?>" style="display:none;">
							<?php echo $module->render(); ?>
						</div>
					<?php endforeach; ?>
				</div>
			</main>
		</div>
		<?php
		return ob_get_clean();
	}
}
