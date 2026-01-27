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

/**
 * Modify title parameters to use feature_title custom field if available
 */
add_filter('generate_get_the_title_parameters', 'setup_feature_title_parameters');
function setup_feature_title_parameters($params) {
    // Only modify on single posts/pages where we might have the custom field
    if (is_singular() && function_exists('get_field')) {
        $feature_title = get_field('feature_title');
        
        if (!empty($feature_title)) {
            // For single posts/pages
            if (is_singular()) {
                $params['before'] = sprintf(
                    '<h1 class="title entry-title"%s>',
                    'microdata' === generate_get_schema_type() ? ' itemprop="headline"' : ''
                );
                $params['after'] = '</h1>';
            }
        }
    }
    
    // Add 'title' class to all entry-title instances (whether feature_title exists or not)
    if (is_singular()) {
        $params['before'] = sprintf(
            '<h1 class="title entry-title"%s>',
            'microdata' === generate_get_schema_type() ? ' itemprop="headline"' : ''
        );
    } else {
        // For archive/blog pages
        $params['before'] = sprintf(
            '<h2 class="title entry-title"%2$s><a href="%1$s" rel="bookmark">',
            esc_url( get_permalink() ),
            'microdata' === generate_get_schema_type() ? ' itemprop="headline"' : ''
        );
    }
    
    return $params;
}

/**
 * Replace the actual title text with video_title, feature_title, or default title
 * Priority: video_title > feature_title > default title
 */
add_filter('the_title', 'setup_feature_title_text', 10, 2);
function setup_feature_title_text($title, $id = null) {
    // Only modify in the main query and in the loop
    if (!in_the_loop() || !is_main_query()) {
        return $title;
    }
    
    if (function_exists('get_field')) {
        // First check for video_title (highest priority)
        $video_title = get_field('video_title', $id);
        
        if (!empty($video_title)) {
            return $video_title;
        }
        
        // Then check for feature_title
        $feature_title = get_field('feature_title', $id);
        
        if (!empty($feature_title)) {
            return $feature_title;
        }
    }
    
    return $title;
}

/**
 * Replace default excerpt with video_summary, feature_summary, or default excerpt
 * Priority: video_summary > feature_summary > default excerpt
 */
add_filter('get_the_excerpt', 'setup_feature_summary_excerpt', 10, 2);
function setup_feature_summary_excerpt($excerpt, $post) {
    // Only modify in the main query and in the loop
    if (!in_the_loop() || !is_main_query()) {
        return $excerpt;
    }
    
    if (function_exists('get_field')) {
        // First check for video_summary (highest priority)
        $video_summary = get_field('video_summary', $post->ID);
        
        if (!empty($video_summary)) {
            return $video_summary;
        }
        
        // Then check for feature_summary
        $feature_summary = get_field('feature_summary', $post->ID);
        
        if (!empty($feature_summary)) {
            return $feature_summary;
        }
    }
    
    // Return default excerpt as fallback
    return $excerpt;
}

/**
 * Change post-image class to media class
 */
add_filter('generate_featured_image_output', 'setup_change_post_image_class');
function setup_change_post_image_class($output) {
    return str_replace('class="post-image"', 'class="media"', $output);
}