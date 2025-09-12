<?php
/**
 * The template for displaying posts within the loop.
 *
 * @package GeneratePress
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

        $video_id = get_the_ID('video');
        $video_id_url = get_permalink($video_id);

        $video_post = get_field('video_post', $video_id); // Get video post (internal)
        $video_source = get_field('video_source', $video_id); // Get video source
        $video_embed = get_field('video_embed', $video_id); // Get video embed
        $video_embed_url = get_post_meta($video_id, 'video_embed', true);

        $video_title = get_field('video_title', $video_id); // Get video title
        $video_summary = get_field('video_summary', $video_id); // Get video summary
        $video_date = get_field('video_date', $video_id); // Get video date

        $video_cta = get_field('video_cta', $video_id); // Get cta
        $video_url = get_field('video_url', $video_id); // Get video url
        $video_link = get_field('video_link', $video_id); // Get video link (internal)

        $video_thumb = get_field('video_thumb', $video_id); // Get video thumbnail

        $video_playon = get_field('video_playon', $video_id);
        $video_layout = get_field('video_layout', $video_id);

        // DYNAMIC VIDEO SOURCE

        $video_dynamic_url = '';
        if (!empty($video_embed) && !empty($video_source) && !empty($video_post)) {
            $video_dynamic_url = esc_url($video_post);
        } elseif (!empty($video_post)) {
            $video_dynamic_url = esc_url($video_post);
        } elseif (!empty($video_source)) {
            $video_dynamic_url = esc_url($video_source);
        } elseif (!empty($video_embed)) {
            $video_dynamic_url = $video_embed_url;
        } else {}

        // VIDEO PLAYS ON URL

        $video_playon_output = '';
        if ($video_playon === 'videoonembed') {
            $video_playon_output = $video_embed_url;
        } elseif ($video_playon === 'videoonsource') {
            $video_playon_output = $video_source;
        } elseif ($video_playon === 'videoonpage') {
            $video_playon_output = $video_post;
        } else {
            $video_playon_output = '';
        }

        // VIDEO THUMBNAIL
        $video_thumb_id = isset($video_thumb['ID']) ? $video_thumb['ID'] : null;
        if ($video_thumb_id) {
            $video_thumb_size = 'large';
            $video_thumb_image = wp_get_attachment_image_src($video_thumb_id, $video_thumb_size);
            $video_thumb_srcset = wp_get_attachment_image_srcset($video_thumb_id);
            $video_thumb_sizes = '(max-width: 1024px) 100vw, 1024px';
        }


        // RELATIVE DATE

        $date_now = new DateTime();
        $video_date_format = DateTime::createFromFormat('d/m/Y g:i a', $video_date);
        $video_date_output = '';
        if ($video_date_format) {
            $days_difference = $date_now->diff($video_date_format)->days * ($date_now > $video_date_format ? -1 : 1);
            if ($days_difference == 0) {
                $video_date_output = '<div class="date">Today</div>';
            } elseif ($days_difference == 1) {
                $video_date_output = '<div class="date">Tomorrow</div>';
            } elseif ($days_difference > 1 && $days_difference <= 7) {
                $video_date_output = '<div class="date">In ' . $days_difference . ' days</div>';
            } elseif ($days_difference >= -7 && $days_difference < 0) {
                $video_date_output = '<div class="date">' . abs($days_difference) . ' days ago</div>';
            } else {
                $video_date_output = '<div class="date">' . $video_date_format->format('F j, Y') . '</div>';
            }
        }

        ?>
        <div class="video responsivearea">

            <?php if (is_array($video_layout) && in_array('videonothumbnail', $video_layout) && in_array('videonoembed', $video_layout)) {
                // HIDE_THUMBNAIL & HIDE_EMBED
            } elseif (!empty($video_embed) && is_array($video_layout) && in_array('videonothumbnail', $video_layout)) {
                // HIDE_THUMBNAIL & YES_EMBED
                ?>
                <div class="media">
                    <div class="embed"><?php echo $video_embed; ?></div>
                </div>
                <?php
            } elseif (!empty($video_thumb) && is_array($video_layout) && in_array('videonoembed', $video_layout)) {
                // HIDE_EMBED & YES_THUMBNAIL
                ?>
                <div class="media">
                    <div class="thumb">
                        <svg class="play" height="100%" version="1.1" viewBox="0 0 68 48" width="100%"><path class="ytp-large-play-button-bg" d="M66.52,7.74c-0.78-2.93-2.49-5.41-5.42-6.19C55.79,.13,34,0,34,0S12.21,.13,6.9,1.55 C3.97,2.33,2.27,4.81,1.48,7.74C0.06,13.05,0,24,0,24s0.06,10.95,1.48,16.26c0.78,2.93,2.49,5.41,5.42,6.19 C12.21,47.87,34,48,34,48s21.79-0.13,27.1-1.55c2.93-0.78,4.64-3.26,5.42-6.19C67.94,34.95,68,24,68,24S67.94,13.05,66.52,7.74z" fill="#282828"></path><path d="M 45,24 27,14 27,34" fill="#fff"></path></svg>
                        <img src="<?php echo esc_url($video_thumb_image[0]); ?>" srcset="<?php echo esc_attr($video_thumb_srcset); ?>" sizes="<?php echo esc_attr($video_thumb_sizes); ?>" alt="<?php echo esc_attr($video_thumb['alt']); ?>">
                    </div>
                </div>
                <?php
            } elseif (!empty($video_thumb)) {
                if (!empty($video_playon)) {
                    ?><a class="watchcta" href="<?php echo $video_playon_output ?>"><?php
                } elseif (!empty($video_embed) || !empty($video_source) || !empty($video_post)) {
                    ?><a class="watchcta" href="<?php echo $video_dynamic_url ?>"><?php
                } else {}
                // YES_THUMBNAIL
                ?>
                <div class="media">
                    <div class="thumb">
                        <svg class="play" height="100%" version="1.1" viewBox="0 0 68 48" width="100%"><path class="ytp-large-play-button-bg" d="M66.52,7.74c-0.78-2.93-2.49-5.41-5.42-6.19C55.79,.13,34,0,34,0S12.21,.13,6.9,1.55 C3.97,2.33,2.27,4.81,1.48,7.74C0.06,13.05,0,24,0,24s0.06,10.95,1.48,16.26c0.78,2.93,2.49,5.41,5.42,6.19 C12.21,47.87,34,48,34,48s21.79-0.13,27.1-1.55c2.93-0.78,4.64-3.26,5.42-6.19C67.94,34.95,68,24,68,24S67.94,13.05,66.52,7.74z" fill="#282828"></path><path d="M 45,24 27,14 27,34" fill="#fff"></path></svg>
                        <img src="<?php echo esc_url($video_thumb_image[0]); ?>" srcset="<?php echo esc_attr($video_thumb_srcset); ?>" sizes="<?php echo esc_attr($video_thumb_sizes); ?>" alt="<?php echo esc_attr($video_thumb['alt']); ?>">
                    </div>
                </div>
                <?php
                if (!empty($video_playon)) {
                    ?></a><?php
                } elseif (!empty($video_embed) || !empty($video_source) || !empty($video_post)) {
                    ?></a><?php
                } else {}
            } elseif (!empty($video_embed)) {
                // YES_EMBED
                ?>
                <div class="media">
                    <div class="embed"><?php echo $video_embed; ?></div>
                </div>
                <?php
            } else {}
            ?>
            <div class="info">

                <?php if (!empty($video_date) || !empty($video_embed) || !empty($video_source) || !empty($video_post)) : ?><div class="meta"><?php endif; ?>

                    <?php if (!empty($video_date)) : ?><div class="date"><?php echo $video_date_output; ?></div><?php endif; ?>

                    <?php if (is_array($video_layout) && in_array('videonolink', $video_layout)) {
                        ?>
                        <div>SHOW NOTHING</div>
                        <?php
                    } elseif (!empty($video_embed) && ($video_playon === 'videoonembed')) {
                        ?>
                        <a class="watchcta" href="<?php echo $video_embed_url ?>">
                        <span class="watchon">WATCH ON <strong>YOUTUBE</strong></span>
                        <span class="icon"><svg class="icon-play" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 176 124"><defs><style>.play-triangle {fill: #fff;} .play-button {fill: #f03;}</style></defs><path class="play-button" d="M172.32,19.36c-2.02-7.62-7.99-13.62-15.56-15.66C143.04,0,88,0,88,0c0,0-55.04,0-68.76,3.7-7.57,2.04-13.54,8.04-15.56,15.66C0,33.18,0,62,0,62c0,0,0,28.82,3.68,42.64,2.02,7.62,7.99,13.62,15.56,15.66,13.73,3.7,68.76,3.7,68.76,3.7,0,0,55.04,0,68.76-3.7,7.57-2.04,13.54-8.04,15.56-15.66,3.68-13.81,3.68-42.64,3.68-42.64,0,0,0-28.82-3.68-42.64Z"/><polygon class="play-triangle" points="70 88.17 116 62 70 35.83 70 88.17"/></svg></span>
                        </a>
                        <?php
                    } elseif (!empty($video_source) && ($video_playon === 'videoonsource')) {
                        ?>
                        <a class="watchcta" href="<?php echo $video_source ?>">
                        <span class="watchon">WATCH ON <strong>SOURCE</strong></span>
                        <span class="icon"><svg class="icon-play" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 176 124"><defs><style>.play-triangle {fill: #fff;} .play-button {fill: #f03;}</style></defs><path class="play-button" d="M172.32,19.36c-2.02-7.62-7.99-13.62-15.56-15.66C143.04,0,88,0,88,0c0,0-55.04,0-68.76,3.7-7.57,2.04-13.54,8.04-15.56,15.66C0,33.18,0,62,0,62c0,0,0,28.82,3.68,42.64,2.02,7.62,7.99,13.62,15.56,15.66,13.73,3.7,68.76,3.7,68.76,3.7,0,0,55.04,0,68.76-3.7,7.57-2.04,13.54-8.04,15.56-15.66,3.68-13.81,3.68-42.64,3.68-42.64,0,0,0-28.82-3.68-42.64Z"/><polygon class="play-triangle" points="70 88.17 116 62 70 35.83 70 88.17"/></svg></span>
                        </a>
                        <?php
                    } elseif (!empty($video_post) && ($video_playon === 'videoonpage')) {
                        ?>
                        <a class="watchcta" href="<?php echo $video_post ?>">
                        <span class="watchon">WATCH ON <strong>VIDEO PAGE</strong></span>
                        <span class="icon"><svg class="icon-play" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 176 124"><defs><style>.play-triangle {fill: #fff;} .play-button {fill: #f03;}</style></defs><path class="play-button" d="M172.32,19.36c-2.02-7.62-7.99-13.62-15.56-15.66C143.04,0,88,0,88,0c0,0-55.04,0-68.76,3.7-7.57,2.04-13.54,8.04-15.56,15.66C0,33.18,0,62,0,62c0,0,0,28.82,3.68,42.64,2.02,7.62,7.99,13.62,15.56,15.66,13.73,3.7,68.76,3.7,68.76,3.7,0,0,55.04,0,68.76-3.7,7.57-2.04,13.54-8.04,15.56-15.66,3.68-13.81,3.68-42.64,3.68-42.64,0,0,0-28.82-3.68-42.64Z"/><polygon class="play-triangle" points="70 88.17 116 62 70 35.83 70 88.17"/></svg></span>
                        </a>
                        <?php
                    } elseif (!empty($video_dynamic_url)) {
                        ?>
                        <a class="watchcta" href="<?php echo $video_dynamic_url ?>">
                        <span class="watchon">WATCH <strong>HERE</strong></span>
                        <span class="icon"><svg class="icon-play" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 176 124"><defs><style>.play-triangle {fill: #fff;} .play-button {fill: #f03;}</style></defs><path class="play-button" d="M172.32,19.36c-2.02-7.62-7.99-13.62-15.56-15.66C143.04,0,88,0,88,0c0,0-55.04,0-68.76,3.7-7.57,2.04-13.54,8.04-15.56,15.66C0,33.18,0,62,0,62c0,0,0,28.82,3.68,42.64,2.02,7.62,7.99,13.62,15.56,15.66,13.73,3.7,68.76,3.7,68.76,3.7,0,0,55.04,0,68.76-3.7,7.57-2.04,13.54-8.04,15.56-15.66,3.68-13.81,3.68-42.64,3.68-42.64,0,0,0-28.82-3.68-42.64Z"/><polygon class="play-triangle" points="70 88.17 116 62 70 35.83 70 88.17"/></svg></span>
                        </a>
                        <?php
                    } else {} 
                    ?>

                <?php if (!empty($video_date) || !empty($video_embed) || !empty($video_source) || !empty($video_post)) : ?></div><?php endif; ?>

            <?php if (is_array($video_layout) && in_array('videonotitle', $video_layout)) {
                } elseif (!empty($video_title)) {
                    ?><div class="title"><?php echo $video_title; ?></div><?php
                } else {}
            ?>
            <?php if (is_array($video_layout) && in_array('videonosummary', $video_layout)) {
                } elseif (!empty($video_summary)) {
                    ?><div class="summary lead-smaller"><?php echo $video_summary; ?></div><?php
                } else {}
            ?>
            <?php if (!empty($video_link)) : ?><a class="cta" href="<?php echo $video_link ?>"><?php if (!empty($video_cta)): ?><?php echo $video_cta; ?><?php elseif (!empty($video_url)): ?>VIEW DETAIL<?php endif; ?></a><?php endif; ?>
            
            <?php if (!empty($video_url) && empty($video_link)) : ?><a class="cta" href="<?php echo $video_url ?>"><?php if (!empty($video_cta)): ?><?php echo $video_cta; ?><?php elseif (!empty($video_url)): ?>VIEW DETAIL<?php endif; ?></a><?php endif; ?>

        </div>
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
