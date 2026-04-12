<?php

namespace Control\Core;

/**
 * Plugin Activator
 */
class Activator {
    /**
     * Activate the plugin
     */
    public static function activate() {
        self::create_pages();
        flush_rewrite_rules();
    }

    /**
     * Create required pages
     */
    private static function create_pages() {
        $pages = [
            'control-dashboard' => [
                'title'   => 'Control Dashboard',
                'content' => '[control_dashboard]',
            ],
            'control-auth' => [
                'title'   => 'Authentication',
                'content' => '[control_auth]',
            ],
        ];

        foreach ($pages as $slug => $page) {
            $query = new \WP_Query([
                'post_type'      => 'page',
                'name'           => $slug,
                'posts_per_page' => 1,
                'post_status'    => 'publish',
            ]);

            if (!$query->have_posts()) {
                $page_id = wp_insert_post([
                    'post_title'   => $page['title'],
                    'post_content' => $page['content'],
                    'post_status'  => 'publish',
                    'post_type'    => 'page',
                    'post_name'    => $slug,
                ]);
                update_option('control_page_' . str_replace('-', '_', $slug), $page_id);
            } else {
                update_option('control_page_' . str_replace('-', '_', $slug), $query->posts[0]->ID);
            }
        }
    }
}
