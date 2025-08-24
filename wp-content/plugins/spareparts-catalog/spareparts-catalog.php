<?php
/**
 * Plugin Name: Spare Parts Catalog (Starter)
 * Description: Lightweight product catalog for spare parts with categories, custom attributes, filters, and WhatsApp inquiry button. Theme-agnostic.
 * Version: 1.0.0
 * Author: Starter Kit by ChatGPT
 * License: GPL-2.0-or-later
 * Text Domain: spareparts
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'SPAREPARTS_VER', '1.0.0' );
define( 'SPAREPARTS_DIR', plugin_dir_path( __FILE__ ) );
define( 'SPAREPARTS_URL', plugin_dir_url( __FILE__ ) );

// Enqueue assets
add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_style( 'spareparts-catalog', SPAREPARTS_URL . 'assets/css/catalog.css', [], SPAREPARTS_VER );
});

// Register CPT and Taxonomy
add_action( 'init', function() {
    // Taxonomy
    register_taxonomy( 'part_category', 'spare_part', [
        'labels' => [
            'name' => __( 'Part Categories', 'spareparts' ),
            'singular_name' => __( 'Part Category', 'spareparts' ),
        ],
        'hierarchical' => true,
        'show_admin_column' => true,
        'rewrite' => [ 'slug' => 'parts' ],
        'show_in_rest' => true
    ]);

    // CPT
    register_post_type( 'spare_part', [
        'labels' => [
            'name' => __( 'Spare Parts', 'spareparts' ),
            'singular_name' => __( 'Spare Part', 'spareparts' ),
            'add_new_item' => __( 'Add New Spare Part', 'spareparts' ),
            'edit_item' => __( 'Edit Spare Part', 'spareparts' ),
        ],
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-hammer',
        'supports' => [ 'title', 'editor', 'thumbnail', 'custom-fields' ],
        'rewrite' => [ 'slug' => 'spare-parts' ],
        'show_in_rest' => true,
        'taxonomies' => [ 'part_category' ],
    ]);
});

// Meta fields registration
function spareparts_register_meta() {
    $fields = [
        'sp_code'   => 'text',
        'sp_model'  => 'text',
        'sp_brand'  => 'text',
        'sp_height' => 'text',
        'sp_width'  => 'text',
    ];
    foreach ( $fields as $key => $type ) {
        register_post_meta( 'spare_part', $key, [
            'type' => $type,
            'single' => true,
            'show_in_rest' => true,
            'sanitize_callback' => 'sanitize_text_field',
            'auth_callback' => function() { return current_user_can('edit_posts'); }
        ]);
    }
}
add_action( 'init', 'spareparts_register_meta' );

// Admin metaboxes (no ACF needed)
require_once SPAREPARTS_DIR . 'includes/meta-boxes.php';

// Settings page for WhatsApp number + template
add_action( 'admin_menu', function() {
    add_options_page(
        __( 'Spare Parts Catalog', 'spareparts' ),
        __( 'Spare Parts Catalog', 'spareparts' ),
        'manage_options',
        'spareparts-settings',
        'spareparts_render_settings'
    );
});

add_action( 'admin_init', function() {
    register_setting( 'spareparts_settings', 'sp_whatsapp_number', [ 'sanitize_callback' => 'sanitize_text_field' ] );
    register_setting( 'spareparts_settings', 'sp_whatsapp_template', [ 'sanitize_callback' => 'wp_kses_post' ] );

    if ( ! get_option( 'sp_whatsapp_template' ) ) {
        $default = "Hello, I'm interested in this product:%0AProduct Name: {{title}}%0ACategory: {{category}}%0AModel: {{model}}%0ABrand: {{brand}}%0ACode: {{code}}%0APlease send me more details.";
        add_option( 'sp_whatsapp_template', $default );
    }
});

function spareparts_render_settings() { ?>
    <div class="wrap">
        <h1><?php esc_html_e('Spare Parts Catalog Settings','spareparts'); ?></h1>
        <form method="post" action="options.php">
            <?php settings_fields( 'spareparts_settings' ); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="sp_whatsapp_number"><?php esc_html_e('WhatsApp Business Number (international format, digits only)','spareparts'); ?></label></th>
                    <td><input type="text" id="sp_whatsapp_number" name="sp_whatsapp_number" value="<?php echo esc_attr( get_option('sp_whatsapp_number','') ); ?>" class="regular-text" placeholder="e.g., 911234567890"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="sp_whatsapp_template"><?php esc_html_e('Prefilled Message Template','spareparts'); ?></label></th>
                    <td>
                        <textarea id="sp_whatsapp_template" name="sp_whatsapp_template" rows="6" class="large-text code"><?php echo esc_textarea( get_option('sp_whatsapp_template','') ); ?></textarea>
                        <p class="description">
                            <?php esc_html_e('Use placeholders: {{title}}, {{category}}, {{model}}, {{brand}}, {{code}}, {{url}}. Line breaks should be encoded as %0A.','spareparts'); ?>
                        </p>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
<?php }

// Helper to build WhatsApp link
function spareparts_build_whatsapp_link( $post_id = null ) {
    $post = get_post( $post_id ?: get_the_ID() );
    if ( ! $post || 'spare_part' !== $post->post_type ) return '';

    $number   = preg_replace( '/\D+/', '', get_option( 'sp_whatsapp_number', '' ) );
    if ( ! $number ) return '';

    $cats = wp_get_post_terms( $post->ID, 'part_category', [ 'fields' => 'names' ] );
    $cat  = $cats ? $cats[0] : '';

    $tpl = get_option( 'sp_whatsapp_template', '' );
    $repl = [
        '{{title}}'    => rawurlencode( html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ) ),
        '{{category}}' => rawurlencode( $cat ),
        '{{model}}'    => rawurlencode( get_post_meta( $post->ID, 'sp_model', true ) ),
        '{{brand}}'    => rawurlencode( get_post_meta( $post->ID, 'sp_brand', true ) ),
        '{{code}}'     => rawurlencode( get_post_meta( $post->ID, 'sp_code', true ) ),
        '{{url}}'      => rawurlencode( get_permalink( $post ) ),
    ];
    $msg = strtr( $tpl, $repl );

    $url = sprintf( 'https://wa.me/%s?text=%s', $number, $msg );
    return esc_url( $url );
}

// Shortcode: [sp_whatsapp_button label="Send Inquiry via WhatsApp"]
add_shortcode( 'sp_whatsapp_button', function( $atts = [] ) {
    $atts = shortcode_atts( [
        'label' => __( 'Send Inquiry via WhatsApp', 'spareparts' ),
        'class' => 'sp-wa-button'
    ], $atts, 'sp_whatsapp_button' );

    $link = spareparts_build_whatsapp_link();
    if ( ! $link ) return '';

    return sprintf( '<a href="%s" target="_blank" rel="noopener" class="%s">%s</a>', $link, esc_attr($atts['class']), esc_html($atts['label']) );
});

// Filtering on archive via GET params
add_action( 'pre_get_posts', function( $q ) {
    if ( is_admin() || ! $q->is_main_query() ) return;
    if ( $q->is_post_type_archive( 'spare_part' ) || $q->is_tax( 'part_category' ) ) {
        $meta_query = [];
        foreach ( ['sp_code'=>'code','sp_model'=>'model','sp_brand'=>'brand'] as $meta_key => $get_key ) {
            if ( ! empty( $_GET[$get_key] ) ) {
                $meta_query[] = [
                    'key'     => $meta_key,
                    'value'   => sanitize_text_field( wp_unslash( $_GET[$get_key] ) ),
                    'compare' => 'LIKE'
                ];
            }
        }
        if ( $meta_query ) {
            $q->set( 'meta_query', $meta_query );
        }
        if ( ! empty( $_GET['category'] ) ) {
            $q->set( 'tax_query', [[
                'taxonomy' => 'part_category',
                'field'    => 'slug',
                'terms'    => sanitize_text_field( wp_unslash( $_GET['category'] ) )
            ]]);
        }
        $q->set( 'posts_per_page', 12 );
    }
});

// Load template overrides
add_filter( 'template_include', function( $template ) {
    if ( is_post_type_archive( 'spare_part' ) ) {
        $tpl = SPAREPARTS_DIR . 'templates/archive-spare_part.php';
        if ( file_exists( $tpl ) ) return $tpl;
    } elseif ( is_singular( 'spare_part' ) ) {
        $tpl = SPAREPARTS_DIR . 'templates/single-spare_part.php';
        if ( file_exists( $tpl ) ) return $tpl;
    }
    return $template;
});
