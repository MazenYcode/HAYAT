<?php
/**
 * Plugin Name: Hama Services Meta Sidebar
 * Description: إدارة شرائح خدمات حماة
 *  Version: 1.0
 * Author: Mazen 
 */

add_action('enqueue_block_editor_assets', function () {
    wp_enqueue_script(
        'hama-services-sidebar',
        plugin_dir_url(__FILE__) . 'sidebar.js',
        array('wp-plugins', 'wp-edit-post', 'wp-element', 'wp-components', 'wp-data', 'wp-block-editor'),
        filemtime(__DIR__ . '/sidebar.js'),
        true
    );

    wp_localize_script('hama-services-sidebar', 'wpApiSettings', [
        'nonce' => wp_create_nonce('wp_rest'),
    ]);
});


function register_hama_services_meta_fields()
{
    $fields = ['title', 'description', 'image'];
    for ($i = 1; $i <= 6; $i++) {
        foreach ($fields as $field) {
            register_post_meta('page', "hama_service_{$i}_{$field}", [
                'show_in_rest' => true,
                'single' => true,
                'type' => 'string',
                'auth_callback' => function () {
                    return current_user_can('edit_posts');
                },
            ]);
        }
    }
}
add_action('init', 'register_hama_services_meta_fields');
