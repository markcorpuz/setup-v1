<?php
/**
 * The Template for displaying all profile single posts.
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

            $profile_id = get_the_ID();
            $profile_id_url = get_permalink($profile_id);

            $profile_name = get_field('profile_name', $profile_id);
            $profile_summary = get_field('profile_summary', $profile_id);
            $profile_website = get_field('profile_website', $profile_id);
            $profile_bio = get_field('profile_bio', $profile_id);

            $profile_pic = get_field('profile_pic', $profile_id);
            $profile_brand = get_field('profile_brand', $profile_id);

            $profile_facebook = get_field('profile_facebook', $profile_id);
            $profile_instagram = get_field('profile_instagram', $profile_id);
            $profile_youtube = get_field('profile_youtube', $profile_id);
            $profile_twitter = get_field('profile_x', $profile_id);
            $profile_whatsapp = get_field('profile_whatsapp', $profile_id);

            if (!empty($profile_name)) {
                ?><div class="large nospace"><strong><?php echo $profile_name; ?></strong></div><?php
            }
            if (!empty($profile_website) || !empty($profile_bio) || !empty($profile_facebook) || !empty($profile_youtube) || !empty($profile_twitter) || !empty($profile_whatsapp)) {
                ?><div class="profile-social"><?php
            }
            if (!empty($profile_website)) {
                ?><a class="profile-website profile-social-icon" href="<?php echo $profile_website ?>"><svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><g id="Layer_2" data-name="Layer 2"><g id="Layer_1_copy_7" data-name="Layer 1 copy 7"><g id="_36" data-name="36"><path d="m256 0c-141.38 0-256 114.62-256 256s114.62 256 256 256 256-114.61 256-256-114.62-256-256-256zm-.54 376.22a84.63 84.63 0 0 1 -119.68-119.68l35.36-35.35a84.7 84.7 0 0 1 119.67 0 18.79 18.79 0 0 1 -26.58 26.58 47.08 47.08 0 0 0 -66.5 0l-35.36 35.36a47 47 0 1 0 66.5 66.5 18.8 18.8 0 0 1 26.59 26.59zm120.76-120.76-35.36 35.36a84.73 84.73 0 0 1 -119.67 0 18.8 18.8 0 0 1 26.58-26.59 47.08 47.08 0 0 0 66.5 0l35.36-35.36a47 47 0 1 0 -66.5-66.5 18.8 18.8 0 0 1 -26.59-26.58 84.62 84.62 0 1 1 119.68 119.67z"/></g></g></g></svg>Website</a><?php
            }
            if (!empty($profile_bio)) {
                ?><a class="profile-bio" href="<?php echo $profile_bio ?>">Bio</a><?php
            }
            if (!empty($profile_youtube)) {
                ?><a class="profile-youtube profile-social-icon" href="<?php echo $profile_youtube ?>"><svg height="512" viewBox="0 0 64 64" width="512" xmlns="http://www.w3.org/2000/svg"><g id="Icons" fill="none" fill-rule="evenodd"><g id="Social-Media-Collection" fill="#ea412c" transform="translate(-341 -190)"><g id="Youtube" transform="translate(341 190)"><g id="Fill-314"><path id="Fill-207" d="m48 33.208c0 2.59-.32 5.18-.32 5.18s-.312 2.204-1.272 3.176c-1.216 1.274-2.58 1.28-3.206 1.354-4.478.324-11.202.334-11.202.334s-8.32-.076-10.88-.32c-.712-.134-2.312-.094-3.528-1.368-.96-.972-1.272-3.176-1.272-3.176s-.32-2.59-.32-5.18v-2.428c0-2.59.32-5.178.32-5.178s.312-2.206 1.272-3.178c1.216-1.274 2.58-1.28 3.206-1.354 4.478-.324 11.196-.324 11.196-.324h.012s6.718 0 11.196.324c.626.074 1.99.08 3.206 1.354.96.972 1.272 3.178 1.272 3.178s.32 2.588.32 5.178zm-16-33.208c-17.674 0-32 14.326-32 32 0 17.672 14.326 32 32 32s32-14.328 32-32c0-17.674-14.326-32-32-32z"/></g><path id="Fill-208" d="m28.6964 36.15 8.646-4.48-8.648-4.512z"/></g></g></g></svg>YouTube</a><?php
            }
            if (!empty($profile_facebook)) {
                ?><a class="profile-facebook profile-social-icon" href="<?php echo $profile_facebook ?>"><svg height="512" viewBox="0 0 64 64" width="512" xmlns="http://www.w3.org/2000/svg"><g id="Icons" fill="none" fill-rule="evenodd"><g id="Social-Media-Collection" fill="#3b5998" transform="translate(-107 -87)"><g id="Facebook" transform="translate(107 87)"><path id="Fill-183" d="m40.31 21.312-3.012.002c-2.362 0-2.82 1.122-2.82 2.768v3.632h5.634l-.734 5.69h-4.9v14.596h-5.874v-14.596h-4.912v-5.69h4.912v-4.194c0-4.87 2.974-7.52 7.316-7.52 2.08 0 3.868.154 4.39.224zm-8.31-21.312c-17.672 0-32 14.326-32 32 0 17.672 14.328 32 32 32 17.674 0 32-14.328 32-32 0-17.674-14.326-32-32-32z"/></g></g></g></svg></a>Facebook<?php
            }
            if (!empty($profile_twitter)) {
                ?><a class="profile-twitter profile-social-icon" href="<?php echo $profile_twitter ?>"><svg height="512" viewBox="0 0 64 64" width="512" xmlns="http://www.w3.org/2000/svg"><g id="Icons" fill="none" fill-rule="evenodd"><g id="Social-Media-Collection" fill="#41a1f2" transform="translate(-219 -87)"><g id="Twitter" transform="translate(219 87)"><path id="Fill-184" d="m44.724 25.474c.012.282.02.564.02.85 0 8.674-6.604 18.678-18.68 18.678-3.708 0-7.158-1.086-10.064-2.948.514.06 1.036.09 1.566.09 3.076 0 5.906-1.048 8.154-2.81-2.874-.052-5.298-1.95-6.134-4.558.402.076.812.116 1.236.116.598 0 1.178-.08 1.73-.23-3.004-.602-5.266-3.256-5.266-6.436v-.084c.884.492 1.898.788 2.974.822-1.762-1.178-2.922-3.188-2.922-5.464 0-1.204.324-2.332.89-3.302 3.238 3.972 8.076 6.586 13.532 6.86-.112-.48-.17-.982-.17-1.496 0-3.626 2.94-6.566 6.564-6.566 1.89 0 3.596.798 4.792 2.074 1.496-.294 2.902-.84 4.17-1.592-.49 1.532-1.532 2.818-2.886 3.632 1.328-.16 2.592-.512 3.77-1.034-.88 1.316-1.994 2.472-3.276 3.398m-12.724-25.474c-17.674 0-32 14.326-32 32 0 17.672 14.326 32 32 32s32-14.328 32-32c0-17.674-14.326-32-32-32"/></g></g></g></svg>Twitter</a><?php
            }
            if (!empty($profile_instagram)) {
                ?><a class="profile-instagram profile-social-icon" href="<?php echo $profile_instagram ?>"><svg height="512" viewBox="0 0 152 152" width="512" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><linearGradient id="linear-gradient" gradientUnits="userSpaceOnUse" x1="76" x2="76" y1="151.3" y2="10.3"><stop offset="0" stop-color="#e09b3d"/><stop offset=".24" stop-color="#c74c4d"/><stop offset=".65" stop-color="#c21975"/><stop offset="1" stop-color="#7024c4"/></linearGradient><g id="Layer_2" data-name="Layer 2"><g id="_05.instagram" data-name="05.instagram"><circle id="background" cx="76" cy="76" fill="url(#linear-gradient)" r="76"/><g id="icon" fill="#fff"><path d="m91.36 38h-30.72a22.67 22.67 0 0 0 -22.64 22.64v30.72a22.67 22.67 0 0 0 22.64 22.64h30.72a22.66 22.66 0 0 0 22.64-22.64v-30.72a22.67 22.67 0 0 0 -22.64-22.64zm15 53.36a15 15 0 0 1 -15 15h-30.72a15 15 0 0 1 -15-15v-30.72a15 15 0 0 1 15-15h30.72a15 15 0 0 1 15 15z"/><path d="m76 56.35a19.66 19.66 0 1 0 19.65 19.65 19.67 19.67 0 0 0 -19.65-19.65zm0 31.65a12 12 0 1 1 12-12 12 12 0 0 1 -12 12z"/><circle cx="95.77" cy="56.35" r="4.86"/></g></g></g></svg>Instagram</a><?php
            }
            if (!empty($profile_tiktok)) {
                ?><a class="profile-instagram profile-social-icon" href="<?php echo $profile_instagram ?>"><svg height="512" viewBox="0 0 152 152" width="512" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><linearGradient id="linear-gradient" gradientUnits="userSpaceOnUse" x1="76" x2="76" y1="151.3" y2="10.3"><stop offset="0" stop-color="#e09b3d"/><stop offset=".24" stop-color="#c74c4d"/><stop offset=".65" stop-color="#c21975"/><stop offset="1" stop-color="#7024c4"/></linearGradient><g id="Layer_2" data-name="Layer 2"><g id="_05.instagram" data-name="05.instagram"><circle id="background" cx="76" cy="76" fill="url(#linear-gradient)" r="76"/><g id="icon" fill="#fff"><path d="m91.36 38h-30.72a22.67 22.67 0 0 0 -22.64 22.64v30.72a22.67 22.67 0 0 0 22.64 22.64h30.72a22.66 22.66 0 0 0 22.64-22.64v-30.72a22.67 22.67 0 0 0 -22.64-22.64zm15 53.36a15 15 0 0 1 -15 15h-30.72a15 15 0 0 1 -15-15v-30.72a15 15 0 0 1 15-15h30.72a15 15 0 0 1 15 15z"/><path d="m76 56.35a19.66 19.66 0 1 0 19.65 19.65 19.67 19.67 0 0 0 -19.65-19.65zm0 31.65a12 12 0 1 1 12-12 12 12 0 0 1 -12 12z"/><circle cx="95.77" cy="56.35" r="4.86"/></g></g></g></svg>Instagram</a><?php
            }
            if (!empty($profile_whatsapp)) {
                ?><a class="profile-whatsapp profile-social-icon" href="<?php echo $profile_whatsapp ?>"><svg height="512" viewBox="0 0 64 64" width="512" xmlns="http://www.w3.org/2000/svg"><g id="Icons" fill="none" fill-rule="evenodd"><g id="Social-Media-Collection" fill="#67d449" transform="translate(-122 -396)"><g id="Whatsapp" transform="translate(122 396)"><path id="Fill-232" d="m39.8258 37.522c-.33.926-1.914 1.77-2.676 1.884-.682.102-1.546.144-2.496-.156-.576-.184-1.314-.428-2.258-.836-3.976-1.716-6.574-5.718-6.772-5.982s-1.618-2.148-1.618-4.098 1.024-2.91 1.388-3.306c.362-.396.792-.496 1.056-.496s.528.002.76.014c.244.012.57-.092.892.68.33.794 1.122 2.744 1.222 2.942.098.198.164.43.032.694s-.198.43-.396.662c-.198.23-.416.516-.594.694-.198.196-.406.412-.174.808s1.026 1.694 2.204 2.744c1.514 1.35 2.792 1.768 3.188 1.968.396.198.628.164.858-.1.232-.264.992-1.156 1.256-1.554.264-.396.528-.33.892-.198.362.132 2.312 1.09 2.708 1.29.396.198.66.296.76.462.098.166.098.958-.232 1.884m-7.754-18.844c-7.272 0-13.188 5.912-13.19 13.178 0 2.49.696 4.916 2.016 7.014l.314.498-1.332 4.864 4.99-1.308.48.284c2.024 1.202 4.344 1.838 6.71 1.838h.006c7.266 0 13.18-5.912 13.184-13.18 0-3.522-1.368-6.832-3.858-9.324-2.49-2.49-5.8-3.864-9.32-3.864"/><g id="Fill-324"><path id="Fill-233" d="m32.066 47.724h-.006c-2.656 0-5.264-.666-7.58-1.93l-8.41 2.206 2.252-8.218c-1.388-2.404-2.12-5.132-2.118-7.928.004-8.742 7.118-15.854 15.862-15.854 4.242 0 8.226 1.652 11.22 4.65 2.994 2.996 4.644 6.98 4.642 11.218-.004 8.742-7.12 15.856-15.862 15.856m-.066-47.724c-17.674 0-32 14.326-32 32 0 17.672 14.326 32 32 32 17.672 0 32-14.328 32-32 0-17.674-14.328-32-32-32"/></g></g></g></g></svg>WhatsApp</a><?php
            }
            if (!empty($profile_website) || !empty($profile_bio) || !empty($profile_facebook) || !empty($profile_youtube) || !empty($profile_twitter) || !empty($profile_whatsapp)) {
                ?></div><?php
            }
            if (!empty($profile_summary)) {
                ?><div class="space-large smaller"><?php echo $profile_summary; ?></div><?php
            }

            if ( generate_has_default_loop() ) {

                the_content();

                $related_post_id = get_the_ID();
                $current_page = get_query_var('paged');
                $paged = ( get_query_var( 'paged' ) ) ? absint( get_query_var( 'paged' ) ) : 1;

                // Exclude the most recent post
                $args = array(
                    'post_type'  => 'timeline', // Specify the custom post type
                    'meta_query' => array(
                        array(
                            'key'     => 'connect_topic', // Replace with your ACF field name
                            'value'   => '"' . $related_post_id . '"', // Value needs to be wrapped in quotes for LIKE
                            'compare' => 'LIKE', // Use LIKE for relationship fields storing multiple IDs
                        ),
                    ),
                    'posts_per_page' => 9, // Get all posts
                    'paged' => $paged,
                    //'offset' => 1 // Start from the second post
                );

                $custom_query = new WP_Query( $args );

                if ( $custom_query->have_posts() ) :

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

                    while ( $custom_query->have_posts() ) : $custom_query->the_post();

                        generate_do_template_part( 'timelines-profile' );

                    endwhile;

                    $big = 999999999; // need an unlikely integer
                    echo paginate_links( array(
                        'base'    => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
                        'format'  => '?paged=%#%',
                        'current' => max( 1, get_query_var('paged') ),
                        'total'   => $custom_query->max_num_pages,
                        'prev_text' => 'Previous',
                        'next_text' => 'Next',
                        'type'      => 'plain', // or 'array', 'list'
                    ) );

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
