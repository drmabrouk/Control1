<?php
namespace Control\Core;

use Control\UI\Dashboard;

class Plugin {
    private static $instance = null;
    private $modules = [];

    private function __construct() {
        $this->define_hooks();
        $this->load_modules();
    }

    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function define_hooks() {
        add_shortcode('control_dashboard', array($this, 'render_dashboard'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
    }

    private function load_modules() {
        $this->modules = [
            new \Control\Modules\InfoModule(),
            new \Control\Modules\UsersModule(),
            new \Control\Modules\SettingsModule(),
        ];
    }

    public function get_modules() {
        return $this->modules;
    }

    public function render_dashboard($atts) {
        $dashboard = new Dashboard($this->modules);
        return $dashboard->render();
    }

    public function enqueue_assets() {
        global $post;
        if ( is_a( $post, 'WP_Post' ) && has_shortcode( $post->post_content, 'control_dashboard') ) {
            wp_enqueue_style('control-dashboard', plugin_dir_url( dirname( __FILE__, 2 ) ) . 'assets/css/dashboard.css', array(), '1.0.0');
            wp_enqueue_script('control-dashboard', plugin_dir_url( dirname( __FILE__, 2 ) ) . 'assets/js/dashboard.js', array('jquery'), '1.0.0', true);
        }
    }

    public function run() {
        // Run logic
    }
}
