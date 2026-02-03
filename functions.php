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
    if (function_exists('get_field')) {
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
    if ( ! is_admin() && $query->is_main_query() ) {
        if ( is_front_page() || is_home() ) {
            $query->set( 'post_type', array( 'post', 'video' ) );
            $query->set( 'posts_per_page', 9 );
        }
    }
}
add_action( 'pre_get_posts', 'setup_modify_blog_query' );

/**
 * Modify title parameters to add 'title' class
 */
add_filter('generate_get_the_title_parameters', 'setup_feature_title_parameters');
function setup_feature_title_parameters($params) {
    if (is_singular()) {
        $params['before'] = sprintf(
            '<h1 class="title entry-title"%s>',
            'microdata' === generate_get_schema_type() ? ' itemprop="headline"' : ''
        );
    } else {
        $params['before'] = sprintf(
            '<h2 class="title entry-title"%2$s><a href="%1$s" rel="bookmark">',
            esc_url( get_permalink() ),
            'microdata' === generate_get_schema_type() ? ' itemprop="headline"' : ''
        );
    }
    
    return $params;
}

/**
 * Replace title text with custom fields
 * Priority: video_title > feature_title > default title
 */
add_filter('the_title', 'setup_feature_title_text', 10, 2);
function setup_feature_title_text($title, $id = null) {
    if (!in_the_loop() || !is_main_query()) {
        return $title;
    }
    
    if (function_exists('get_field')) {
        $video_title = get_field('video_title', $id);
        if (!empty($video_title)) {
            return $video_title;
        }
        
        $feature_title = get_field('feature_title', $id);
        if (!empty($feature_title)) {
            return $feature_title;
        }
    }
    
    return $title;
}

/**
 * Replace excerpt with custom fields
 * Priority: video_summary > feature_summary > default excerpt
 */
add_filter('get_the_excerpt', 'setup_feature_summary_excerpt', 10, 2);
function setup_feature_summary_excerpt($excerpt, $post) {
    if (!in_the_loop() || !is_main_query()) {
        return $excerpt;
    }
    
    if (function_exists('get_field')) {
        $video_summary = get_field('video_summary', $post->ID);
        if (!empty($video_summary)) {
            return $video_summary;
        }
        
        $feature_summary = get_field('feature_summary', $post->ID);
        if (!empty($feature_summary)) {
            return $feature_summary;
        }
    }
    
    return $excerpt;
}

/**
 * Change post-image class to media class
 */
add_filter('generate_featured_image_output', 'setup_change_post_image_class');
function setup_change_post_image_class($output) {
    return str_replace('class="post-image"', 'class="media"', $output);
}

/**
 * Override thumbnail ID with custom fields
 * Priority: feature_thumb > video_thumb > default thumbnail
 * 
 * This single filter handles all thumbnail functionality:
 * - has_post_thumbnail()
 * - get_the_post_thumbnail()
 * - GeneratePress featured images
 */
add_filter('post_thumbnail_id', 'setup_override_thumbnail_id', 10, 2);
function setup_override_thumbnail_id($thumbnail_id, $post_id) {
    if ($thumbnail_id) {
        return $thumbnail_id;
    }
    
    if (!function_exists('get_field')) {
        return $thumbnail_id;
    }
    
    $feature_thumb = get_field('feature_thumb', $post_id);
    if (!empty($feature_thumb) && isset($feature_thumb['ID'])) {
        return $feature_thumb['ID'];
    }
    
    /**
     * Temporarily disable display of video thumbnail
     * 
    $video_thumb = get_field('video_thumb', $post_id);
    if (!empty($video_thumb) && isset($video_thumb['ID'])) {
        return $video_thumb['ID'];
    }
    */
    
    return $thumbnail_id;
}