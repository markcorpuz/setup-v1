<?php
/**
 * The template for displaying Archive pages.
 *
 * @package GeneratePress
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

get_header(); ?>

    <div <?php generate_do_attr( 'content' ); ?>>
        <main <?php generate_do_attr( 'main' ); ?>>
            <?php
            /**
             * generate_before_main_content hook.
             *
             * @since 0.1
             */
            do_action( 'generate_before_main_content' );

            // Custom query to include both posts and video custom post type
            $paged = ( get_query_var( 'paged' ) ) ? absint( get_query_var( 'paged' ) ) : 1;

            $args = [
                'post_type' => ['post', 'video'],
                'posts_per_page' => 9,
                'paged' => $paged,
            ];

            $combined_query = new WP_Query( $args );

            if ( $combined_query->have_posts() ) :

                /**
                 * generate_archive_title hook.
                 *
                 * @since 0.1
                 *
                 * @hooked generate_archive_title - 10
                 */
                do_action( 'generate_archive_title' );

                /**
                 * generate_before_loop hook.
                 *
                 * @since 3.1.0
                 */
                do_action( 'generate_before_loop', 'archive' );

                ?><div class="blog-loop"><?php

                while ( $combined_query->have_posts() ) :
                    $combined_query->the_post();

                    if ( 'video' === get_post_type() ) {
                        generate_do_template_part( 'video-archive' );
                    } elseif ( has_post_format( 'video' ) ) {
                        remove_action( 'generate_after_entry_title', 'generate_post_meta' );
                        generate_do_template_part( 'video-format' );
                    } elseif ( has_post_format( 'aside' ) ) {
                        generate_do_template_part( 'aside-format' );
                    } else {
                        generate_do_template_part( 'feature-archive' );
                    }

                endwhile;

                ?></div><?php

                /**
                 * generate_after_loop hook.
                 *
                 * @since 2.3
                 */
                do_action( 'generate_after_loop', 'archive' );

            else :
                generate_do_template_part( 'none' );
            endif;

            // Reset post data
            wp_reset_postdata();

            /**
             * generate_after_main_content hook.
             *
             * @since 0.1
             */
            do_action( 'generate_after_main_content' );
            ?>
        </main>
    </div>

    <?php
    /**
     * generate_after_primary_content_area hook.
     *
     * @since 2.0
     */
    do_action( 'generate_after_primary_content_area' );

    generate_construct_sidebars();

    get_footer();
