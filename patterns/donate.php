<?php
/**
 * Title: Donate stripe
 * Slug: 3to5/donate
 * Categories: 3to5
 * Description: Colored strip with a short appeal and a Donate button.
 *
 * @package 3to5
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo three_to_five_section_donate( array(
    'text'   => __( 'Chip in to help us improve representation in Lewis County!', '3to5' ),
    'button' => array( 'text' => __( 'Donate Now', '3to5' ), 'url' => '#', 'newtab' => true ),
) );
