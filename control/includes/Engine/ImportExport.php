<?php
namespace Control\includes\Engine;

class ImportExport {
    /**
     * Export system configuration and data as a JSON string.
     */
    public function export_data(): string {
        $data = [
            'version' => '1.0.0',
            'timestamp' => time(),
            'settings' => get_option('control_settings', []),
            'modules_state' => get_option('control_modules_state', []),
        ];

        return json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Import system configuration from a JSON string.
     */
    public function import_data(string $json_data): bool {
        $data = json_decode($json_data, true);

        if (json_last_error() !== JSON_ERROR_NONE || !isset($data['version'])) {
            return false;
        }

        // Integrity checks and version mapping could be added here
        update_option('control_settings', $data['settings'] ?? []);
        update_option('control_modules_state', $data['modules_state'] ?? []);

        return true;
    }
}
