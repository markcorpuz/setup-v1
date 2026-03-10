<?php
/**
 * The template for displaying posts within the loop.
 *
 * @package GeneratePress
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

$video_id    = get_the_ID();
$video_embed = function_exists( 'get_field' ) ? get_field( 'video_embed', $video_id ) : null;

// Resolve YouTube ID and thumbnail for lite-youtube-embed
$yt_id       = ! empty( $video_embed ) ? setup_extract_youtube_id( $video_embed ) : '';
$thumb_style = '';

if ( ! empty( $yt_id ) ) {
    // Priority 1: video_thumb ACF field
    $video_thumb = function_exists( 'get_field' ) ? get_field( 'video_thumb', $video_id ) : null;
    if ( ! empty( $video_thumb ) && ! empty( $video_thumb['url'] ) ) {
        $thumb_style = ' style="background-image: url(\'' . esc_url( $video_thumb['url'] ) . '\')"';
    }
    // Priority 2 (no video_thumb): lite-youtube-embed auto-pulls from YouTube CDN
    // GP featured image suppression is handled centrally in functions.php
    // via the generate_featured_image_output filter — no remove_action needed here.
}

?>
<article id="post-<?php the_ID(); ?>" <?php post_class('responsivearea'); ?> <?php generate_do_microdata( 'article' ); ?>>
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

        // Display lite-youtube facade if a valid YouTube ID was found
        if ( ! empty( $yt_id ) ) :
            ?>
            <div class="media">
                <lite-youtube videoid="<?php echo esc_attr( $yt_id ); ?>"<?php echo $thumb_style; ?> title="<?php echo esc_attr( get_the_title() ); ?>"></lite-youtube>
            </div>
            <?php
        endif;

        /**
         * open "info"
         * 
         */
        ?><div class="info"><?php

        /**
         * setup_overhead hook
         *
         */
        do_action( 'setup_overhead' );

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

                if ( generate_show_title() ) {
                    $params = generate_get_the_title_parameters();

                    the_title( $params['before'], $params['after'] );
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
            ?>

            <div class="entry-summary"<?php echo $itemprop; // phpcs:ignore -- No escaping needed. ?>>
                <?php the_excerpt(); ?>
            </div>

        <?php else : ?>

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

        /**
         * generate_after_entry_content hook.
         *
         * @since 0.1
         *
         * @hooked generate_footer_meta - 10
         */
        do_action( 'generate_after_entry_content' );

        /**
         * close "info"
         * 
         */
        ?></div><?php

        /**
         * generate_after_content hook.
         *
         * @since 0.1
         */
        do_action( 'generate_after_content' );
        ?>
    </div>
</article>