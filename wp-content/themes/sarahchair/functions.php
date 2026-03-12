<?php

// Register menus
function theme_menus() {
    register_nav_menus(array(
        'primary' => 'Primary Menu'
    ));
}

add_action('after_setup_theme', 'theme_menus');


// Load styles and scripts
function my_theme_scripts() {

    // Tailwind CDN
    wp_enqueue_script(
        'tailwind',
        'https://cdn.tailwindcss.com',
        array(),
        null,
        false
    );

    // Theme stylesheet
    wp_enqueue_style(
        'main-style',
        get_stylesheet_uri(),
        array(),
        '1.0'
    );
}

add_action('wp_enqueue_scripts', 'my_theme_scripts');

?>


<?php function sarahchair_register_menus() {
    register_nav_menus(array(
        'primary' => __('Primary Menu')
    ));
}

add_action('after_setup_theme', 'sarahchair_register_menus');?>