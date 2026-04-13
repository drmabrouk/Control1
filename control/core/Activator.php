<?php
namespace Control\core;

class Activator {
    public static function activate() {
        // Create the dashboard page if it doesn't exist
        $page_slug = 'control-dashboard';
        $page_title = 'لوحة التحكم';
        $page_content = '[control_dashboard]';

        $page_check = get_posts([
            'name' => $page_slug,
            'post_type' => 'page',
            'post_status' => 'publish',
            'numberposts' => 1
        ]);

        if (empty($page_check)) {
            wp_insert_post([
                'post_type'    => 'page',
                'post_title'   => $page_title,
                'post_name'    => $page_slug,
                'post_content' => $page_content,
                'post_status'  => 'publish',
                'post_author'  => 1,
            ]);
        }

        // Create Auth Page
        $auth_slug = 'authentication';
        $auth_check = get_posts([
            'name' => $auth_slug,
            'post_type' => 'page',
            'post_status' => 'publish',
            'numberposts' => 1
        ]);

        if (empty($auth_check)) {
            wp_insert_post([
                'post_type'    => 'page',
                'post_title'   => 'تسجيل الدخول',
                'post_name'    => $auth_slug,
                'post_content' => '[control_auth]',
                'post_status'  => 'publish',
                'post_author'  => 1,
            ]);
        }
    }
}
