<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
define('RESTAURANT_MENU_DIR', get_template_directory());
define('RESTAURANT_MENU_DIR_URI', get_template_directory_uri());
/**
 * plugin constants
 ** RM_MENU_ITEM_CPT
 ** RM_MENU_CATEGORY_TAX
 *****RM_MENU_SLUG
 */
/**
 * Theme setup
 */
function restaurant_menu_setup() {

    add_theme_support( 'title-tag' );

    add_theme_support( 'post-thumbnails' );

    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );
    /*
     * Enable WordPress Custom Logo
     */
    add_theme_support( 'custom-logo', array(
        'height'      => 200,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'restaurant-menu' ),
    ) );
}
add_action( 'after_setup_theme', 'restaurant_menu_setup' );


/**
 * Load theme assets
 */
function restaurant_menu_assets() {

    /*
     * Bootstrap CSS
     */
    wp_enqueue_style(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css',
        array(),
        '5.3.8'
    );
    //fontawesome
    wp_enqueue_style(
        'fontawesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css',
        array(),
        '6.4.2'
    );

    /*
     * Theme stylesheet
     */
    wp_enqueue_style(
        'restaurant-menu-style',
        get_stylesheet_uri(),
        array( 'bootstrap' ),
        wp_get_theme()->get( 'Version' ).'--'.rand()
    );
    $demo = (bool)get_theme_mod('rm_demo', false);
    if ( $demo ) {
        wp_enqueue_style(
            'restaurant-menu-demo',
            RESTAURANT_MENU_DIR_URI . '/assets/css/demo.css',
            array( 'bootstrap' ),
            wp_get_theme()->get( 'Version' ).'-'.rand(),
        );
    }

    /*
     * design menu CSS
     */
    wp_enqueue_style(
        'restaurant-menu-custom',
        RESTAURANT_MENU_DIR_URI . '/assets/css/menu.css',
        array( 'bootstrap' ),
        wp_get_theme()->get( 'Version' ).'-'.rand(),
    );
    /*
     * mobile-language
     */
    wp_enqueue_style(
        'restaurant-mobile-lang',
        RESTAURANT_MENU_DIR_URI . '/assets/css/mobile-lang.css',
        array( 'bootstrap' ),
        wp_get_theme()->get( 'Version' ).'-'.rand(),
    );

    /*
     * Bootstrap JavaScript
     */
    wp_enqueue_script(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js',
        array(),
        '5.3.8',
        true
    );

    /*
     * Custom menu JavaScript
     */
    wp_enqueue_script(
        'restaurant-menu-js',
        RESTAURANT_MENU_DIR_URI . '/assets/js/menu.js',
        array( 'bootstrap' ),
        wp_get_theme()->get( 'Version' ).'-'.rand(),
        true
    );
    wp_enqueue_script(
        'restaurant-menu-lang',
        RESTAURANT_MENU_DIR_URI . '/assets/js/lang-switcher.js',
        array( 'bootstrap' ),
        wp_get_theme()->get( 'Version' ).'-'.rand(),
        true
    );
    // wp_enqueue_script(
    //     'restaurant-masonry',
    //     RESTAURANT_MENU_DIR_URI . '/assets/js/masonry.js',
    //     array( 'bootstrap' ),
    //     wp_get_theme()->get( 'Version' ).'-'.rand(),
    //     true
    // );
    
    /*
     * Christmas seasonal assets
     */
    $christmas = (bool) get_theme_mod( 'rm_christmas_mode', true );

    if ( $christmas ) {
        wp_enqueue_style(
            'restaurant-menu-christmas',
            RESTAURANT_MENU_DIR_URI . '/assets/css/christmas.css',
            array( 'restaurant-menu-custom' ),
            wp_get_theme()->get( 'Version' ).'-'.rand(),
        );

        wp_enqueue_script(
            'restaurant-menu-christmas',
            RESTAURANT_MENU_DIR_URI . '/assets/js/christmas.js',
            array(),
            wp_get_theme()->get( 'Version' ).'-'.rand(),
            true
        );
    }

}
add_action( 'wp_enqueue_scripts', 'restaurant_menu_assets' );



require_once RESTAURANT_MENU_DIR . '/inc/fn-customizer.php';
require_once RESTAURANT_MENU_DIR . '/inc/fn-md.php';
require_once RESTAURANT_MENU_DIR . '/inc/fn.php';
require_once RESTAURANT_MENU_DIR . '/inc/menu-data.php'; //shared data between designs
require_once RESTAURANT_MENU_DIR . '/inc/helper.php'; 
require_once RESTAURANT_MENU_DIR . '/inc/admin-columns.php'; 