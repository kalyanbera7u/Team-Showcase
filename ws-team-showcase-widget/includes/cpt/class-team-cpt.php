<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class WSTSW_Team_CPT {
    public static function register() {
        register_post_type( 'ws_team', array(
            'labels' => array(
                'name'          => __( 'Team Members', 'ws-team-showcase-widget' ),
                'singular_name' => __( 'Team Member', 'ws-team-showcase-widget' ),
                'add_new_item'  => __( 'Add New Team Member', 'ws-team-showcase-widget' ),
                'edit_item'     => __( 'Edit Team Member', 'ws-team-showcase-widget' ),
            ),
            'public'       => true,
            'show_ui'      => true,
            'show_in_menu' => true,
            'menu_icon'    => 'dashicons-groups',
            'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
            'has_archive'  => true,
            'rewrite'      => array( 'slug' => 'team' ),
        ) );

        $taxes = array(
            'ws_team_department' => array( 'Department', 'Departments', 'department' ),
            'ws_team_location'   => array( 'Location', 'Locations', 'team-location' ),
            'ws_team_type'       => array( 'Team Type', 'Team Types', 'team-type' ),
            'ws_team_skill'      => array( 'Skill', 'Skills', 'team-skill' ),
        );

        foreach ( $taxes as $tax => $data ) {
            register_taxonomy( $tax, 'ws_team', array(
                'labels' => array(
                    'name'          => __( $data[1], 'ws-team-showcase-widget' ),
                    'singular_name' => __( $data[0], 'ws-team-showcase-widget' ),
                ),
                'public'            => true,
                'hierarchical'      => true,
                'show_admin_column' => true,
                'rewrite'           => array( 'slug' => $data[2] ),
            ) );
        }
    }
}
