<?php
/**
 * Theme bootstrap for magiclp.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Configurações básicas do tema.
 */
function magiclp_setup() {
    add_theme_support( 'title-tag' );

    add_theme_support( 'post-thumbnails' );

    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'editor-styles' );

    add_editor_style( 'assets/css/app.css' );

    register_nav_menus(
        array(
            'primary' => __( 'Primary Menu', 'magiclp' ),
        )
    );
}
add_action( 'after_setup_theme', 'magiclp_setup' );


function magiclp_enqueue_assets() {
    $theme      = wp_get_theme();
    $version    = $theme->get( 'Version' );
    $theme_uri  = get_theme_file_uri();

    // Tailwind.
    wp_enqueue_style(
        'magiclp-app',
        $theme_uri . '/assets/css/app.css',
        array(),
        $version
    );

    // JS
    // wp_enqueue_script(
    //     'magiclp-frontend',
    //     $theme_uri . '/assets/js/frontend.js',
    //     array(),
    //     $version,
    //     true
    // );
}
add_action( 'wp_enqueue_scripts', 'magiclp_enqueue_assets' );

// blocks
function magiclp_register_block_category( $categories, $post ) {
    $categories[] = array(
        'slug'  => 'magiclp',
        'title' => __( 'MagicLP Blocks', 'magiclp' ),
        'icon'  => null,
    );

    return $categories;
}
add_filter( 'block_categories_all', 'magiclp_register_block_category', 10, 2 );
