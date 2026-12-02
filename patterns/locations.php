<?php
/**
 * Title: Where to sign
 * Slug: 3to5/locations
 * Categories: 3to5
 * Description: Cards listing signing locations with address and hours.
 *
 * @package 3to5
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo three_to_five_section_locations( array(
    'title' => __( 'Where to Sign', '3to5' ),
    'items' => array(
        array( 'name' => __( 'Location name', '3to5' ), 'address' => __( 'Street address', '3to5' ), 'hours' => __( 'Days and hours', '3to5' ) ),
        array( 'name' => __( 'Location name', '3to5' ), 'address' => __( 'Street address', '3to5' ), 'hours' => __( 'Days and hours', '3to5' ) ),
    ),
) );
