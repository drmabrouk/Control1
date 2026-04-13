<?php
namespace Control\modules\users\Engine;

class ImportExport {
    public function export_to_csv($users) {
        $filename = 'users-export-' . date('Y-m-d') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $filename);

        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Username', 'Email', 'Roles', 'Registration Date', 'Status']);

        foreach ($users as $user) {
            $status = get_user_meta($user->ID, 'control_account_status', true) ?: 'active';
            fputcsv($output, [
                $user->ID,
                $user->user_login,
                $user->user_email,
                implode(', ', $user->roles),
                $user->user_registered,
                $status
            ]);
        }
        fclose($output);
        exit;
    }

    /**
     * Note: Full XLSX support requires the PhpSpreadsheet library.
     * This module is architected to handle XLSX once the dependency is installed via Composer.
     */
    public function import_from_xlsx($file_path) {
        // Placeholder for XLSX logic using PhpSpreadsheet
        return $this->import_from_csv($file_path);
    }

    public function import_from_csv($file_path) {
        if (!file_exists($file_path)) return false;

        $handle = fopen($file_path, 'r');
        $header = fgetcsv($handle); // ID, Username, Email, Roles, Registration Date, Status

        $count = 0;
        $handler = new \Control\modules\users\Handlers\ActionHandler();

        while (($data = fgetcsv($handle)) !== FALSE) {
            if (count($data) < 3) continue;

            $user_data = [
                'user_login' => $data[1],
                'user_email' => $data[2],
                'role'       => $data[3] ?? 'subscriber',
            ];

            // Duplicate detection
            if (username_exists($user_data['user_login']) || email_exists($user_data['user_email'])) {
                continue;
            }

            $user_id = $handler->create_user($user_data);
            if ($user_id) {
                if (!empty($data[5])) {
                    update_user_meta($user_id, 'control_account_status', sanitize_text_field($data[5]));
                }
                $count++;
            }
        }
        fclose($handle);
        return $count;
    }
}
