<?php
/**
 * Plugin Name: Spare Parts MU Hardening
 * Description: Basic security & performance hardening loaded as an MU plugin.
 */

// Force HTTPS in admin
if ( ! defined('FORCE_SSL_ADMIN') ) define('FORCE_SSL_ADMIN', true);

// Remove WP version
add_filter('the_generator', '__return_empty_string');

// Disable XML-RPC for security (comment out if you need it)
add_filter('xmlrpc_enabled', '__return_false');

// Disable emojis
add_action('init', function() {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' );
    remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
    remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
    remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
});

// Set sensible image compression
add_filter( 'jpeg_quality', function() { return 82; });

// Add cache headers for static assets
add_action('wp_headers', function($headers) {
    $headers['Cache-Control'] = 'public, max-age=31536000';
    return $headers;
});
