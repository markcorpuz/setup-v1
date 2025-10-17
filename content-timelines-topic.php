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

                        $profile_id = get_the_id();
                        $profile_name = get_field('profile_name');
                        $profile_url = get_permalink($profile_id);
                        ?><div class="profile"><a class="link" href="<?php echo $profile_url ?>"><svg class="avatar" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 457.728 457.728" style="enable-background:new 0 0 457.728 457.728;" xml:space="preserve"><g><g><path d="M228.864,0C102.912,0,0,102.4,0,228.864c0,125.952,102.4,228.864,228.864,228.864s228.864-102.912,228.864-228.864
            S354.816,0,228.864,0z M228.864,117.248c38.912,0,71.168,31.744,71.168,71.168c0,38.912-31.744,71.168-71.168,71.168
            s-71.168-32.256-71.168-71.68C157.696,148.992,189.952,117.248,228.864,117.248z M228.864,410.624
            c-43.52,0-83.456-15.36-114.688-40.96c32.768-35.84,72.704-55.808,114.688-55.808s82.432,19.456,114.688,55.808
            C312.32,395.264,272.384,410.624,228.864,410.624z"/></g></g></svg><span class="name"><?php echo $profile_name ?></span></a></div><?php 
                    endforeach; 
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
