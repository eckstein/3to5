<?php
/**
 * Title: Take action steps
 * Slug: 3to5/take-action
 * Categories: 3to5
 * Description: Numbered steps, each with a short text and a button.
 *
 * @package 3to5
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo three_to_five_section_action( array(
    'title'    => __( 'Take Action Today', '3to5' ),
    'subtitle' => __( 'This is a citizen-led initiative. Here is how you can help.', '3to5' ),
    'image'    => '',
    'overlay'  => three_to_five_colors()['primary'],
    'steps'    => array(
        array( 'title' => __( 'Volunteer', '3to5' ), 'text' => __( 'Describe the first step.', '3to5' ), 'button' => array( 'text' => __( 'Sign up', '3to5' ), 'url' => '#', 'newtab' => true ) ),
        array( 'title' => __( 'Collect by mail', '3to5' ), 'text' => __( 'Describe the second step.', '3to5' ), 'button' => array( 'text' => __( 'Request sheets', '3to5' ), 'url' => '#', 'newtab' => true ) ),
        array( 'title' => __( 'Host a location', '3to5' ), 'text' => __( 'Describe the third step.', '3to5' ), 'button' => array( 'text' => __( 'Become a host', '3to5' ), 'url' => '#', 'newtab' => true ) ),
    ),
) );
