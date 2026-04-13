<?php
namespace Control\modules\users\Engine;

class Query {
    public static function get_users($args = []) {
        $defaults = [
            'number' => 10,
            'paged' => 1,
            'orderby' => 'registered',
            'order' => 'DESC',
            'search' => '',
            'role' => '',
            'meta_query' => []
        ];

        $params = wp_parse_args($args, $defaults);

        // Handle search
        if (!empty($params['search'])) {
            $params['search'] = '*' . $params['search'] . '*';
            $params['search_columns'] = ['user_login', 'user_email', 'display_name'];
        }

        // Handle Account Status (Custom meta)
        if (!empty($args['status'])) {
            $params['meta_query'][] = [
                'key' => 'control_account_status',
                'value' => $args['status'],
                'compare' => '='
            ];
        }

        // Handle Date Range
        if (!empty($args['date_start']) && !empty($args['date_end'])) {
            $params['date_query'] = [
                [
                    'after'     => $args['date_start'],
                    'before'    => $args['date_end'],
                    'inclusive' => true,
                ],
            ];
        }

        $params['offset'] = ($params['paged'] - 1) * $params['number'];

        $user_query = new \WP_User_Query($params);

        return [
            'users' => $user_query->get_results(),
            'total' => $user_query->get_total(),
            'pages' => ceil($user_query->get_total() / $params['number'])
        ];
    }
}
