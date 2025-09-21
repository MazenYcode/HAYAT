<?php


function wpdocs_theme_name_scripts()
{
    wp_enqueue_style('tailwind_css', "https://unpkg.com/tailwindcss@1.9.6/dist/tailwind.min.css");
    wp_enqueue_style('hayat_css', get_template_directory_uri() . '/assets/css/hayat.css');
    wp_enqueue_style('aos_css', "https://unpkg.com/aos@2.3.1/dist/aos.css");
    wp_enqueue_style('swiper_css', "https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css");
    wp_enqueue_style('fontawesome_css', "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css");



    // JS
    wp_enqueue_script(
        'jquery_js',
        "https://code.jquery.com/jquery-3.7.1.min.js",
        array(),
        null,
        true
    );
    wp_enqueue_script(
        'aos_js',
        "https://unpkg.com/aos@2.3.1/dist/aos.js",
        array(),
        null,
        true
    );
    wp_enqueue_script(
        'swiper_js',
        "https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js",
        array(),
        null,
        true
    );
    wp_enqueue_script(
        'hayat_js',
        get_template_directory_uri() . '/assets/js/hayat.js',
        array(),
        null,
        true
    );
}

add_action('wp_enqueue_scripts', 'wpdocs_theme_name_scripts');

?>