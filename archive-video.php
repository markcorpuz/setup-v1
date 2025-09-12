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
        <main <?php generate_do_attr( 'main', array( 'class' => 'lead-large space-large grid-321 grid-gap-large ' ) ); ?>>
            <?php
            /**
             * generate_before_main_content hook.
             *
             * @since 0.1
             */
            do_action( 'generate_before_main_content' );

            if ( generate_has_default_loop() ) {

                // Exclude the most recent post
                $args = array(
                    'post_type' => 'video', // Specify the custom post type
                    'posts_per_page' => 9, // Get all posts
                );

                $query = new WP_Query( $args );

                if ( $query->have_posts() ) :

                    /**
                     * generate_archive_title hook.
                     *
                     * @since 0.1
                     *
                     * @hooked generate_archive_title - 10
                     */
                    //do_action( 'generate_archive_title' );

                    /**
                     * generate_before_loop hook.
                     *
                     * @since 3.1.0
                     */
                    do_action( 'generate_before_loop', 'archive' );

                    while ( $query->have_posts() ) : $query->the_post();

                        generate_do_template_part( 'videos' );

                    endwhile;
                    wp_reset_postdata();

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
