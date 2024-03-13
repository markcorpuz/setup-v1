<?php
/**
 * GeneratePress child theme functions and definitions.
 *
 * Add your custom PHP in this file.
 * Only edit this file if you have direct access to it on your server (to fix errors if they happen).
 */


/**
 * Add css styles to wp editor
 */
add_filter( 'generate_editor_styles', function( $editor_styles ) {
    $editor_styles[] = 'style.css';

    return $editor_styles;
} );


/**
 * Get all necessary theme files
 */
$child_theme_dir = get_stylesheet_directory();

require_once $child_theme_dir . '/inc/spk-credit.php';