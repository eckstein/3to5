<?php
/**
 * Title: Reasons and quotes
 * Slug: 3to5/reasons
 * Categories: 3to5
 * Description: Heading, three reason cards and a row of supporter quotes.
 *
 * @package 3to5
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo three_to_five_section_why( array(
    'title'       => __( "Let's level up Lewis County", '3to5' ),
    'graphic'     => '',
    'graphic_alt' => '',
    'reasons'     => array(
        array( 'icon' => '👥', 'title' => __( 'Better Representation', '3to5' ), 'text' => __( 'Five commissioners means more communities have a voice at the table.', '3to5' ) ),
        array( 'icon' => '🌟', 'title' => __( 'Diverse Perspectives', '3to5' ), 'text' => __( 'More commissioners bring more backgrounds and viewpoints.', '3to5' ) ),
        array( 'icon' => '✅', 'title' => __( 'Increased Accountability', '3to5' ), 'text' => __( 'Smaller districts mean clearer lines of accountability.', '3to5' ) ),
    ),
    'quotes'      => array(
        array( 'text' => __( 'A supporter quote goes here.', '3to5' ), 'author' => __( 'Name', '3to5' ), 'title' => __( 'Town', '3to5' ) ),
        array( 'text' => __( 'Another supporter quote goes here.', '3to5' ), 'author' => __( 'Name', '3to5' ), 'title' => __( 'Town', '3to5' ) ),
    ),
) );
