<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class WSTSW_Team_Ajax {
    public static function filter_team() {
        check_ajax_referer( 'wstsw_nonce', 'nonce' );
        $settings = isset( $_POST['settings'] ) ? json_decode( wp_unslash( $_POST['settings'] ), true ) : array();
        $page     = max( 1, absint( $_POST['page'] ?? 1 ) );
        $term     = sanitize_text_field( wp_unslash( $_POST['term'] ?? '' ) );
        $search   = sanitize_text_field( wp_unslash( $_POST['search'] ?? '' ) );

        if ( ! class_exists( 'WSTSW_Team_Showcase_Widget' ) && defined( 'WSTSW_PATH' ) && class_exists( '\\Elementor\\Widget_Base' ) ) {
            require_once WSTSW_PATH . 'includes/widgets/class-team-showcase-widget.php';
        }

        if ( ! class_exists( 'WSTSW_Team_Showcase_Widget' ) ) {
            wp_send_json_error( array( 'message' => 'Elementor is required for WS Team Showcase AJAX rendering.' ), 400 );
        }

        $query = WSTSW_Team_Showcase_Widget::build_query_args( $settings, $page, $term, $search );
        $wpq = new WP_Query( $query );
        ob_start();
        WSTSW_Team_Showcase_Widget::render_cards_loop( $wpq, $settings );
        wp_send_json_success( array(
            'html'        => ob_get_clean(),
            'max_pages'   => (int) $wpq->max_num_pages,
            'found_posts' => (int) $wpq->found_posts,
            'page'        => $page,
        ) );
    }
}
