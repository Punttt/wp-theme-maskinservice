<?php

/**
 * Maskinservice – funktioner och temainställningar.
 *
 * @package Maskinservice
 */


/**
 * Registrerar temats menyplatser.
 */
function maskinservice_register_menus()
{
    register_nav_menus(
        array(
            'main-nav' => __('Huvudmeny', 'maskinservice'),
        )
    );
}
add_action('after_setup_theme', 'maskinservice_register_menus');


/**
 * Laddar temats stilmall och JavaScript.
 */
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


/**
 * Aktiverar temastöd: sidtitel via WordPress och utvald bild.
 */
function maskinservice_theme_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'maskinservice_theme_setup');


/**
 * Aktiverar utdrag (excerpt) för sidor.
 */
function maskinservice_page_excerpt()
{
    add_post_type_support('page', 'excerpt');
}
add_action('init', 'maskinservice_page_excerpt');


/**
 * Registrerar temats widget-areor.
 */
function maskinservice_register_sidebars()
{
    register_sidebar(
        array(
            'name'          => __('Sidopanel nyheter', 'maskinservice'),
            'id'            => 'sidebar-news',
            'description'   => __('Visas bredvid en nyhetsartikel.', 'maskinservice'),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3>',
            'after_title'   => '</h3>',
        )
    );
    register_sidebar(
        array(
            'name'          => __('Sidopanel sidor', 'maskinservice'),
            'id'            => 'sidebar-page',
            'description'   => __('Visas bredvid innehållet på sidor med mallen Med sidomeny.', 'maskinservice'),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3>',
            'after_title'   => '</h3>',
        )
    );
}
add_action('widgets_init', 'maskinservice_register_sidebars');
