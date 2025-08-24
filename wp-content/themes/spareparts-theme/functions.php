<?php
if ( ! defined( 'ABSPATH' ) ) exit;
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style('sp-theme-style', get_stylesheet_uri(), [], '1.0');
});
add_theme_support('title-tag');
add_theme_support('post-thumbnails');
register_nav_menu('primary','Primary Menu');
