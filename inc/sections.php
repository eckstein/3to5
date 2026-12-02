<?php
/**
 * Builders for each front page section.
 *
 * Each builder takes plain data and returns block markup made of core
 * blocks. The one-time migration fills them with the old Customizer values;
 * the block patterns fill them with sample text so a section can be added
 * again from the editor's pattern inserter.
 *
 * Every section is a Group (or a Cover, for sections with a background
 * image) whose class names match the theme's stylesheet, so the page looks
 * the same as before.
 *
 * @package 3to5
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Outer section wrapper: <section class="… section"><div class="container">.
 *
 * @param string $inner  Inner markup.
 * @param string $class  Section class names.
 * @param string $anchor Section id (used by the menu links).
 * @return string
 */
function three_to_five_section_wrap( $inner, $class, $anchor ) {
    return three_to_five_group(
        three_to_five_group( $inner, array( 'className' => 'container' ) ),
        array(
            'tagName'   => 'section',
            'className' => $class,
            'anchor'    => $anchor,
        )
    );
}

/**
 * Hero.
 *
 * @param array $d tagline, title, subtitle, buttons, image, video_url, overlay.
 * @return string
 */
function three_to_five_section_hero( $d ) {
    $inner  = '';
    $inner .= ! empty( $d['tagline'] ) ? three_to_five_paragraph( esc_html( $d['tagline'] ), 'hero__tagline' ) : '';
    $inner .= three_to_five_heading( esc_html( $d['title'] ), 1, 'hero__title' );
    $inner .= ! empty( $d['subtitle'] ) ? three_to_five_paragraph( esc_html( $d['subtitle'] ), 'hero__subtitle' ) : '';
    $inner .= three_to_five_buttons( $d['buttons'], 'hero__buttons' );

    if ( ! empty( $d['video_url'] ) ) {
        $inner .= three_to_five_group( three_to_five_video_embed( $d['video_url'] ), array( 'className' => 'hero__video' ) );
    }

    $inner = three_to_five_group( $inner, array( 'className' => 'hero__content' ) );

    return three_to_five_cover(
        $inner,
        isset( $d['image'] ) ? $d['image'] : '',
        $d['overlay'],
        array(
            'className' => 'hero',
            'anchor'    => 'home',
            'dimRatio'  => 90,
        )
    );
}

/**
 * Donation stripe.
 *
 * @param array $d text, button (text, url, newtab).
 * @return string
 */
function three_to_five_section_donate( $d ) {
    $text  = three_to_five_paragraph( '&#10084;', 'donation-stripe__icon' );
    $text .= three_to_five_paragraph( esc_html( $d['text'] ) );

    $inner = three_to_five_group( $text, array( 'className' => 'donation-stripe__text' ) );
    $inner .= three_to_five_buttons( array( array_merge( $d['button'], array( 'style' => 'donate' ) ) ) );

    return three_to_five_group(
        three_to_five_group(
            three_to_five_group( $inner, array( 'className' => 'donation-stripe__inner' ) ),
            array( 'className' => 'container' )
        ),
        array(
            'tagName'   => 'section',
            'className' => 'donation-stripe',
            'anchor'    => 'donate',
        )
    );
}

/**
 * About.
 *
 * @param array $d image, image_alt, title, content (HTML).
 * @return string
 */
function three_to_five_section_about( $d ) {
    $grid = '';
    if ( ! empty( $d['image'] ) ) {
        $grid .= three_to_five_group( three_to_five_image( $d['image'], $d['image_alt'] ), array( 'className' => 'about__image' ) );
    }
    $content = three_to_five_heading( esc_html( $d['title'] ), 2 ) . three_to_five_html_to_blocks( $d['content'] );
    $grid   .= three_to_five_group( $content, array( 'className' => 'about__content' ) );

    return three_to_five_section_wrap( three_to_five_group( $grid, array( 'className' => 'about__grid' ) ), 'about section', 'about' );
}

/**
 * Reasons, map graphic and quotes.
 *
 * @param array $d title, graphic, graphic_alt, reasons (icon, title, text), quotes (text, author, title).
 * @return string
 */
function three_to_five_section_why( $d ) {
    $inner = three_to_five_heading( esc_html( $d['title'] ), 2, '', 'center' );

    if ( ! empty( $d['graphic'] ) ) {
        $inner .= three_to_five_group( three_to_five_image( $d['graphic'], $d['graphic_alt'] ), array( 'className' => 'why__graphic' ) );
    }

    $cards = '';
    foreach ( $d['reasons'] as $reason ) {
        $card   = ! empty( $reason['icon'] ) ? three_to_five_paragraph( esc_html( $reason['icon'] ), 'reason-card__icon' ) : '';
        $card  .= three_to_five_heading( esc_html( $reason['title'] ), 3, 'reason-card__title' );
        $card  .= three_to_five_paragraph( esc_html( $reason['text'] ), 'reason-card__text' );
        $cards .= three_to_five_group( $card, array( 'className' => 'reason-card' ) );
    }
    $inner .= three_to_five_group( $cards, array( 'className' => 'why__grid' ) );

    if ( ! empty( $d['quotes'] ) ) {
        $quotes = '';
        foreach ( $d['quotes'] as $quote ) {
            $cite = '';
            if ( ! empty( $quote['author'] ) ) {
                $cite = esc_html( $quote['author'] );
                if ( ! empty( $quote['title'] ) ) {
                    $cite .= '<br>' . esc_html( $quote['title'] );
                }
            }
            $quotes .= three_to_five_quote( $quote['text'], $cite );
        }
        $inner .= three_to_five_group( $quotes, array( 'className' => 'quotes' ) );
    }

    return three_to_five_section_wrap( $inner, 'why section section--alt', 'why' );
}

/**
 * Take action steps.
 *
 * @param array $d title, subtitle, image, overlay, steps (title, text, button).
 * @return string
 */
function three_to_five_section_action( $d ) {
    $inner  = three_to_five_heading( esc_html( $d['title'] ), 2, '', 'center' );
    $inner .= ! empty( $d['subtitle'] ) ? three_to_five_paragraph( esc_html( $d['subtitle'] ), '', 'center' ) : '';

    $steps = '';
    foreach ( $d['steps'] as $step ) {
        $s  = three_to_five_heading( esc_html( $step['title'] ), 3, 'action-step__title' );
        $s .= three_to_five_paragraph( esc_html( $step['text'] ), 'action-step__text' );
        if ( ! empty( $step['button'] ) ) {
            $s .= three_to_five_buttons( array( array_merge( $step['button'], array( 'style' => 'accent' ) ) ) );
        }
        $steps .= three_to_five_group( $s, array( 'className' => 'action-step' ) );
    }
    $inner .= three_to_five_group( $steps, array( 'className' => 'action__grid' ) );
    $inner  = three_to_five_group( $inner, array( 'className' => 'container' ) );

    return three_to_five_cover(
        $inner,
        isset( $d['image'] ) ? $d['image'] : '',
        $d['overlay'],
        array(
            'className' => 'action section',
            'anchor'    => 'action',
            'dimRatio'  => ! empty( $d['image'] ) ? 80 : 100,
        )
    );
}

/**
 * Signing locations.
 *
 * @param array $d title, items (name, address, hours), note (HTML).
 * @return string
 */
function three_to_five_section_locations( $d ) {
    $inner = three_to_five_heading( esc_html( $d['title'] ), 2, '', 'center' );

    $cards = '';
    foreach ( $d['items'] as $item ) {
        $card  = three_to_five_heading( esc_html( $item['name'] ), 3, 'location-card__name' );
        $card .= ! empty( $item['address'] ) ? three_to_five_paragraph( esc_html( $item['address'] ), 'location-card__address' ) : '';
        $card .= ! empty( $item['hours'] ) ? three_to_five_paragraph( '<strong>' . esc_html__( 'Hours:', '3to5' ) . '</strong> ' . esc_html( $item['hours'] ), 'location-card__hours' ) : '';
        $cards .= three_to_five_group( $card, array( 'className' => 'location-card' ) );
    }
    $inner .= three_to_five_group( $cards, array( 'className' => 'locations__list' ) );

    return three_to_five_section_wrap( $inner, 'locations section section--alt', 'locations' );
}

/**
 * FAQ as Details blocks.
 *
 * @param array $d title, items (question, answer HTML).
 * @return string
 */
function three_to_five_section_faq( $d ) {
    $inner = three_to_five_heading( esc_html( $d['title'] ), 2, '', 'center' );

    $items = '';
    foreach ( $d['items'] as $item ) {
        if ( empty( $item['question'] ) || empty( $item['answer'] ) ) {
            continue;
        }
        $items .= three_to_five_details( $item['question'], three_to_five_html_to_blocks( $item['answer'] ) );
    }
    $inner .= three_to_five_group( $items, array( 'className' => 'faq__list' ) );

    return three_to_five_section_wrap( $inner, 'faq section', 'faq' );
}

/**
 * Contact and volunteer.
 *
 * @param array $d title, email, phone, social, volunteer_title, volunteer_text, volunteer_button.
 * @return string
 */
function three_to_five_section_contact( $d ) {
    $inner = three_to_five_heading( esc_html( $d['title'] ), 2, '', 'center' );

    $info = three_to_five_heading( esc_html__( 'Contact Us', '3to5' ), 3 );
    if ( ! empty( $d['email'] ) ) {
        $info .= three_to_five_paragraph( '<strong>' . esc_html__( 'Email', '3to5' ) . '</strong><br><a href="mailto:' . esc_attr( $d['email'] ) . '">' . esc_html( $d['email'] ) . '</a>', 'contact__item' );
    }
    if ( ! empty( $d['phone'] ) ) {
        $info .= three_to_five_paragraph( '<strong>' . esc_html__( 'Phone', '3to5' ) . '</strong><br><a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $d['phone'] ) ) . '">' . esc_html( $d['phone'] ) . '</a>', 'contact__item' );
    }
    $info .= three_to_five_social_links( $d['social'] );

    $vol  = three_to_five_heading( esc_html( $d['volunteer_title'] ), 3 );
    $vol .= three_to_five_paragraph( esc_html( $d['volunteer_text'] ) );
    $buttons = array();
    if ( ! empty( $d['volunteer_button'] ) ) {
        $buttons[] = array_merge( $d['volunteer_button'], array( 'style' => 'primary' ) );
    }
    $buttons[] = array(
        'text'  => __( 'Get Updates', '3to5' ),
        'url'   => '#get-updates',
        'style' => 'outline',
    );
    $vol .= three_to_five_buttons( $buttons );

    $grid  = three_to_five_group( $info, array( 'className' => 'contact__info' ) );
    $grid .= three_to_five_group( $vol, array( 'className' => 'contact__volunteer' ) );
    $inner .= three_to_five_group( $grid, array( 'className' => 'contact__grid' ) );

    return three_to_five_section_wrap( $inner, 'contact section section--alt', 'contact' );
}

/**
 * Site footer content (stored as a synced pattern).
 *
 * @param array $d about_title, about_text, links (text => url), email, phone, social, donate, paid_for (HTML).
 * @return string
 */
function three_to_five_section_footer( $d ) {
    $about = three_to_five_heading( esc_html( $d['about_title'] ), 3 ) . three_to_five_paragraph( esc_html( $d['about_text'] ) );

    $items = '';
    foreach ( $d['links'] as $text => $url ) {
        $items .= three_to_five_block( 'list-item', array(), '<li><a href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a></li>' );
    }
    $links  = three_to_five_heading( esc_html__( 'Quick Links', '3to5' ), 4 );
    $links .= three_to_five_block( 'list', array(), '<ul class="wp-block-list">' . $items . '</ul>' );
    $links .= three_to_five_buttons(
        array(
            array(
                'text' => __( 'Get Updates', '3to5' ),
                'url'  => '#get-updates',
            ),
        )
    );

    $contact = three_to_five_heading( esc_html__( 'Contact Us', '3to5' ), 4 );
    if ( ! empty( $d['email'] ) ) {
        $contact .= three_to_five_paragraph( '<a href="mailto:' . esc_attr( $d['email'] ) . '">' . esc_html( $d['email'] ) . '</a>' );
    }
    if ( ! empty( $d['phone'] ) ) {
        $contact .= three_to_five_paragraph( '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $d['phone'] ) ) . '">' . esc_html( $d['phone'] ) . '</a>' );
    }
    $contact .= three_to_five_social_links( $d['social'] );

    $grid  = three_to_five_group( $about, array( 'className' => 'footer__about' ) );
    $grid .= three_to_five_group( $links, array( 'className' => 'footer__links' ) );
    $grid .= three_to_five_group( $contact, array( 'className' => 'footer__contact' ) );
    $out   = three_to_five_group( $grid, array( 'className' => 'footer__grid' ) );

    if ( ! empty( $d['donate'] ) ) {
        $don  = three_to_five_heading( esc_html( $d['donate']['title'] ), 4 );
        $don .= three_to_five_paragraph( esc_html( $d['donate']['text'] ) );
        $don .= three_to_five_buttons( array( $d['donate']['button'] ) );
        $out .= three_to_five_group( three_to_five_group( $don, array( 'className' => 'footer__donate-content' ) ), array( 'className' => 'footer__donate' ) );
    }

    if ( ! empty( $d['paid_for'] ) ) {
        $out .= three_to_five_group( three_to_five_paragraph( three_to_five_clean_inline( $d['paid_for'] ) ), array( 'className' => 'footer__paid-for' ) );
    }

    return $out;
}
