<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

// Add meta box
add_action( 'add_meta_boxes', function() {
    add_meta_box(
        'spareparts_meta',
        __('Spare Part Attributes','spareparts'),
        'spareparts_meta_box_cb',
        'spare_part',
        'normal',
        'default'
    );
});

function spareparts_meta_box_cb( $post ) {
    wp_nonce_field( 'spareparts_save_meta', 'spareparts_meta_nonce' );
    $fields = [
        'sp_code'   => __('Unique Code','spareparts'),
        'sp_model'  => __('Model Compatibility','spareparts'),
        'sp_brand'  => __('Brand','spareparts'),
        'sp_height' => __('Height','spareparts'),
        'sp_width'  => __('Width','spareparts'),
    ];
    echo '<table class="form-table"><tbody>';
    foreach ( $fields as $key => $label ) {
        $val = get_post_meta( $post->ID, $key, true );
        printf(
            '<tr><th><label for="%1$s">%2$s</label></th><td><input type="text" class="regular-text" id="%1$s" name="%1$s" value="%3$s"></td></tr>',
            esc_attr($key),
            esc_html($label),
            esc_attr($val)
        );
    }
    echo '</tbody></table>';
}

// Save meta
add_action( 'save_post_spare_part', function( $post_id ) {
    if ( ! isset( $_POST['spareparts_meta_nonce'] ) || ! wp_verify_nonce( $_POST['spareparts_meta_nonce'], 'spareparts_save_meta' ) ) return;
    if ( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $keys = [ 'sp_code','sp_model','sp_brand','sp_height','sp_width' ];
    foreach ( $keys as $key ) {
        if ( isset( $_POST[$key] ) ) {
            update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[$key] ) ) );
        }
    }
});
