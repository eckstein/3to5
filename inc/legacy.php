<?php
/**
 * Readers for the content that used to live in Customizer theme mods.
 *
 * The Customizer panels are gone. These readers stay so that
 * template-parts/legacy-front.php keeps the old page working until the
 * front page is built, and so the migration in inc/migrate.php can read the
 * old values.
 *
 * @package 3to5
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Get FAQ items as array
 */
function three_to_five_get_faq_items() {
    $default_faqs = array(
        array(
            'question' => __( 'How many signatures are needed?', '3to5' ),
            'answer'   => __( 'We need to collect a specific number of valid signatures from registered voters in Lewis County. Every signature counts toward getting this measure on the ballot.', '3to5' ),
        ),
        array(
            'question' => __( 'Who can sign the petition?', '3to5' ),
            'answer'   => __( 'Any registered voter who resides in Lewis County can sign the petition. You will need to provide valid identification.', '3to5' ),
        ),
        array(
            'question' => __( 'When is the deadline?', '3to5' ),
            'answer'   => __( 'We have a limited time to collect all necessary signatures. Please sign as soon as possible and encourage others to do the same.', '3to5' ),
        ),
    );

    $faqs = get_theme_mod( '3to5_faq_items', wp_json_encode( $default_faqs ) );

    if ( is_string( $faqs ) ) {
        $faqs = json_decode( $faqs, true );
    }

    if ( ! is_array( $faqs ) ) {
        return $default_faqs;
    }

    return $faqs;
}

/**
 * Get location items as array
 */
function three_to_five_get_location_items() {
    $default_locations = array();

    $locations = get_theme_mod( '3to5_location_items', wp_json_encode( $default_locations ) );

    if ( is_string( $locations ) ) {
        $locations = json_decode( $locations, true );
    }

    if ( ! is_array( $locations ) ) {
        return $default_locations;
    }

    return $locations;
}

/**
 * Get quote items as array
 */
function three_to_five_get_quote_items() {
    $default_quotes = array();

    $quotes = get_theme_mod( '3to5_quote_items', wp_json_encode( $default_quotes ) );

    if ( is_string( $quotes ) ) {
        $quotes = json_decode( $quotes, true );
    }

    if ( ! is_array( $quotes ) ) {
        return $default_quotes;
    }

    return $quotes;
}

/**
 * Extract YouTube video ID from URL
 */
function three_to_five_get_youtube_id( $url ) {
    $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i';
    if ( preg_match( $pattern, $url, $matches ) ) {
        return $matches[1];
    }
    return '';
}

/**
 * Extract Vimeo video ID from URL
 */
function three_to_five_get_vimeo_id( $url ) {
    $pattern = '/(?:vimeo\.com\/)(\d+)/i';
    if ( preg_match( $pattern, $url, $matches ) ) {
        return $matches[1];
    }
    return '';
}
