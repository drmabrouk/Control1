<?php

namespace Control\Modules\Dashboard;

use Control\Core\ModuleInterface;

class DashboardModule implements ModuleInterface {
	public function get_id(): string {
		return 'dashboard';
	}

	public function get_label(): string {
		return __( 'لوحة المعلومات', 'control' );
	}

	public function get_status(): string {
		return __( 'قيد التطوير', 'control' );
	}

	public function render(): string {
		return '<div>' . __( 'محتوى لوحة المعلومات', 'control' ) . '</div>';
	}
}
