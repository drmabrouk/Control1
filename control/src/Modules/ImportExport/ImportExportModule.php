<?php

namespace Control\Modules\ImportExport;

use Control\Core\ModuleInterface;

class ImportExportModule implements ModuleInterface {
	public function get_id(): string {
		return 'import_export';
	}

	public function get_label(): string {
		return __( 'استيراد وتصدير', 'control' );
	}

	public function get_status(): string {
		return __( 'جاهز', 'control' );
	}

	/**
	 * Export system configuration to JSON.
	 *
	 * @return string JSON string
	 */
	public function export(): string {
		$config = [
			'system_name' => 'Control',
			'version'     => '1.0.0',
			'modules'     => [
				'dashboard',
				'users',
				'settings',
				'import_export'
			],
			'settings'    => get_option( 'control_settings', [] ),
		];

		return json_encode( $config, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE );
	}

	/**
	 * Import system configuration from JSON.
	 *
	 * @param string $json_data
	 * @return bool
	 */
	public function import( string $json_data ): bool {
		$data = json_decode( $json_data, true );
		if ( json_last_error() !== JSON_ERROR_NONE ) {
			return false;
		}

		if ( isset( $data['settings'] ) ) {
			update_option( 'control_settings', $data['settings'] );
		}

		return true;
	}

	public function render(): string {
		ob_start();
		?>
		<div class="control-import-export">
			<h3><?php echo esc_html__( 'أدوات النظام', 'control' ); ?></h3>
			<div class="control-card">
				<h4><?php echo esc_html__( 'تصدير الإعدادات', 'control' ); ?></h4>
				<p><?php echo esc_html__( 'قم بتحميل ملف يحتوي على كافة إعدادات النظام الحالية.', 'control' ); ?></p>
				<button id="system-export-btn" class="button button-primary"><?php echo esc_html__( 'تحميل ملف التصدير', 'control' ); ?></button>
			</div>
			<div class="control-card" style="margin-top: 20px;">
				<h4><?php echo esc_html__( 'استيراد الإعدادات', 'control' ); ?></h4>
				<p><?php echo esc_html__( 'اختر ملف التصدير الذي قمت بتحميله سابقاً لاستعادة الإعدادات.', 'control' ); ?></p>
				<form id="system-import-form">
					<input type="file" name="config_json" accept=".json" required />
					<button type="submit" class="button"><?php echo esc_html__( 'بدء الاستيراد', 'control' ); ?></button>
				</form>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}
}
