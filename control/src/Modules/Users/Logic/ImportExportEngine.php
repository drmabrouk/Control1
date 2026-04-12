<?php

namespace Control\Modules\Users\Logic;

class ImportExportEngine {
	/**
	 * Export users to CSV.
	 *
	 * @param array $users Array of WP_User objects.
	 * @return string CSV content.
	 */
	public function export_to_csv( $users ) {
		$output = fopen( 'php://temp', 'r+' );
		
		// Add BOM for Excel UTF-8 support
		fputs( $output, "\xEF\xBB\xBF" );

		// Header
		fputcsv( $output, [
			__( 'المعرف', 'control' ),
			__( 'اسم المستخدم', 'control' ),
			__( 'الاسم المعروض', 'control' ),
			__( 'البريد الإلكتروني', 'control' ),
			__( 'الدور', 'control' ),
			__( 'تاريخ التسجيل', 'control' ),
		] );

		foreach ( $users as $user ) {
			fputcsv( $output, [
				$user->ID,
				$user->user_login,
				$user->display_name,
				$user->user_email,
				implode( ', ', $user->roles ),
				$user->user_registered,
			] );
		}

		rewind( $output );
		$csv = stream_get_contents( $output );
		fclose( $output );

		return $csv;
	}

	/**
	 * Import users from CSV.
	 * 
	 * @param string $file_path
	 * @return array Results summary.
	 */
	public function import_from_csv( $file_path ) {
		$results = [ 'success' => 0, 'errors' => 0, 'messages' => [] ];
		
		if ( ( $handle = fopen( $file_path, 'r' ) ) !== FALSE ) {
			// Skip BOM if present
			$bom = fread( $handle, 3 );
			if ( $bom != "\xEF\xBB\xBF" ) rewind( $handle );

			$header = fgetcsv( $handle ); // Skip header

			while ( ( $data = fgetcsv( $handle ) ) !== FALSE ) {
				if ( count( $data ) < 4 ) continue;

				$user_login = sanitize_user( $data[1] );
				$user_email = sanitize_email( $data[3] );
				$role       = !empty($data[4]) ? sanitize_text_field($data[4]) : 'subscriber';

				if ( email_exists( $user_email ) || username_exists( $user_login ) ) {
					$results['errors']++;
					continue;
				}

				$user_id = wp_insert_user( [
					'user_login' => $user_login,
					'user_email' => $user_email,
					'user_pass'  => wp_generate_password(),
					'role'       => $role,
				] );

				if ( is_wp_error( $user_id ) ) {
					$results['errors']++;
				} else {
					$results['success']++;
				}
			}
			fclose( $handle );
		}

		return $results;
	}
}
