<?php
/**
 * Title: About
 * Slug: 3to5/about
 * Categories: 3to5
 * Description: Image beside a heading and a few paragraphs.
 *
 * @package 3to5
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo three_to_five_section_about( array(
    'image'     => '',
    'image_alt' => '',
    'title'     => __( 'Why expand to 5 commissioners?', '3to5' ),
    'content'   => __( 'Write a few short paragraphs here.', '3to5' ),
) );
