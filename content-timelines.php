<?php
/**
 * The template for displaying single posts.
 *
 * @package GeneratePress
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> <?php generate_do_microdata( 'article' ); ?>>
    <div class="inside-article">
        <div class="timeline-entry">
        <?php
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

                /**
                if ( generate_show_title() ) {
                    $params = generate_get_the_title_parameters();

                    the_title( $params['before'], $params['after'] );
                }
                */

                /**
                 * 
                 * Add relationships to profile
                 *
                 */
                $profile_posts = get_field('connect_profile');
                if( $profile_posts ): 
                    foreach( $profile_posts as $post ):

                        $profile_name = get_field('profile_name');
                        // Setup this post for WP functions (variable must be named $post).
                        setup_postdata($post); 
                            ?><div class="profile"><a class="link" href="<?php the_permalink(); ?>"><svg class="avatar" id="" enable-background="new 0 0 512.003 512.003" height="512" viewBox="0 0 512.003 512.003" width="512" xmlns="http://www.w3.org/2000/svg"><g><path d="m263.659 250.76h-116.89v-17.25c0-37.81 21.48-70.7 52.89-87.11-39.762-39.502-11.339-109.061 45.331-108.93 56.657-.131 85.082 69.442 45.319 108.93 26.44 13.81 45.84 39.3 51.32 69.57 49.479-8.209 102.143 8.955 136.69 41.73.49-2.42.74-4.92.74-7.47v-212.24c0-20.95-17.05-37.99-38-37.99h-392.15c-20.95 0-38 17.04-38 37.99v212.24c0 20.95 17.05 38 38 38h15v67.47h27.83l65.09-67.47h72.99c9.3-14.17 20.73-26.81 33.84-37.47z"/><path d="m177.969 220.76h134.03c-15.392-73.581-118.671-73.519-134.03 0z"/><path d="m278.899 101.38c0-18.7-15.21-33.91-33.91-33.91-45.004 1.865-44.981 65.969 0 67.83 18.7 0 33.91-15.22 33.91-33.92z"/><path d="m479.949 305.98c-27.918-44.57-83.261-69.925-136.75-59.85-62.667 10.755-110.848 67.952-110.199 131.88-.001 73.88 60.109 133.99 133.989 133.99 105.092.631 169.864-118.525 112.96-206.02zm-162.25 148.65c0-8.993 0-149.928 0-153.24 19.637 11.333 111.335 64.281 132.71 76.62z"/><path d="m347.699 353.35v49.31l42.71-24.65z"/></g></svg><span class="name"><?php echo $profile_name ?></span></a></div><?php 
                    endforeach; 
                    // Reset the global post object so that the rest of the page works correctly.
                    wp_reset_postdata();
                endif;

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
    </div>
</article>