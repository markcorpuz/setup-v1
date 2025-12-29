<?php
/**
 * Add / reuse styles on wp editor
 */
add_filter('generate_editor_styles', function($editor_styles) {
    $editor_styles[] = 'style.css';
    return $editor_styles;
}, 50);

/**
 * Get all necessary theme files
 */
$child_theme_dir = get_stylesheet_directory();

require_once $child_theme_dir . '/inc/swp-credit.php';

/**
 * Add body css using acf custom field
 */
function setup_add_body_class($classes) {
    // Check if the ACF function exists
    if (function_exists('get_field')) {
        // Retrieve and sanitize the custom CSS class if it exists
        if ($custom_css_class = get_field('css_body')) {
            $classes[] = esc_attr($custom_css_class);
        }
    }
    return $classes;
}
add_filter('body_class', 'setup_add_body_class');

/**
 * Modify main query to include video post type on front page and blog
 */
function setup_modify_blog_query( $query ) {
    // Only modify the main query, not in admin
    if ( ! is_admin() && $query->is_main_query() ) {
        // Check if it's the front page OR the blog page
        if ( is_front_page() || is_home() ) {
            // Include both 'post' and 'video' post types
            $query->set( 'post_type', array( 'post', 'video' ) );
            $query->set( 'posts_per_page', 9 );
        }
    }
}
add_action( 'pre_get_posts', 'setup_modify_blog_query' );