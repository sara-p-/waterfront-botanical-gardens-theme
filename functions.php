<?php

// Include helper scripts
require_once __DIR__ . '/inc/restrict-patterns.php';


// Header utility nav (front end + editor)
add_action( 'enqueue_block_assets', function () {
    $dir = get_stylesheet_directory();
    $uri = get_stylesheet_directory_uri();

    wp_enqueue_style(
        'header',
        $uri . '/assets/css/header.css',
        array(),
        filemtime( $dir . '/assets/css/header.css' )
    );
    wp_enqueue_style(
        'global',
        $uri . '/assets/css/global.css',
        array(),
        filemtime( $dir . '/assets/css/global.css' )
    );
    wp_enqueue_style(
        'search',
        $uri . '/assets/css/search.css',
        array(),
        filemtime( $dir . '/assets/css/search.css' )
    );
    wp_enqueue_style(
        'forminator-styling',
        $uri . '/assets/css/forminator-styling.css',
        array(),
        filemtime( $dir . '/assets/css/forminator-styling.css' )
    );
    wp_enqueue_style(
        'wordfly-form-styling',
        $uri . '/assets/css/wordfly-form-styling.css',
        array(),
        filemtime( $dir . '/assets/css/wordfly-form-styling.css' )
    );
    wp_enqueue_style(
        'mega-menu',
        $uri . '/assets/css/mega-menu.css',
        array(),
        filemtime( $dir . '/assets/css/mega-menu.css' )
    );
    wp_enqueue_style(
        'footer',
        $uri . '/assets/css/footer.css',
        array(),
        filemtime( $dir . '/assets/css/footer.css' )
    );
} );


// Add JS to preselect certain options on the Contact Form, based on the page the user is on
add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_script(
        'wbg-forminator-preselect',
        get_theme_file_uri( 'assets/js/forminator-preselect.js' ),
        array(),
        '1.0.0',
        array( 'in_footer' => true, 'strategy' => 'defer' )
    );
} );


/**
 * Insert inline SVG icons into Navigation links.
 * Add a class like "icon-leaf" to a link to load /icons/leaf.svg.
 */
function wbg_nav_icon( $html, $block ) {
    $classes = $block['attrs']['className'] ?? '';

    if ( ! preg_match( '/\bicon-([a-z0-9-]+)/', $classes, $m ) ) {
        return $html;
    }

    $file = get_theme_file_path( "assets/icons/{$m[1]}.svg" );
    if ( ! file_exists( $file ) ) {
        return $html;
    }

    $svg = '<span class="menu-icon" aria-hidden="true">' . file_get_contents( $file ) . '</span>';

    // Put the icon just inside the first link (or submenu toggle button).
    return preg_replace( '/(<(?:a|button)\b[^>]*>)/', '$1' . $svg, $html, 1 );
}
add_filter( 'render_block_core/navigation-link', 'wbg_nav_icon', 10, 2 );
add_filter( 'render_block_core/navigation-submenu', 'wbg_nav_icon', 10, 2 );


// Adding a shortcode for the date. For use in the footer for the copyright
add_shortcode( 'year', function() {
    return date_i18n( 'Y' );
} );