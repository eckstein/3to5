<?php
/**
 * One-time move of the page content out of the Customizer.
 *
 * Builds a "Home" page from the old Customizer values, makes it the static
 * front page, and saves the footer as a synced pattern. The old theme mods
 * are left in the database untouched, so nothing is lost.
 *
 * Until this runs, front-page.php keeps showing the old Customizer-driven
 * page, so updating the theme never breaks the live site.
 *
 * @package 3to5
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Whether the block-editor front page has been set up.
 *
 * @return bool
 */
function three_to_five_front_page_ready() {
    return 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) > 0 && get_post( (int) get_option( 'page_on_front' ) );
}

/**
 * Read a theme mod and upgrade http:// links on this site to https://.
 *
 * @param string $key     Mod key without the 3to5_ prefix.
 * @param mixed  $default Default.
 * @return mixed
 */
function three_to_five_old_mod( $key, $default = '' ) {
    $value = get_theme_mod( '3to5_' . $key, $default );
    if ( is_string( $value ) && is_ssl() ) {
        $host  = wp_parse_url( home_url(), PHP_URL_HOST );
        $value = str_replace( 'http://' . $host, 'https://' . $host, $value );
    }
    return $value;
}

/**
 * Collect everything the old Customizer held, as section data.
 *
 * @return array
 */
function three_to_five_collect_legacy_content() {
    $primary = three_to_five_old_mod( 'color_primary', '#1e3a5f' );
    $email   = three_to_five_old_mod( 'contact_email' );
    $phone   = three_to_five_old_mod( 'contact_phone' );
    $social  = array(
        'facebook'  => three_to_five_old_mod( 'social_facebook' ),
        'x'         => three_to_five_old_mod( 'social_twitter' ),
        'instagram' => three_to_five_old_mod( 'social_instagram' ),
    );

    $donate_url    = three_to_five_old_mod( 'donation_stripe_btn_link', '#' );
    $donate_newtab = (bool) three_to_five_old_mod( 'donation_stripe_newtab', false );

    $data = array();

    // Hero.
    $video = '';
    if ( three_to_five_old_mod( 'hero_video_enable', false ) && in_array( three_to_five_old_mod( 'hero_video_type', 'youtube' ), array( 'youtube', 'vimeo' ), true ) ) {
        $video = three_to_five_old_mod( 'hero_video_url' );
    }
    $data['hero'] = array(
        'tagline'   => three_to_five_old_mod( 'hero_tagline', __( 'Lewis County Ballot Initiative', '3to5' ) ),
        'title'     => three_to_five_old_mod( 'hero_title', __( 'Expand Our County Commission from 3 to 5', '3to5' ) ),
        'subtitle'  => three_to_five_old_mod( 'hero_subtitle', __( 'More voices. Better representation. Stronger community.', '3to5' ) ),
        'buttons'   => array(
            array(
                'text'   => three_to_five_old_mod( 'hero_cta_text', __( 'Sign the Petition', '3to5' ) ),
                'url'    => three_to_five_old_mod( 'hero_cta_link', '#action' ),
                'newtab' => three_to_five_old_mod( 'hero_cta_newtab', false ),
                'style'  => 'primary',
            ),
            array(
                'text'   => three_to_five_old_mod( 'hero_cta2_text', __( 'Learn More', '3to5' ) ),
                'url'    => three_to_five_old_mod( 'hero_cta2_link', '#about' ),
                'newtab' => three_to_five_old_mod( 'hero_cta2_newtab', false ),
                'style'  => 'outline',
            ),
        ),
        'image'     => three_to_five_old_mod( 'hero_bg' ),
        'video_url' => $video,
        'overlay'   => $primary,
    );

    if ( three_to_five_old_mod( 'donation_stripe_enable', true ) ) {
        $data['donate'] = array(
            'text'   => three_to_five_old_mod( 'donation_stripe_text', __( 'Help us expand representation in Lewis County. Your donation makes a difference!', '3to5' ) ),
            'button' => array(
                'text'   => three_to_five_old_mod( 'donation_stripe_btn_text', __( 'Donate Now', '3to5' ) ),
                'url'    => $donate_url,
                'newtab' => $donate_newtab,
            ),
        );
    }

    if ( three_to_five_old_mod( 'about_enable', true ) ) {
        $data['about'] = array(
            'image'     => three_to_five_old_mod( 'about_image' ),
            'image_alt' => '',
            'title'     => three_to_five_old_mod( 'about_title', __( 'Why Expand to 5 Commissioners?', '3to5' ) ),
            'content'   => three_to_five_old_mod( 'about_content', '' ),
        );
    }

    if ( three_to_five_old_mod( 'reasons_enable', true ) ) {
        $reasons = array();
        for ( $i = 1; $i <= 3; $i++ ) {
            $title = three_to_five_old_mod( "reason_{$i}_title" );
            $text  = three_to_five_old_mod( "reason_{$i}_text" );
            if ( $title && $text ) {
                $reasons[] = array(
                    'icon'  => three_to_five_old_mod( "reason_{$i}_icon" ),
                    'title' => $title,
                    'text'  => $text,
                );
            }
        }
        $quotes = array_values(
            array_filter(
                three_to_five_get_quote_items(),
                function ( $q ) {
                    return ! empty( $q['text'] );
                }
            )
        );
        $data['why'] = array(
            'title'       => three_to_five_old_mod( 'reasons_title', __( 'Key Benefits', '3to5' ) ),
            'graphic'     => three_to_five_old_mod( 'reasons_graphic' ),
            'graphic_alt' => '',
            'reasons'     => $reasons,
            'quotes'      => $quotes,
        );
    }

    if ( three_to_five_old_mod( 'action_enable', true ) ) {
        $steps = array();
        for ( $i = 1; $i <= 3; $i++ ) {
            $title = three_to_five_old_mod( "step_{$i}_title" );
            $text  = three_to_five_old_mod( "step_{$i}_text" );
            if ( ! $title || ! $text ) {
                continue;
            }
            $step = array(
                'title' => $title,
                'text'  => $text,
            );
            if ( three_to_five_old_mod( "step_{$i}_btn_text" ) && three_to_five_old_mod( "step_{$i}_btn_link" ) ) {
                $step['button'] = array(
                    'text'   => three_to_five_old_mod( "step_{$i}_btn_text" ),
                    'url'    => three_to_five_old_mod( "step_{$i}_btn_link" ),
                    'newtab' => three_to_five_old_mod( "step_{$i}_btn_newtab", false ),
                );
            }
            $steps[] = $step;
        }
        $data['action'] = array(
            'title'    => three_to_five_old_mod( 'action_title', __( 'How to Sign the Petition', '3to5' ) ),
            'subtitle' => three_to_five_old_mod( 'action_subtitle', '' ),
            'image'    => three_to_five_old_mod( 'action_bg' ),
            'overlay'  => $primary,
            'steps'    => $steps,
        );
    }

    $locations = array_values(
        array_filter(
            three_to_five_get_location_items(),
            function ( $l ) {
                return ! empty( $l['name'] );
            }
        )
    );
    if ( three_to_five_old_mod( 'locations_enable', true ) && $locations ) {
        $data['locations'] = array(
            'title' => three_to_five_old_mod( 'locations_title', __( 'Where to Sign', '3to5' ) ),
            'items' => $locations,
        );
    }

    if ( three_to_five_old_mod( 'faq_enable', true ) ) {
        $data['faq'] = array(
            'title' => three_to_five_old_mod( 'faq_title', __( 'Frequently Asked Questions', '3to5' ) ),
            'items' => three_to_five_get_faq_items(),
        );
    }

    if ( three_to_five_old_mod( 'contact_enable', true ) ) {
        $vol_link = three_to_five_old_mod( 'volunteer_btn_link' );
        $vol_text = three_to_five_old_mod( 'volunteer_btn_text', __( 'Become a Volunteer', '3to5' ) );
        if ( ! $vol_link && $email ) {
            $vol_link = 'mailto:' . $email . '?subject=' . rawurlencode( $vol_text );
        }
        $data['contact'] = array(
            'title'            => three_to_five_old_mod( 'contact_title', __( 'Get Involved', '3to5' ) ),
            'email'            => $email,
            'phone'            => $phone,
            'social'           => $social,
            'volunteer_title'  => three_to_five_old_mod( 'volunteer_title', __( 'Volunteer', '3to5' ) ),
            'volunteer_text'   => three_to_five_old_mod( 'volunteer_text', '' ),
            'volunteer_button' => $vol_link ? array(
                'text'   => $vol_text,
                'url'    => $vol_link,
                'newtab' => three_to_five_old_mod( 'volunteer_btn_newtab', false ),
            ) : array(),
        );
    }

    $footer_donate = array();
    if ( three_to_five_old_mod( 'footer_donation_enable', true ) ) {
        $link          = three_to_five_old_mod( 'footer_donation_btn_link' );
        $footer_donate = array(
            'title'  => three_to_five_old_mod( 'footer_donation_title', __( 'Support the Campaign', '3to5' ) ),
            'text'   => three_to_five_old_mod( 'footer_donation_text', __( 'Every dollar helps us reach more voters and expand representation in Lewis County.', '3to5' ) ),
            'button' => array(
                'text'   => three_to_five_old_mod( 'footer_donation_btn_text', __( 'Make a Donation', '3to5' ) ),
                'url'    => $link ? $link : $donate_url,
                'newtab' => $donate_newtab,
            ),
        );
    }

    $data['footer'] = array(
        'about_title' => get_bloginfo( 'name' ),
        'about_text'  => $data['hero']['subtitle'],
        'links'       => array(
            __( 'About', '3to5' )             => home_url( '/#about' ),
            __( 'Sign the Petition', '3to5' ) => home_url( '/#action' ),
            __( 'FAQ', '3to5' )               => home_url( '/#faq' ),
            __( 'Contact', '3to5' )           => home_url( '/#contact' ),
        ),
        'email'       => $email,
        'phone'       => $phone,
        'social'      => $social,
        'donate'      => $footer_donate,
        'paid_for'    => three_to_five_old_mod( 'footer_text', __( 'Paid for by the 3 to 5 Campaign Committee.', '3to5' ) ),
    );

    $data['share'] = array(
        'title'       => three_to_five_old_mod( 'og_title', '' ),
        'description' => three_to_five_old_mod( 'og_description', '' ),
        'image'       => three_to_five_old_mod( 'og_image', '' ),
    );

    return $data;
}

/**
 * Build the front page markup from collected section data.
 *
 * @param array $data From three_to_five_collect_legacy_content().
 * @return string
 */
function three_to_five_build_front_page_content( $data ) {
    $order  = array( 'hero', 'donate', 'about', 'why', 'action', 'locations', 'faq', 'contact' );
    $blocks = array();
    foreach ( $order as $section ) {
        if ( ! empty( $data[ $section ] ) ) {
            $blocks[] = call_user_func( 'three_to_five_section_' . $section, $data[ $section ] );
        }
    }
    return implode( "\n\n", $blocks );
}

/**
 * Run the migration. Safe to call more than once: it reuses the page and
 * footer it made the first time instead of creating duplicates.
 *
 * @return int|WP_Error Front page ID.
 */
function three_to_five_run_migration() {
    $data = three_to_five_collect_legacy_content();

    $page_id = (int) get_option( '3to5_front_page_id' );
    $page    = array(
        'post_type'    => 'page',
        'post_status'  => 'publish',
        'post_title'   => $data['share']['title'] ? $data['share']['title'] : get_bloginfo( 'name' ),
        'post_excerpt' => $data['share']['description'],
        'post_content' => three_to_five_build_front_page_content( $data ),
    );
    if ( $page_id && get_post( $page_id ) ) {
        $page['ID'] = $page_id;
        $page_id    = wp_update_post( wp_slash( $page ), true );
    } else {
        $page_id = wp_insert_post( wp_slash( $page ), true );
    }
    if ( is_wp_error( $page_id ) ) {
        return $page_id;
    }
    update_option( '3to5_front_page_id', $page_id );
    update_post_meta( $page_id, '_wp_page_template', 'default' );

    if ( $data['share']['image'] ) {
        $image_id = attachment_url_to_postid( $data['share']['image'] );
        if ( $image_id ) {
            set_post_thumbnail( $page_id, $image_id );
        }
    }

    $footer_id = (int) get_option( '3to5_footer_block_id' );
    $footer    = array(
        'post_type'    => 'wp_block',
        'post_status'  => 'publish',
        'post_title'   => __( 'Site Footer', '3to5' ),
        'post_name'    => 'site-footer',
        'post_content' => three_to_five_section_footer( $data['footer'] ),
    );
    if ( $footer_id && get_post( $footer_id ) ) {
        $footer['ID'] = $footer_id;
        $footer_id    = wp_update_post( wp_slash( $footer ), true );
    } else {
        $footer_id = wp_insert_post( wp_slash( $footer ), true );
    }
    if ( ! is_wp_error( $footer_id ) ) {
        update_option( '3to5_footer_block_id', $footer_id );
    }

    update_option( 'show_on_front', 'page' );
    update_option( 'page_on_front', $page_id );

    return $page_id;
}

/**
 * Admin notice offering the migration.
 */
function three_to_five_migration_notice() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    if ( isset( $_GET['3to5-migrated'] ) && three_to_five_front_page_ready() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $edit = get_edit_post_link( (int) get_option( 'page_on_front' ) );
        printf(
            '<div class="notice notice-success"><p>%s <a href="%s">%s</a></p></div>',
            esc_html__( 'Your front page is now a regular page you can edit in the block editor.', '3to5' ),
            esc_url( $edit ),
            esc_html__( 'Edit the front page', '3to5' )
        );
        return;
    }

    if ( three_to_five_front_page_ready() ) {
        return;
    }

    $url = wp_nonce_url( admin_url( 'admin-post.php?action=3to5_migrate' ), '3to5_migrate' );
    printf(
        '<div class="notice notice-warning"><p><strong>%s</strong> %s</p><p><a class="button button-primary" href="%s">%s</a></p></div>',
        esc_html__( '3 to 5 theme:', '3to5' ),
        esc_html__( 'Your page content is still stored in the old Customizer settings. Move it into a regular page that you edit in the block editor. Nothing is deleted, and the site looks the same afterward.', '3to5' ),
        esc_url( $url ),
        esc_html__( 'Move content to an editable front page', '3to5' )
    );
}
add_action( 'admin_notices', 'three_to_five_migration_notice' );

/**
 * Handle the migration button.
 */
function three_to_five_handle_migration() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'You do not have permission to do this.', '3to5' ), 403 );
    }
    check_admin_referer( '3to5_migrate' );

    $result = three_to_five_run_migration();
    if ( is_wp_error( $result ) ) {
        wp_die( esc_html( $result->get_error_message() ) );
    }

    wp_safe_redirect( admin_url( 'index.php?3to5-migrated=1' ) );
    exit;
}
add_action( 'admin_post_3to5_migrate', 'three_to_five_handle_migration' );
