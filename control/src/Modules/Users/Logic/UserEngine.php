<?php

namespace Control\Modules\Users\Logic;

class UserEngine {
	/**
	 * Get users based on filters and pagination.
	 *
	 * @param array $args Filter and pagination arguments.
	 * @return \WP_User_Query
	 */
	public function get_users( $args = [] ) {
		$defaults = [
			'number'   => 10,
			'offset'   => 0,
			'orderby'  => 'user_registered',
			'order'    => 'DESC',
			'search'   => '',
			'role'     => '',
			'status'   => '', // Custom meta filter
		];

		$params = wp_parse_args( $args, $defaults );

		$query_args = [
			'number'  => $params['number'],
			'offset'  => $params['offset'],
			'orderby' => $params['orderby'],
			'order'   => $params['order'],
		];

		if ( ! empty( $params['search'] ) ) {
			$query_args['search']         = '*' . $params['search'] . '*';
			$query_args['search_columns'] = [ 'user_login', 'user_email', 'display_name' ];
		}

		if ( ! empty( $params['role'] ) ) {
			$query_args['role'] = $params['role'];
		}

		if ( ! empty( $params['status'] ) ) {
			$query_args['meta_query'] = [
				[
					'key'     => 'control_user_status',
					'value'   => $params['status'],
					'compare' => '=',
				],
			];
		}

		return new \WP_User_Query( $query_args );
	}

	/**
	 * Set user status.
	 *
	 * @param int    $user_id
	 * @param string $status
	 * @return bool
	 */
	public function set_user_status( $user_id, $status ) {
		return update_user_meta( $user_id, 'control_user_status', $status );
	}

	/**
	 * Get user status.
	 *
	 * @param int $user_id
	 * @return string
	 */
	public function get_user_status( $user_id ) {
		$status = get_user_meta( $user_id, 'control_user_status', true );
		return $status ?: 'active';
	}
}
