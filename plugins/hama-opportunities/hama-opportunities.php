<?php
/**
 * Plugin Name: Hama Opportunities Meta Sidebar
 * Description: إدارة فرص العمل 
 *  Version: 1.0
 * Author: Mazen 
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('enqueue_block_editor_assets', function () {
    wp_enqueue_script(
        'hama-opportunities-sidebar',
        plugin_dir_url(__FILE__) . 'sidebar.js',
        ['wp-plugins', 'wp-edit-post', 'wp-element', 'wp-components', 'wp-data', 'wp-block-editor'],
        filemtime(__DIR__ . '/sidebar.js'),
        true
    );

    wp_localize_script('hama-opportunities-sidebar', 'wpApiSettings', [
        'nonce' => wp_create_nonce('wp_rest'),
    ]);
});

function register_hama_opportunities_meta_fields()
{
    for ($i = 1; $i <= 3; $i++) {
        register_post_meta('page', "opportunity_{$i}_sector_title", [
            'show_in_rest' => true,
            'single' => true,
            'type' => 'string',
            'auth_callback' => function () {
                return current_user_can('edit_posts');
            },
        ]);
        register_post_meta('page', "opportunity_{$i}_paragraph_1", [
            'show_in_rest' => true,
            'single' => true,
            'type' => 'string',
            'auth_callback' => function () {
                return current_user_can('edit_posts');
            },
        ]);
        register_post_meta('page', "opportunity_{$i}_paragraph_2", [
            'show_in_rest' => true,
            'single' => true,
            'type' => 'string',
            'auth_callback' => function () {
                return current_user_can('edit_posts');
            },
        ]);
    }
}
add_action('init', 'register_hama_opportunities_meta_fields');