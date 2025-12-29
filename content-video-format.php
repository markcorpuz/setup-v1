<?php
/**
 * The template for displaying posts within the loop.
 *
 * @package GeneratePress
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

$feature_thumb = function_exists('get_field') ? get_field('feature_thumb') : null;

$video_id = get_the_ID('video');
$video_id_url = get_permalink($video_id);

$video_post = get_field('video_post', $video_id); // Get video post (internal)
$video_source = get_field('video_source', $video_id); // Get video source
$video_embed = get_field('video_embed', $video_id); // Get video embed
$video_embed_url = get_post_meta($video_id, 'video_embed', true);

$video_date = get_field('video_date', $video_id); // Get video date
$video_date_wp = get_the_date( '', $video_id ); // Retrieve the post date for the specific video ID
$video_title = get_field('video_title', $video_id); // Get video title
$video_summary = get_field('video_summary', $video_id); // Get video summary
$video_cta = get_field('video_cta', $video_id); // Get cta

$video_url = get_field('video_url', $video_id); // Get video url
$video_link = get_field('video_link', $video_id); // Get video link (internal)

$video_thumb = get_field('video_thumb', $video_id); // Get video thumbnail

$video_playon = get_field('video_playon', $video_id);
$video_linkon = get_field('video_linkon', $video_id);
$video_options = get_field('video_options', $video_id);

// Prepare post classes
$post_classes = array();
if ( ! empty( $feature_thumb ) || has_post_thumbnail() ) {
    $post_classes[] = 'feature-video responsivearea';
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
                 * REMOVE TITLE
                 * 
                if ( generate_show_title() ) {
                    $params = generate_get_the_title_parameters();

                    the_title( $params['before'], $params['after'] );
                }
                */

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

        /**
         * generate_before_content hook.
         *
         * @since 0.1
         *
         * @hooked generate_featured_page_header_inside_single - 10
         */
        do_action( 'generate_before_content' );

        // DYNAMIC VIDEO SOURCE

        $video_dynamic_url = '';
        if (!empty($video_embed) && !empty($video_source) && !empty($video_post)) {
            $video_dynamic_url = esc_url($video_source);
        } elseif (!empty($video_source)) {
            $video_dynamic_url = esc_url($video_source);
        } elseif (!empty($video_post)) {
            $video_dynamic_url = esc_url($video_post);
        } elseif (!empty($video_embed)) {
            $video_dynamic_url = $video_embed_url;
        } else {}

        // VIDEO PLAY-ON

        $video_playon_output = '';
        if ($video_playon === 'videoonembed') {
            $video_playon_output = $video_embed_url;
        } elseif ($video_playon === 'videoonpost') {
            $video_playon_output = $video_post;
        } elseif ($video_playon === 'videoonsource') {
            $video_playon_output = $video_source;
        } elseif ($video_linkon === 'videolinkonembed') {
            $video_playon_output = $video_embed_url;
        } elseif ($video_linkon === 'videolinkonsource') {
            $video_playon_output = $video_source;
        } elseif ($video_linkon === 'videolinkonpost') {
            $video_playon_output = $video_post;
        } elseif (!empty($video_embed) && !empty($video_source) && !empty($video_post)) {
            $video_playon_output = esc_url($video_source);
        } elseif (!empty($video_source)) {
            $video_playon_output = esc_url($video_source);
        } elseif (!empty($video_post)) {
            $video_playon_output = esc_url($video_post);
        } elseif (!empty($video_embed)) {
            $video_playon_output = $video_embed_url;
        } else {}

        // VIDEO LINK-ON

        $video_linkon_output = '';
        if ($video_linkon === 'videolinkonembed') {
            $video_linkon_output = $video_embed_url;
        } elseif ($video_linkon === 'videolinkonpost') {
            $video_linkon_output = $video_post;
        } elseif ($video_linkon === 'videolinkonsource') {
            $video_linkon_output = $video_source;
        } elseif ($video_playon === 'videoonembed') {
            $video_linkon_output = $video_embed_url;
        } elseif ($video_playon === 'videoonpost') {
            $video_linkon_output = $video_post;
        } elseif ($video_playon === 'videoonsource') {
            $video_linkon_output = $video_source;
        } elseif (!empty($video_embed) && !empty($video_source) && !empty($video_post)) {
            $video_linkon_output = $video_source;
        } elseif (!empty($video_source)) {
            $video_linkon_output = $video_source;
        } elseif (!empty($video_post)) {
            $video_linkon_output = $video_post;
        } elseif (!empty($video_embed)) {
            $video_linkon_output = $video_embed_url;
        } else {
            $video_linkon_output = '';
        }

        // WATCH VIDEO CTA MESSAGE

        $video_watchcta_output = '';
        if (!empty($video_cta)) {
            $video_watchcta_output = '<span class="watchon">'. $video_cta .'</span>';
        } elseif ($video_linkon === 'videolinkonembed') {
            $video_watchcta_output = '<span class="watchon">WATCH ON <strong>YOUTUBE</strong></span>';
        } elseif ($video_linkon === 'videolinkonsource') {
            $video_watchcta_output = '<span class="watchon">WATCH <strong>ONLINE</strong></span>';
        } elseif ($video_linkon === 'videolinkonsource') {
            $video_watchcta_output = '<span class="watchon">WATCH <strong>ONLINE</strong></span>';
        } elseif (!empty($video_source)) {
            $video_watchcta_output = '<span class="watchon">WATCH <strong>ONLINE</strong></span>';
        } elseif (!empty($video_post)) {
            $video_watchcta_output = '<span class="watchon">WATCH <strong>HERE</strong></span>';
        } elseif (!empty($video_embed)) {
            $video_watchcta_output = '<span class="watchon">WATCH ON <strong>YOUTUBE</strong></span>';
        } else {
            $video_watchcta_output = '';
        }

        // VIDEO THUMBNAIL
        $video_thumb_id = isset($video_thumb['ID']) ? $video_thumb['ID'] : null;
        if ($video_thumb_id) {
            $video_thumb_size = 'large';
            $video_thumb_image = wp_get_attachment_image_src($video_thumb_id, $video_thumb_size);
            $video_thumb_srcset = wp_get_attachment_image_srcset($video_thumb_id);
            $video_thumb_sizes = '(max-width: 1024px) 100vw, 1024px';
        }

        // VIDEO PLAY SVG
        $video_thumb_play = '<svg class="play" height="100%" version="1.1" viewBox="0 0 68 48" width="100%"><path class="ytp-large-play-button-bg" d="M66.52,7.74c-0.78-2.93-2.49-5.41-5.42-6.19C55.79,.13,34,0,34,0S12.21,.13,6.9,1.55 C3.97,2.33,2.27,4.81,1.48,7.74C0.06,13.05,0,24,0,24s0.06,10.95,1.48,16.26c0.78,2.93,2.49,5.41,5.42,6.19 C12.21,47.87,34,48,34,48s21.79-0.13,27.1-1.55c2.93-0.78,4.64-3.26,5.42-6.19C67.94,34.95,68,24,68,24S67.94,13.05,66.52,7.74z" fill="#282828"></path><path d="M 45,24 27,14 27,34" fill="#fff"></path></svg>';

        // VIDEO ICON
        $video_icon = '<span class="icon"><svg class="icon-play" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 176 124"><defs><style>.play-triangle {fill: #fff;} .play-button {fill: #f03;}</style></defs><path class="play-button" d="M172.32,19.36c-2.02-7.62-7.99-13.62-15.56-15.66C143.04,0,88,0,88,0c0,0-55.04,0-68.76,3.7-7.57,2.04-13.54,8.04-15.56,15.66C0,33.18,0,62,0,62c0,0,0,28.82,3.68,42.64,2.02,7.62,7.99,13.62,15.56,15.66,13.73,3.7,68.76,3.7,68.76,3.7,0,0,55.04,0,68.76-3.7,7.57-2.04,13.54-8.04,15.56-15.66,3.68-13.81,3.68-42.64,3.68-42.64,0,0,0-28.82-3.68-42.64Z"/><polygon class="play-triangle" points="70 88.17 116 62 70 35.83 70 88.17"/></svg></span>';

        // VIDEO META CONTAINER (VARIABLE)
        $video_meta_open = '';
        $video_meta_close = '';
        if ( ($video_options && in_array('videonodate', $video_options)) && ($video_options && in_array('videonolink', $video_options)) ) {
            $video_meta_open = '';
            $video_meta_close = '';
        } else {
            $video_meta_open = '<div class="meta">';
            $video_meta_close = '</div>';
        }

        // VIDEO DATE (VARIABLE)
        $video_date_to_use = ! empty( $video_date ) ? $video_date : $video_date_wp;
        if ( ! empty( $video_date_to_use ) ) {
            $date_now = new DateTime();

            // Check if $video_date is used, and format accordingly
            if ( ! empty( $video_date ) ) {
                $video_date_format = DateTime::createFromFormat( 'd/m/Y g:i a', $video_date ); // Format for ACF video date
            } else {
                $video_date_format = DateTime::createFromFormat( get_option( 'date_format' ), $video_date_wp ); // Use the format from WordPress settings
            }

            $video_date_output = '';
            
            if ( $video_date_format ) {
                $days_difference = $date_now->diff( $video_date_format )->days * ( $date_now > $video_date_format ? -1 : 1 );
                
                if ( 0 == $days_difference ) {
                    $video_date_output = '<div class="date">Today</div>';
                } elseif ( 1 == $days_difference ) {
                    $video_date_output = '<div class="date">Tomorrow</div>';
                } elseif ( $days_difference > 1 && $days_difference <= 7 ) {
                    $video_date_output = '<div class="date">In ' . esc_html( $days_difference ) . ' days</div>';
                } elseif ( -7 < $days_difference && $days_difference < 0 ) {
                    $video_date_output = '<div class="date">' . esc_html( abs( $days_difference ) ) . ' days ago</div>';
                } else {
                    $video_date_output = '<div class="date">' . esc_html( $video_date_format->format( 'M j, Y' ) ) . '</div>';
                }
            }
        }

        ?><div class="video responsivearea"><?php 

            // VIDEO

            if (is_array($video_options) && in_array('videonothumbnail', $video_options) && in_array('videonoembed', $video_options)) {
                // HIDE_THUMBNAIL & HIDE_EMBED
            } elseif (!empty($video_embed) && is_array($video_options) && in_array('videonothumbnail', $video_options)) {
                // HIDE_THUMBNAIL & YES_EMBED
                // <div class="small">EMBED & NO-THUMB</div>
                ?>
                <div class="media">
                    <div class="thumb">
                    <?php echo $video_thumb_play; ?>
                    <div class="embed"><?php echo $video_embed; ?></div>
                    </div>
                </div>
                <?php
            } elseif (!empty($video_thumb) && ($video_playon === 'videoonembed')) {
                // VIDEO DISPLAYS ON THUMB CLICK
                // <div class="small">THUMB & PLAY-EMBED</div>
                ?>
                <div class="media">
                    <a class="medialink" href="<?php echo $video_playon_output; ?>">
                    <div class="thumb" onclick="loadVideoEmbed(this);">
                        <?php echo $video_thumb_play ?>
                        <img src="<?php echo esc_url($video_thumb_image[0]); ?>" srcset="<?php echo esc_attr($video_thumb_srcset); ?>" sizes="<?php echo esc_attr($video_thumb_sizes); ?>" alt="<?php echo esc_attr($video_thumb['alt']); ?>">
                    </div>
                    </a>
                    <div class="embed" style="display: none;"><?php echo $video_embed; ?></div>
                </div>
                <script>
                    function loadVideoEmbed(thumbElement) {
                        thumbElement.style.display = 'none';
                        const embedElement = thumbElement.nextElementSibling;
                        embedElement.style.display = 'block';
                    }
                </script>
                <?php
            } elseif (!empty($video_thumb) && is_array($video_options) && in_array('videonoembed', $video_options)) {
                // HIDE_EMBED & YES_THUMBNAIL
                // <div class="small">THUMB & NO-EMBED</div>
                ?>
                <div class="media">
                    <a class="medialink" href="<?php echo $video_playon_output; ?>">
                    <div class="thumb">
                        <?php echo $video_thumb_play ?>
                        <img src="<?php echo esc_url($video_thumb_image[0]); ?>" srcset="<?php echo esc_attr($video_thumb_srcset); ?>" sizes="<?php echo esc_attr($video_thumb_sizes); ?>" alt="<?php echo esc_attr($video_thumb['alt']); ?>">
                    </div>
                    </a>
                </div>
                <?php
            } elseif (!empty($video_thumb) && ($video_playon === 'videoonsource')) {
                // HIDE_EMBED & YES_THUMBNAIL
                // <div class="small">THUMB & PLAY-SOURCE</div>
                ?>
                <div class="media">
                    <a class="medialink" href="<?php echo $video_playon_output; ?>">
                    <div class="thumb">
                        <?php echo $video_thumb_play ?>
                        <img src="<?php echo esc_url($video_thumb_image[0]); ?>" srcset="<?php echo esc_attr($video_thumb_srcset); ?>" sizes="<?php echo esc_attr($video_thumb_sizes); ?>" alt="<?php echo esc_attr($video_thumb['alt']); ?>">
                        
                    </div>
                    </a>
                </div>
                <?php
            } elseif (!empty($video_thumb) && ($video_playon === 'videoonpost')) {
                // HIDE_EMBED & YES_THUMBNAIL
                // <div class="small">THUMB & PLAY-POST</div>
                ?>
                <div class="media">
                    <a class="medialink" href="<?php echo $video_playon_output; ?>">
                    <div class="thumb">
                        <?php echo $video_thumb_play ?>
                        <img src="<?php echo esc_url($video_thumb_image[0]); ?>" srcset="<?php echo esc_attr($video_thumb_srcset); ?>" sizes="<?php echo esc_attr($video_thumb_sizes); ?>" alt="<?php echo esc_attr($video_thumb['alt']); ?>">
                        
                    </div>
                    </a>
                </div>
                <?php
            } elseif (!empty($video_thumb) && !empty($video_embed)) {
                // VIDEO DISPLAYS ON THUMB CLICK
                // <div class="small">THUMB & EMBED</div>
                ?>
                <div class="media">
                    <div class="thumb" onclick="loadVideoEmbed(this);">
                        <?php echo $video_thumb_play ?>
                        <img src="<?php echo esc_url($video_thumb_image[0]); ?>" srcset="<?php echo esc_attr($video_thumb_srcset); ?>" sizes="<?php echo esc_attr($video_thumb_sizes); ?>" alt="<?php echo esc_attr($video_thumb['alt']); ?>">
                    </div>
                    <div class="embed" style="display: none;"><?php echo $video_embed; ?></div>
                </div>
                <script>
                    function loadVideoEmbed(thumbElement) {
                        thumbElement.style.display = 'none';
                        const embedElement = thumbElement.nextElementSibling;
                        embedElement.style.display = 'block';
                    }
                </script>
                <?php
            } elseif (!empty($video_thumb)) {
                // THUMBNAIL EXISTS
                // <div class="small">THUMB</div>
                ?>
                <div class="media">
                    <a class="medialink" href="<?php echo $video_playon_output; ?>">
                    <div class="thumb">
                        <?php echo $video_thumb_play ?>
                        <img src="<?php echo esc_url($video_thumb_image[0]); ?>" srcset="<?php echo esc_attr($video_thumb_srcset); ?>" sizes="<?php echo esc_attr($video_thumb_sizes); ?>" alt="<?php echo esc_attr($video_thumb['alt']); ?>">
                        
                    </div>
                    </a>
                </div>
                <?php
            } elseif (!empty($video_embed)) {
                // EMBED EXISTS (LAST CONDITION)
                // <div class="small">EMBED (before END)</div>
                ?>
                <div class="media">
                    <div class="embed"><?php echo $video_embed; ?></div>
                </div>
                <?php
            } else {
                // EMPTY
            }

            ?><div class="info"><?php 

            // VIDEO META OPEN

            if ( ($video_options && in_array('videonodate', $video_options)) && ($video_options && in_array('videonolink', $video_options)) ) {
                // NODATE & NOLINK
            } elseif ( !empty($video_date) || !empty($video_embed) || !empty($video_post) || !empty($video_source) ) {
                echo $video_meta_open;
            } else {}

            // VIDEO DATE

            if ($video_options && in_array('videonodate', $video_options)) {
            } elseif (!empty($video_date)) {
                echo $video_date_output;
            } elseif (!empty($video_date_wp)) {
                echo $video_date_output;
            }

            // VIDEO WATCH CTA

            if ($video_options && in_array('videonolink', $video_options)) {
            } elseif (!empty($video_linkon)) {
                ?>
                <a class="watchcta" href="<?php echo $video_linkon_output ?>"><?php echo $video_watchcta_output ?><?php echo $video_icon ?></a>
                <?php
            } elseif (!empty($video_embed) && ($video_playon === 'videoonembed')) {
                ?>
                <a class="watchcta" href="<?php echo $video_embed_url ?>"><?php echo $video_watchcta_output ?><?php echo $video_icon ?></a>
                <?php
            } elseif (!empty($video_source) && ($video_playon === 'videoonsource')) {
                ?>
                <a class="watchcta" href="<?php echo $video_source ?>"><?php echo $video_watchcta_output ?><?php echo $video_icon ?></a>
                <?php
            } elseif (!empty($video_post) && ($video_playon === 'videoonpage')) {
                ?>
                <a class="watchcta" href="<?php echo $video_post ?>"><?php echo $video_watchcta_output ?><?php echo $video_icon ?></a>
                <?php
            } elseif (!empty($video_dynamic_url)) {
                ?>
                <a class="watchcta" href="<?php echo $video_dynamic_url ?>"><?php echo $video_watchcta_output ?><?php echo $video_icon ?></a>
                <?php
            } else {}

            // VIDEO META CLOSE

            if ( ($video_options && in_array('videonodate', $video_options)) && ($video_options && in_array('videonolink', $video_options)) ) {
                // NODATE & NOLINK
            } elseif ( !empty($video_date) || !empty($video_embed) || !empty($video_post) || !empty($video_source) ) {
                echo $video_meta_close;
            } else {}

            // VIDEO TITLE

            if ($video_options && in_array('videonotitle', $video_options)) {
            } elseif (!empty($video_title)) {
                ?><div class="title"><?php echo $video_title; ?></div><?php
            } else {}

            // VIDEO SUMMARY

            if ($video_options && in_array('videonosummary', $video_options)) {
            } elseif (!empty($video_summary)) {
                    ?><div class="summary"><?php echo $video_summary; ?></div><?php
            } else {}

            // VIDEO CTA LINK

            if ($video_options && in_array('videonolinkcta', $video_options)) {
            } elseif (!empty($video_linkon)) {
                ?>
                <a class="linkcta" href="<?php echo $video_linkon_output ?>"><?php echo $video_watchcta_output ?></a>
                <?php
            } else {}

        ?>
        </div>
        </div>
        <?php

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
