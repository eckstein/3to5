<?php
/**
 * Title: Hero
 * Slug: 3to5/hero
 * Categories: 3to5
 * Description: Big banner with background image, headline, buttons and optional video.
 *
 * @package 3to5
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

echo three_to_five_section_hero( array(
    'tagline'  => __( 'Lewis County Citizens for Commission Reform', '3to5' ),
    'title'    => __( '3 to 5 Committee', '3to5' ),
    'subtitle' => __( 'Expand the Board of Commissioners by a vote of the people', '3to5' ),
    'buttons'  => array(
        array( 'text' => __( 'Sign the Petition', '3to5' ), 'url' => '#action', 'style' => 'primary' ),
        array( 'text' => __( 'Learn More', '3to5' ), 'url' => '#about', 'style' => 'outline' ),
    ),
    'overlay'  => three_to_five_colors()['primary'],
) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
