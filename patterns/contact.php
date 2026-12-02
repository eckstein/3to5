<?php
/**
 * Title: Contact and volunteer
 * Slug: 3to5/contact
 * Categories: 3to5
 * Description: Contact details, social links, and volunteer and Get Updates buttons.
 *
 * @package 3to5
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo three_to_five_section_contact( array(
    'title'            => __( 'Get Involved', '3to5' ),
    'email'            => 'lewiscounty3to5@gmail.com',
    'phone'            => '',
    'social'           => array(),
    'volunteer_title'  => __( 'Volunteer & Stay Updated', '3to5' ),
    'volunteer_text'   => __( 'We need volunteers to help us collect signatures.', '3to5' ),
    'volunteer_button' => array( 'text' => __( 'Request signature sheets', '3to5' ), 'url' => '#', 'newtab' => true ),
) );
