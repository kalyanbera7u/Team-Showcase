<?php
/**
 * WS Team Showcase Widget uninstall cleanup.
 *
 * Important: By default this plugin DOES NOT delete team members, taxonomies,
 * featured images, or dynamic field values on uninstall. This prevents accidental
 * data loss when someone deletes the plugin by mistake.
 *
 * If you ever want a full cleanup, add this line to wp-config.php before deleting:
 * define( 'WSTSW_DELETE_DATA_ON_UNINSTALL', true );
 */
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

if ( defined( 'WSTSW_DELETE_DATA_ON_UNINSTALL' ) && true === WSTSW_DELETE_DATA_ON_UNINSTALL ) {
    $posts = get_posts( array(
        'post_type'      => 'ws_team',
        'post_status'    => 'any',
        'posts_per_page' => -1,
        'fields'         => 'ids',
    ) );

    foreach ( $posts as $post_id ) {
        wp_delete_post( $post_id, true );
    }

    delete_option( 'wstsw_dynamic_fields' );
}

flush_rewrite_rules();
