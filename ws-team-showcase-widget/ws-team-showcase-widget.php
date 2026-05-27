<?php
/**
 * Plugin Name: Team Showcase (Kalyan Bera)
 * Description: Personal Elementor Team Showcase widget with Team CPT, dynamic fields, AJAX filters, popup details, connect form popup, load more, pagination, and animations.
 * Version: 1.1.6
 * Author: Kalyan
 * Author URI: https://github.com/kalyanbera7u
 * Text Domain: ws-team-showcase-widget
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Elementor tested up to: 3.30
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'WSTSW_VERSION', '1.1.6' );
define( 'WSTSW_FILE', __FILE__ );
define( 'WSTSW_PATH', plugin_dir_path( __FILE__ ) );
define( 'WSTSW_URL', plugin_dir_url( __FILE__ ) );
define( 'WSTSW_OPTION_FIELDS', 'wstsw_dynamic_fields' );

require_once WSTSW_PATH . 'includes/cpt/class-team-cpt.php';
require_once WSTSW_PATH . 'includes/admin/class-field-builder.php';
require_once WSTSW_PATH . 'includes/ajax/class-team-ajax.php';
// The Elementor widget file extends Elementor\Widget_Base, so it must only be loaded
// after Elementor has loaded. Loading it too early can cause a critical error.

final class WSTSW_Plugin {
    private static $instance = null;

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );
        add_action( 'init', array( 'WSTSW_Team_CPT', 'register' ) );
        add_action( 'admin_menu', array( 'WSTSW_Field_Builder', 'admin_menu' ) );
        add_action( 'admin_init', array( 'WSTSW_Field_Builder', 'save_fields' ) );
        add_action( 'add_meta_boxes', array( 'WSTSW_Field_Builder', 'add_meta_boxes' ) );
        add_action( 'save_post_ws_team', array( 'WSTSW_Field_Builder', 'save_team_meta' ), 10, 2 );
        add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );
        add_action( 'elementor/widgets/register', array( $this, 'register_elementor_widget' ) );
        add_action( 'elementor/widgets/widgets_registered', array( $this, 'register_elementor_widget_legacy' ) );
        add_action( 'wp_ajax_wstsw_filter_team', array( 'WSTSW_Team_Ajax', 'filter_team' ) );
        add_action( 'wp_ajax_nopriv_wstsw_filter_team', array( 'WSTSW_Team_Ajax', 'filter_team' ) );
        add_action( 'admin_footer-plugins.php', array( $this, 'author_link_new_tab' ) );
        add_action( 'init', array( $this, 'raise_elementor_save_limits' ), 1 );
    }


    public function raise_elementor_save_limits() {
        if ( is_admin() ) {
            @ini_set( 'max_input_vars', '10000' );
            @ini_set( 'memory_limit', '512M' );
            @ini_set( 'post_max_size', '64M' );
        }
    }

    public function author_link_new_tab() {
        ?>
        <script>
        document.addEventListener('DOMContentLoaded',function(){
            document.querySelectorAll('tr[data-plugin*="ws-team-showcase-widget"] .plugin-version-author-uri a[href="https://github.com/kalyanbera7u"]').forEach(function(a){
                a.setAttribute('target','_blank');
                a.setAttribute('rel','noopener noreferrer');
            });
        });
        </script>
        <?php
    }

    public function load_textdomain() {
        load_plugin_textdomain( 'ws-team-showcase-widget', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
    }

    public function register_assets() {
        wp_register_style( 'wstsw-team-showcase', WSTSW_URL . 'assets/css/team-showcase.css', array(), WSTSW_VERSION );
        wp_register_script( 'wstsw-team-showcase', WSTSW_URL . 'assets/js/team-showcase.js', array( 'jquery' ), WSTSW_VERSION, true );
        wp_localize_script( 'wstsw-team-showcase', 'WSTSW_DATA', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'wstsw_nonce' ),
        ) );
    }

    public function register_elementor_widget( $widgets_manager ) {
        if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\\Elementor\\Widget_Base' ) ) {
            return;
        }

        if ( ! class_exists( 'WSTSW_Team_Showcase_Widget' ) ) {
            require_once WSTSW_PATH . 'includes/widgets/class-team-showcase-widget.php';
        }

        if ( class_exists( 'WSTSW_Team_Showcase_Widget' ) ) {
            $widgets_manager->register( new WSTSW_Team_Showcase_Widget() );
        }
    }

    public function register_elementor_widget_legacy() {
        if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\\Elementor\\Plugin' ) ) {
            return;
        }

        if ( ! class_exists( 'WSTSW_Team_Showcase_Widget' ) ) {
            require_once WSTSW_PATH . 'includes/widgets/class-team-showcase-widget.php';
        }

        if ( class_exists( 'WSTSW_Team_Showcase_Widget' ) ) {
            \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new WSTSW_Team_Showcase_Widget() );
        }
    }

    public static function activate() {
        WSTSW_Team_CPT::register();
        WSTSW_Field_Builder::maybe_add_default_fields();
        flush_rewrite_rules();
    }

    public static function deactivate() {
        flush_rewrite_rules();
    }
}

register_activation_hook( __FILE__, array( 'WSTSW_Plugin', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'WSTSW_Plugin', 'deactivate' ) );

WSTSW_Plugin::instance();
