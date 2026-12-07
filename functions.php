<?php

/**
 * Maskinservice – funktioner och temainställningar.
 *
 * @package Maskinservice
 */


// Registrerar temats menyplatser.
function maskinservice_register_menus()
{
    register_nav_menus(
        array(
            'main-nav' => __('Huvudmeny', 'maskinservice'),
        )
    );
}
add_action('after_setup_theme', 'maskinservice_register_menus');


// Laddar temats stilmall och JavaScript.
function maskinservice_enqueue_assets()
{
    $version = wp_get_theme()->get('Version');

    wp_enqueue_style(
        'maskinservice-style',
        get_theme_file_uri('css/styles.css'),
        array(),
        $version
    );

    wp_enqueue_script(
        'maskinservice-main',
        get_theme_file_uri('js/main.js'),
        array(),
        $version,
        true
    );
}
add_action('wp_enqueue_scripts', 'maskinservice_enqueue_assets');