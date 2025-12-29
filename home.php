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

            if ( generate_has_default_loop() ) {
                if ( have_posts() ) :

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

                    ?><section class="blog-loop"><?php

                    while ( have_posts() ) :

                        the_post();

                        if ( 'video' === get_post_type() ) {
                            generate_do_template_part( 'video-archive' );
                        } elseif ( has_post_format( 'video' ) ) {
                            generate_do_template_part( 'video-format' );
                        } elseif ( has_post_format( 'aside' ) ) {
                            generate_do_template_part( 'aside-format' );
                        } else {
                            generate_do_template_part( 'feature-archive' );
                        }

                    endwhile;

                    ?></section><?php

                    /**
                     * generate_after_loop hook.
                     *
                     * @since 2.3
                     */
                    do_action( 'generate_after_loop', 'archive' );

                else :

                    generate_do_template_part( 'none' );

                endif;
            }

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
