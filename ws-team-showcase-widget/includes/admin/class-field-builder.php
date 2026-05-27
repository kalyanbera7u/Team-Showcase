<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class WSTSW_Field_Builder {
    public static function field_types() {
        return array(
            'text'     => 'Text',
            'email'    => 'Email',
            'url'      => 'URL',
            'number'   => 'Number',
            'textarea' => 'Textarea',
            'wysiwyg'  => 'WYSIWYG Editor',
            'date'     => 'Date',
        );
    }

    public static function maybe_add_default_fields() {
        if ( get_option( WSTSW_OPTION_FIELDS ) ) { return; }
        update_option( WSTSW_OPTION_FIELDS, array(
            array( 'label' => 'Designation', 'key' => 'designation', 'type' => 'text' ),
            array( 'label' => 'Email', 'key' => 'email', 'type' => 'email' ),
            array( 'label' => 'Phone', 'key' => 'phone', 'type' => 'text' ),
            array( 'label' => 'Short Bio', 'key' => 'short_bio', 'type' => 'textarea' ),
            array( 'label' => 'Experience', 'key' => 'experience', 'type' => 'text' ),
        ) );
    }

    public static function get_fields() {
        self::maybe_add_default_fields();
        $fields = get_option( WSTSW_OPTION_FIELDS, array() );
        return is_array( $fields ) ? $fields : array();
    }

    public static function admin_menu() {
        add_submenu_page(
            'edit.php?post_type=ws_team',
            __( 'Team Field Builder', 'ws-team-showcase-widget' ),
            __( 'Field Builder', 'ws-team-showcase-widget' ),
            'manage_options',
            'wstsw-field-builder',
            array( __CLASS__, 'render_admin_page' )
        );
    }

    public static function save_fields() {
        if ( empty( $_POST['wstsw_fields_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wstsw_fields_nonce'] ) ), 'wstsw_save_fields' ) ) { return; }
        if ( ! current_user_can( 'manage_options' ) ) { return; }

        $labels = isset( $_POST['field_label'] ) ? array_map( 'sanitize_text_field', wp_unslash( $_POST['field_label'] ) ) : array();
        $keys   = isset( $_POST['field_key'] ) ? array_map( 'sanitize_key', wp_unslash( $_POST['field_key'] ) ) : array();
        $types  = isset( $_POST['field_type'] ) ? array_map( 'sanitize_key', wp_unslash( $_POST['field_type'] ) ) : array();
        $allowed = array_keys( self::field_types() );
        $fields = array();

        foreach ( $labels as $i => $label ) {
            $key = ! empty( $keys[$i] ) ? $keys[$i] : sanitize_key( $label );
            $type = in_array( $types[$i] ?? 'text', $allowed, true ) ? $types[$i] : 'text';
            if ( $label && $key ) {
                $fields[] = array( 'label' => $label, 'key' => $key, 'type' => $type );
            }
        }
        update_option( WSTSW_OPTION_FIELDS, $fields );
        add_action( 'admin_notices', function() { echo '<div class="notice notice-success"><p>Team fields saved.</p></div>'; } );
    }

    public static function render_admin_page() {
        $fields = self::get_fields();
        $types  = self::field_types();
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'WS Team Field Builder', 'ws-team-showcase-widget' ); ?></h1>
            <p>Create custom fields. These fields automatically appear in Team Member editor and the Elementor widget style/order controls.</p>
            <form method="post">
                <?php wp_nonce_field( 'wstsw_save_fields', 'wstsw_fields_nonce' ); ?>
                <table class="widefat striped" id="wstsw-fields-table">
                    <thead><tr><th>Label</th><th>Key</th><th>Type</th><th>Action</th></tr></thead>
                    <tbody>
                    <?php foreach ( $fields as $field ) : ?>
                        <tr>
                            <td><input class="regular-text" name="field_label[]" value="<?php echo esc_attr( $field['label'] ); ?>"></td>
                            <td><input class="regular-text" name="field_key[]" value="<?php echo esc_attr( $field['key'] ); ?>"></td>
                            <td><select name="field_type[]"><?php foreach ( $types as $k => $v ) : ?><option value="<?php echo esc_attr( $k ); ?>" <?php selected( $field['type'], $k ); ?>><?php echo esc_html( $v ); ?></option><?php endforeach; ?></select></td>
                            <td><button type="button" class="button wstsw-remove-row">Remove</button></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <p><button type="button" class="button" id="wstsw-add-field">Add Field</button> <button type="submit" class="button button-primary">Save Fields</button></p>
            </form>
        </div>
        <script>
        (function($){
            $('#wstsw-add-field').on('click', function(){
                $('#wstsw-fields-table tbody').append('<tr><td><input class="regular-text" name="field_label[]"></td><td><input class="regular-text" name="field_key[]"></td><td><select name="field_type[]"><?php foreach ( $types as $k => $v ) { echo '<option value="' . esc_attr( $k ) . '">' . esc_html( $v ) . '</option>'; } ?></select></td><td><button type="button" class="button wstsw-remove-row">Remove</button></td></tr>');
            });
            $(document).on('click','.wstsw-remove-row', function(){ $(this).closest('tr').remove(); });
        })(jQuery);
        </script>
        <?php
    }

    public static function add_meta_boxes() {
        add_meta_box( 'wstsw_member_details', 'Team Member Dynamic Fields', array( __CLASS__, 'render_meta_box' ), 'ws_team', 'normal', 'high' );
    }


    public static function social_platforms() {
        return array(
            'facebook'  => 'Facebook',
            'instagram' => 'Instagram',
            'linkedin'  => 'LinkedIn',
            'x'         => 'X / Twitter',
            'twitter'   => 'Twitter',
            'youtube'   => 'YouTube',
            'whatsapp'  => 'WhatsApp',
            'github'    => 'GitHub',
            'dribbble'  => 'Dribbble',
            'behance'   => 'Behance',
            'website'   => 'Website / External Link',
            'custom'    => 'Custom / External',
        );
    }

    public static function render_meta_box( $post ) {
        wp_nonce_field( 'wstsw_save_team_meta', 'wstsw_team_meta_nonce' );
        foreach ( self::get_fields() as $field ) {
            $key = '_wstsw_' . $field['key'];
            $value = get_post_meta( $post->ID, $key, true );
            echo '<p><label><strong>' . esc_html( $field['label'] ) . '</strong></label><br>';
            switch ( $field['type'] ) {
                case 'textarea':
                    echo '<textarea style="width:100%;min-height:80px" name="wstsw_meta[' . esc_attr( $field['key'] ) . ']">' . esc_textarea( $value ) . '</textarea>'; break;
                case 'wysiwyg':
                    wp_editor( $value, 'wstsw_' . esc_attr( $field['key'] ), array( 'textarea_name' => 'wstsw_meta[' . esc_attr( $field['key'] ) . ']', 'textarea_rows' => 6 ) ); break;
                default:
                    echo '<input style="width:100%" type="' . esc_attr( in_array( $field['type'], array( 'email', 'url', 'number', 'date' ), true ) ? $field['type'] : 'text' ) . '" name="wstsw_meta[' . esc_attr( $field['key'] ) . ']" value="' . esc_attr( $value ) . '">';
            }
            echo '</p>';
        }

        $platforms = self::social_platforms();
        $socials = get_post_meta( $post->ID, '_wstsw_social_links', true );
        $socials = is_array( $socials ) ? $socials : array();
        echo '<hr><h3>Social Links Repeater</h3>';
        echo '<p>Select the social platform and paste the profile URL. The frontend icon is selected automatically.</p>';
        echo '<table class="widefat striped" id="wstsw-social-table"><thead><tr><th style="width:220px">Platform</th><th>URL</th><th style="width:90px">Action</th></tr></thead><tbody>';
        foreach ( $socials as $i => $row ) {
            $platform = sanitize_key( $row['platform'] ?? 'website' );
            $url = esc_url( $row['url'] ?? '' );
            echo '<tr><td><select name="wstsw_social_links[' . esc_attr( $i ) . '][platform]">';
            foreach ( $platforms as $k => $label ) { echo '<option value="' . esc_attr( $k ) . '" ' . selected( $platform, $k, false ) . '>' . esc_html( $label ) . '</option>'; }
            echo '</select></td><td><input style="width:100%" type="url" name="wstsw_social_links[' . esc_attr( $i ) . '][url]" value="' . esc_attr( $url ) . '" placeholder="https://..."></td><td><button type="button" class="button wstsw-remove-social">Remove</button></td></tr>';
        }
        echo '</tbody></table><p><button type="button" class="button" id="wstsw-add-social">Add Social Link</button></p>';
        ?>
        <script>
        (function($){
            var platforms = <?php echo wp_json_encode( $platforms ); ?>;
            function platformOptions(){ var html=''; $.each(platforms,function(k,v){ html += '<option value="'+k+'">'+v+'</option>'; }); return html; }
            $(document).on('click','#wstsw-add-social',function(){
                var i = $('#wstsw-social-table tbody tr').length;
                $('#wstsw-social-table tbody').append('<tr><td><select name="wstsw_social_links['+i+'][platform]">'+platformOptions()+'</select></td><td><input style="width:100%" type="url" name="wstsw_social_links['+i+'][url]" placeholder="https://..."></td><td><button type="button" class="button wstsw-remove-social">Remove</button></td></tr>');
            });
            $(document).on('click','.wstsw-remove-social',function(){ $(this).closest('tr').remove(); });
        })(jQuery);
        </script>
        <?php
    }

    public static function save_team_meta( $post_id, $post ) {
        if ( empty( $_POST['wstsw_team_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wstsw_team_meta_nonce'] ) ), 'wstsw_save_team_meta' ) ) { return; }
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
        if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }

        $meta = isset( $_POST['wstsw_meta'] ) && is_array( $_POST['wstsw_meta'] ) ? wp_unslash( $_POST['wstsw_meta'] ) : array();
        foreach ( self::get_fields() as $field ) {
            $raw = $meta[ $field['key'] ] ?? '';
            if ( 'email' === $field['type'] ) { $value = sanitize_email( $raw ); }
            elseif ( 'url' === $field['type'] ) { $value = esc_url_raw( $raw ); }
            elseif ( 'wysiwyg' === $field['type'] ) { $value = wp_kses_post( $raw ); }
            else { $value = sanitize_textarea_field( $raw ); }
            update_post_meta( $post_id, '_wstsw_' . $field['key'], $value );
        }

        $social_input = isset( $_POST['wstsw_social_links'] ) && is_array( $_POST['wstsw_social_links'] ) ? wp_unslash( $_POST['wstsw_social_links'] ) : array();
        $allowed_platforms = array_keys( self::social_platforms() );
        $socials = array();
        foreach ( $social_input as $row ) {
            $platform = sanitize_key( $row['platform'] ?? 'website' );
            $url = esc_url_raw( $row['url'] ?? '' );
            if ( ! $url ) { continue; }
            if ( ! in_array( $platform, $allowed_platforms, true ) ) { $platform = 'website'; }
            $socials[] = array( 'platform' => $platform, 'url' => $url );
        }
        update_post_meta( $post_id, '_wstsw_social_links', $socials );
    }
}
