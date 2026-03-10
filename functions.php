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
 * Applying relatable time (human time difference) to date.
 *
 * < 7 days : relative  — "X hours ago" / "X days ago"
 * 7–8 days : "a week ago"
 * > 8 days : actual date (GP default output)
 */
add_filter( 'generate_post_date_output', 'setup_relative_post_date' );
function setup_relative_post_date( $output ) {
    $post_time = get_the_time( 'U' );
    $now       = current_time( 'timestamp' );
    $diff      = $now - $post_time;

    if ( $diff < WEEK_IN_SECONDS ) {
        return sprintf( '<span class="posted-on">%s ago</span> ', human_time_diff( $post_time, $now ) );
    }

    if ( $diff < WEEK_IN_SECONDS + DAY_IN_SECONDS ) {
        return '<span class="posted-on">a week ago</span> ';
    }

    return $output;
}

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
 * Enqueue lite-youtube-embed JS on the frontend
 */
add_action( 'wp_enqueue_scripts', 'setup_enqueue_scripts' );
function setup_enqueue_scripts() {
    wp_enqueue_script(
        'lite-youtube-embed',
        get_stylesheet_directory_uri() . '/js/lite-yt-embed.js',
        array(),
        '0.3.2',
        true
    );
}

/**
 * Extract a YouTube video ID from a URL or embed HTML string.
 * Handles: youtu.be/ID, ?v=ID, /embed/ID
 */
function setup_extract_youtube_id( $value ) {
    if ( preg_match( '/(?:youtu\.be\/|[?&]v=|\/embed\/)([a-zA-Z0-9_-]{11})/', $value, $m ) ) {
        return $m[1];
    }
    return '';
}

/**
 * Change post-image class to media class.
 * Also suppresses the GP featured image on archive/loop views for video posts
 * that have a video_embed field — replaced by the lite-youtube facade
 * (content-video-archive.php). generate_featured_image_output only runs on
 * non-singular views; single post featured image is disabled globally via
 * the Customizer.
 */
add_filter('generate_featured_image_output', 'setup_change_post_image_class');
function setup_change_post_image_class($output) {
    if (
        'video' === get_post_type() &&
        function_exists( 'get_field' ) &&
        ! empty( get_field( 'video_embed' ) )
    ) {
        return '';
    }
    return str_replace('class="post-image"', 'class="media"', $output);
}

/**
 * Override thumbnail ID with custom fields
 * Priority: feature_thumb > default thumbnail
 * (video_thumb disabled — see commented block below)
 *
 * Affects: has_post_thumbnail(), get_the_post_thumbnail(), and GP/gp-premium
 * featured images on regular posts. Video archive views suppress the featured
 * image via generate_featured_image_output; single post featured image is
 * disabled globally via the Customizer.
 */
add_filter('post_thumbnail_id', 'setup_override_thumbnail_id', 10, 2);
function setup_override_thumbnail_id($thumbnail_id, $post_id) {
    if (!function_exists('get_field')) {
        return $thumbnail_id;
    }

    $feature_thumb = get_field('feature_thumb', $post_id);
    if (!empty($feature_thumb) && isset($feature_thumb['ID'])) {
        return $feature_thumb['ID'];  // Highest priority
    }

    return $thumbnail_id;  // Falls back to WP thumbnail naturally
}
