<?php
/**
 * The template for displaying single video posts.
 *
 * @package GeneratePress
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

$video_id      = get_the_ID();
$video_embed   = function_exists( 'get_field' ) ? get_field( 'video_embed',   $video_id ) : null;
$video_summary = function_exists( 'get_field' ) ? get_field( 'video_summary', $video_id ) : null;
$video_date    = function_exists( 'get_field' ) ? get_field( 'video_date',    $video_id ) : null;

// Extract YouTube ID and resolve thumbnail
$yt_id     = ! empty( $video_embed ) ? setup_extract_youtube_id( $video_embed ) : '';
$thumb_url = '';

if ( ! empty( $yt_id ) ) {
    $video_thumb = function_exists( 'get_field' ) ? get_field( 'video_thumb', $video_id ) : null;
    if ( ! empty( $video_thumb ) && ! empty( $video_thumb['url'] ) ) {
        $thumb_url = $video_thumb['url'];
    }
}

// Suppress GP's single-post featured image header (generate_featured_page_header_inside_single)
// when a video embed is present. That function calls the_post_thumbnail() directly, bypassing
// the generate_featured_image_output filter — remove_action is the only way to intercept it.
// To re-enable the thumbnail on single video posts, comment out the line below.
if ( ! empty( $yt_id ) ) {
    remove_action( 'generate_before_content', 'generate_featured_page_header_inside_single', 10 );
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> <?php generate_do_microdata( 'article' ); ?>>
    <div class="inside-article">
        <?php
        /**
         * generate_before_content hook.
         *
         * @since 0.1
         *
         * @hooked generate_featured_page_header_inside_single - 10
         * Note: suppressed above when video_embed is set.
         */
        do_action( 'generate_before_content' );
        ?>

        <div class="video-section">
            <div class="inside-section">

            <?php

            /**
             * generate_after_entry_header hook.
             *
             * @since 0.1
             *
             * @hooked generate_post_image - 10
             * Note: generate_post_image skips singular views natively; no suppression needed here.
             */
            do_action( 'generate_after_entry_header' );
            ?>

            <?php
            /**
             * VIDEO
             * Conditional on a valid YouTube ID being present.
             * video_thumb set → lite-youtube facade (click to play).
             * video_thumb absent → direct iframe (player loads immediately).
             */
            if ( ! empty( $yt_id ) ) :
                ?>
                <div class="media">
                    <?php if ( ! empty( $thumb_url ) ) : ?>

                        <lite-youtube
                            videoid="<?php echo esc_attr( $yt_id ); ?>"
                            style="background-image: url('<?php echo esc_url( $thumb_url ); ?>')"
                            title="<?php echo esc_attr( get_the_title() ); ?>"
                        ></lite-youtube>

                    <?php else : ?>

                        <div class="embed">
                            <iframe
                                src="https://www.youtube-nocookie.com/embed/<?php echo esc_attr( $yt_id ); ?>?rel=0"
                                title="<?php echo esc_attr( get_the_title() ); ?>"
                                allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                            ></iframe>
                        </div>

                    <?php endif; ?>
                </div>
                <?php 
            endif; 

            /**
             * Open info div
             */
            if ( ! empty( $video_embed ) ) :
                ?><div class="info"><?php
            endif;

            /**
             * META — date + Watch on YouTube CTA
             * Each element is independently conditional.
             */
            if ( ! empty( $video_date ) || ! empty( $yt_id ) ) :
            ?>
            <div class="meta">

                <?php if ( ! empty( $video_date ) ) : ?>
                <span class="date"><?php echo esc_html( $video_date ); ?></span>
                <?php endif; ?>

                <?php if ( ! empty( $yt_id ) ) : ?>
                <a
                    class="watchon"
                    href="https://www.youtube.com/watch?v=<?php echo esc_attr( $yt_id ); ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                >Watch on YouTube</a>
                <?php endif; ?>

            </div>
            <?php 
            endif;
            
            /**
             * ENTRY HEADER — title + meta hooks
             * video_title takes priority over the default title via the
             * setup_feature_title_text filter in functions.php.
             */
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
             * SUMMARY
             * Outputs video_summary if the field is filled.
             */
            if ( ! empty( $video_summary ) ) :
            ?>
            <div class="summary">
                <?php echo wp_kses_post( $video_summary ); ?>
            </div>
            <?php 
            endif;

            /**
             * Close info div
             */
            if ( ! empty( $video_embed ) ) :
                ?></div><?php
            endif;    

            /**
             * Close video-section div
             */
            ?>
            </div>
        </div>

        <?php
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
</article>
