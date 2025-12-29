<?php
/**
 * The template for displaying posts within the loop.
 *
 * @package GeneratePress
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

$feature_id = get_the_ID();
$feature_id_url = get_permalink($feature_id);

$feature_post = function_exists('get_field') ? get_field('feature_post') : null;
$feature_source = function_exists('get_field') ? get_field('feature_source') : null;

$feature_title = function_exists('get_field') ? get_field('feature_title') : null;
$feature_summary = function_exists('get_field') ? get_field('feature_summary') : null;

$feature_thumb = function_exists('get_field') ? get_field('feature_thumb') : null;

// Prepare post classes
$post_classes = array();
if ( ! empty( $feature_thumb ) || has_post_thumbnail() ) {
    $post_classes[] = 'feature-thumb responsivearea';
} else {
    $post_classes[] = 'responsivearea';
}

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( $post_classes ); ?> <?php generate_do_microdata( 'article' ); ?>>
    <div class="inside-article">
        <?php
        /**
         * generate_before_content hook.
         *
         * @since 0.1
         *
         * @hooked generate_featured_page_header_inside_single - 10
         */
        do_action( 'generate_before_content' );

        /**
         * generate_after_entry_header hook.
         *
         * @since 0.1
         *
         * @hooked generate_post_image - 10
         */
        do_action( 'generate_after_entry_header' );

        $itemprop = '';

        if ( 'microdata' === generate_get_schema_type() ) {
            $itemprop = ' itemprop="text"';
        }

        /**
         * generate_before_content hook.
         *
         * @since 0.1
         *
         * @hooked generate_featured_page_header_inside_single - 10
         */
        do_action( 'generate_before_content' );

        // DYNAMIC FEATURE LINK

        $feature_dynamic_url = '';
        if (!empty($feature_source) && !empty($feature_post)) {
            $feature_dynamic_url = esc_url($feature_source);
        } elseif (!empty($feature_source)) {
            $feature_dynamic_url = esc_url($feature_source);
        } elseif (!empty($feature_post)) {
            $feature_dynamic_url = esc_url($feature_post);
        } else {
            $feature_dynamic_url = esc_url($feature_id_url);
        }

        // THUMBNAIL EXISTS
        if ( ! empty( $feature_thumb ) ) {
            // ACF feature_thumb takes priority
            $image_size = 'large';
            ?><div class="media"><a class="medialink" href="<?php echo $feature_dynamic_url; ?>"><?php
            echo wp_get_attachment_image( 
                $feature_thumb['ID'], 
                $image_size, 
                false, 
                array( 
                    'class' => 'featured-image',
                    'alt' => esc_attr( $feature_thumb['alt'] )
                ) 
            );
            ?></a></div><?php
        } elseif ( has_post_thumbnail() ) {
            ?><div class="media"><a class="medialink" href="<?php echo $feature_dynamic_url; ?>"><?php
            // Fallback to WordPress featured image
            the_post_thumbnail( 'large', array( 'class' => 'featured-image' ) );
            ?></a></div><?php
        }

        /**
         * generate_before_content hook.
         *
         * @since 0.1
         *
         * @hooked generate_featured_page_header_inside_single - 10
         */
        do_action( 'generate_before_content' );

        if ( generate_show_entry_header() ) :
            ?>
            <header <?php generate_do_attr( 'entry-header' ); ?>>
                <?php
                /**
                 * generate_before_entry_title hook.
                 *
                 * @since 0.1
                 */
                do_action( 'generate_before_entry_title' );

                // FEATURE TITLE (OR) WP TITLE
                if (!empty($feature_title)) {
                    ?><a class="titlelink" href="<?php echo $feature_dynamic_url; ?>"><div class="title nospace"><?php echo $feature_title; ?></div></a><?php
                } elseif ( generate_show_title() ) {
                    ?><a class="titlelink" href="<?php echo $feature_dynamic_url; ?>"><div class="title nospace"><?php the_title(); ?></div></a><?php
                }

                /**
                 * generate_after_entry_title hook.
                 *
                 * @since 0.1
                 *
                 * @hooked generate_post_meta - 10
                 */
                do_action( 'generate_after_entry_title' );
                ?>
            </header>
            <?php
        endif;

        /**
         * generate_after_entry_header hook.
         *
         * @since 0.1
         *
         * @hooked generate_post_image - 10
         */
        do_action( 'generate_after_entry_header' );

        $itemprop = '';

        if ( 'microdata' === generate_get_schema_type() ) {
            $itemprop = ' itemprop="text"';
        }

        if ( generate_show_excerpt() ) :

            // FEATURE SUMMARY (OR) WP EXCERPT
            if (!empty($feature_summary)) {
                ?><div class="summary nospace"><?php echo $feature_summary; ?></div><?php
            } elseif ( has_excerpt() ) {
                ?><div class="summary nospace"><?php the_excerpt(); ?></div><?php
            } else {}

        else : 

            ?>
            <div class="entry-content"<?php echo $itemprop; // phpcs:ignore -- No escaping needed. ?>>
                <?php
                the_content();

                wp_link_pages(
                    array(
                        'before' => '<div class="page-links">' . __( 'Pages:', 'generatepress' ),
                        'after'  => '</div>',
                    )
                );
                ?>
            </div>
            <?php

        endif;

        wp_link_pages(
            array(
                'before' => '<div class="page-links">' . __( 'Pages:', 'generatepress' ),
                'after'  => '</div>',
            )
        );

        /**
         * generate_after_entry_content hook.
         *
         * @since 0.1
         *
         * @hooked generate_footer_meta - 10
         */
        do_action( 'generate_after_entry_content' );

        /**
         * generate_after_content hook.
         *
         * @since 0.1
         */
        do_action( 'generate_after_content' );
        ?>
    </div>
</article>
