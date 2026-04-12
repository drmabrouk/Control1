<?php

namespace Control\Modules\Settings;

use Control\Core\ModuleInterface;

class SettingsModule implements ModuleInterface {
	public function get_id(): string {
		return 'settings';
	}

	public function get_label(): string {
		return __( 'الإعدادات', 'control' );
	}

	public function get_status(): string {
		return __( 'قيد التطوير', 'control' );
	}

	public function render(): string {
		return '<div>' . __( 'محتوى الإعدادات', 'control' ) . '</div>';
	}
}
