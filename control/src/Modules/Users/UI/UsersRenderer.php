<?php

namespace Control\Modules\Users\UI;

use Control\Modules\Users\Logic\UserEngine;

class UsersRenderer {
	/**
	 * @var UserEngine
	 */
	private $engine;

	public function __construct( UserEngine $engine ) {
		$this->engine = $engine;
	}

	/**
	 * Render the search and filter bar.
	 */
	public function render_search_bar() {
		?>
		<div class="control-users-filter-bar">
			<input type="text" id="user-search-input" placeholder="<?php echo esc_attr__( 'بحث بالمستخدم أو البريد الإلكتروني...', 'control' ); ?>" />
			<select id="user-role-filter">
				<option value=""><?php echo esc_html__( 'كل الأدوار', 'control' ); ?></option>
				<?php wp_dropdown_roles(); ?>
			</select>
			<select id="user-status-filter">
				<option value=""><?php echo esc_html__( 'كل الحالات', 'control' ); ?></option>
				<option value="active"><?php echo esc_html__( 'نشط', 'control' ); ?></option>
				<option value="restricted"><?php echo esc_html__( 'مقيد', 'control' ); ?></option>
				<option value="suspended"><?php echo esc_html__( 'موقوف', 'control' ); ?></option>
			</select>
			<button id="apply-user-filters" class="button"><?php echo esc_html__( 'تطبيق', 'control' ); ?></button>
		</div>
		<?php
	}

	/**
	 * Render the users list table.
	 *
	 * @param array $users Array of WP_User objects.
	 */
	public function render_list( $users, $total_users, $page = 1 ) {
		?>
		<div class="control-table-wrapper">
			<table class="control-users-table">
				<thead>
					<tr>
						<th><?php echo esc_html__( 'المستخدم', 'control' ); ?></th>
						<th><?php echo esc_html__( 'البريد الإلكتروني', 'control' ); ?></th>
						<th><?php echo esc_html__( 'الدور', 'control' ); ?></th>
						<th><?php echo esc_html__( 'تاريخ التسجيل', 'control' ); ?></th>
						<th><?php echo esc_html__( 'الحالة', 'control' ); ?></th>
						<th><?php echo esc_html__( 'الإجراءات', 'control' ); ?></th>
					</tr>
				</thead>
				<tbody id="control-users-list-body">
					<?php if ( empty( $users ) ) : ?>
						<tr>
							<td colspan="6"><?php echo esc_html__( 'لم يتم العثور على مستخدمين.', 'control' ); ?></td>
						</tr>
					<?php else : ?>
						<?php foreach ( $users as $user ) : ?>
							<?php $status = $this->engine->get_user_status( $user->ID ); ?>
							<tr data-user-id="<?php echo esc_attr( $user->ID ); ?>">
								<td><?php echo esc_html( $user->display_name ); ?> (<?php echo esc_html( $user->user_login ); ?>)</td>
								<td><?php echo esc_html( $user->user_email ); ?></td>
								<td><?php echo esc_html( implode( ', ', $user->roles ) ); ?></td>
								<td><?php echo esc_html( $user->user_registered ); ?></td>
								<td><span class="status-badge status-<?php echo esc_attr( $status ); ?>"><?php echo esc_html( $this->get_status_label( $status ) ); ?></span></td>
								<td class="user-actions">
									<button class="action-btn view-user" title="<?php echo esc_attr__( 'عرض', 'control' ); ?>">👁️</button>
									<button class="action-btn edit-user" title="<?php echo esc_attr__( 'تعديل', 'control' ); ?>">✏️</button>
									<button class="action-btn restrict-user" title="<?php echo esc_attr__( 'تقييد', 'control' ); ?>">🔒</button>
									<button class="action-btn delete-user" title="<?php echo esc_attr__( 'حذف', 'control' ); ?>">🗑️</button>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
		<?php
		$this->render_pagination( $total_users, $page );
	}

	/**
	 * Render pagination.
	 */
	private function render_pagination( $total_users, $page ) {
		$total_pages = ceil( $total_users / 10 );
		if ( $total_pages <= 1 ) return;
		?>
		<div class="control-pagination">
			<button class="pagination-btn prev" <?php disabled( $page, 1 ); ?> data-page="<?php echo $page - 1; ?>"><?php echo esc_html__( 'السابق', 'control' ); ?></button>
			<span class="page-info"><?php printf( esc_html__( 'صفحة %d من %d', 'control' ), $page, $total_pages ); ?></span>
			<button class="pagination-btn next" <?php disabled( $page, $total_pages ); ?> data-page="<?php echo $page + 1; ?>"><?php echo esc_html__( 'التالي', 'control' ); ?></button>
		</div>
		<?php
	}

	private function get_status_label( $status ) {
		$labels = [
			'active'     => __( 'نشط', 'control' ),
			'restricted' => __( 'مقيد', 'control' ),
			'suspended'  => __( 'موقوف', 'control' ),
		];
		return $labels[ $status ] ?? $status;
	}
}
