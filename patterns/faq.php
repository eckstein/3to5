<?php
/**
 * Title: FAQ
 * Slug: 3to5/faq
 * Categories: 3to5
 * Description: Questions that open and close. Duplicate a question block to add one.
 *
 * @package 3to5
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo three_to_five_section_faq( array(
    'title' => __( 'Frequently Asked Questions', '3to5' ),
    'items' => array(
        array( 'question' => __( 'A common question?', '3to5' ), 'answer' => __( 'The answer.', '3to5' ) ),
        array( 'question' => __( 'Another question?', '3to5' ), 'answer' => __( 'The answer.', '3to5' ) ),
    ),
) );
