<?php

namespace Control\Modules\Users;

use Control\Core\ModuleInterface;
use Control\Modules\Users\Logic\UserEngine;
use Control\Modules\Users\Logic\ImportExportEngine;
use Control\Modules\Users\UI\UsersRenderer;
use Control\Modules\Users\UI\UserForm;
use Control\Modules\Users\Handlers\ActionHandler;

class UsersModule implements ModuleInterface {
	private $engine;
	private $renderer;
	private $form;
	private $action_handler;
	private $import_export;

	public function __construct() {
		$this->engine         = new UserEngine();
		$this->renderer       = new UsersRenderer( $this->engine );
		$this->form           = new UserForm();
		$this->import_export  = new ImportExportEngine();
		$this->action_handler = new ActionHandler( $this->engine, $this->renderer );
		
		$this->action_handler->init();
	}

	public function get_id(): string {
		return 'users';
	}

	public function get_label(): string {
		return __( 'إدارة مستخدمي النظام', 'control' );
	}

	public function get_status(): string {
		return __( 'نشط', 'control' );
	}

	public function render(): string {
		$query = $this->engine->get_users( [ 'number' => 10 ] );
		
		ob_start();
		?>
		<div class="control-users-module">
			<h3><?php echo esc_html( $this->get_label() ); ?></h3>
			
			<div class="control-tabs">
				<button class="tab-btn active" data-tab="list"><?php echo esc_html__( 'قائمة المستخدمين', 'control' ); ?></button>
				<button class="tab-btn" data-tab="create"><?php echo esc_html__( 'إضافة مستخدم', 'control' ); ?></button>
				<button class="tab-btn" data-tab="import-export"><?php echo esc_html__( 'استيراد / تصدير', 'control' ); ?></button>
			</div>

			<div class="tab-content" id="tab-list">
				<?php $this->renderer->render_search_bar(); ?>
				<div class="users-list-container">
					<?php $this->renderer->render_list( $query->get_results(), $query->total_users, 1 ); ?>
				</div>
			</div>

			<div class="tab-content" id="tab-create" style="display:none;">
				<?php $this->form->render_create_form(); ?>
			</div>

			<div class="tab-content" id="tab-import-export" style="display:none;">
				<div class="control-card">
					<h4><?php echo esc_html__( 'تصدير بيانات المستخدمين', 'control' ); ?></h4>
					<p><?php echo esc_html__( 'تصدير كافة المستخدمين الحاليين إلى ملف CSV.', 'control' ); ?></p>
					<button id="export-users-csv" class="button button-primary"><?php echo esc_html__( 'تصدير CSV', 'control' ); ?></button>
				</div>
				<div class="control-card" style="margin-top: 20px;">
					<h4><?php echo esc_html__( 'استيراد مستخدمين من CSV', 'control' ); ?></h4>
					<form id="import-users-form" enctype="multipart/form-data">
						<input type="file" name="users_csv" accept=".csv" required />
						<button type="submit" class="button"><?php echo esc_html__( 'بدء الاستيراد', 'control' ); ?></button>
					</form>
				</div>
			</div>

			<!-- Modal for View/Edit User (Placeholder) -->
			<div id="user-modal" class="control-modal" style="display:none;">
				<div class="control-modal-content">
					<span class="close-modal">&times;</span>
					<div id="user-modal-body"></div>
				</div>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}
}
