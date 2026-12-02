<?php
/**
 * Title: Pledge to sign
 * Slug: 3to5/pledge
 * Categories: 3to5
 * Description: Headline, live pledge counter and the pledge form.
 *
 * @package 3to5
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$inner  = three_to_five_heading( esc_html__( 'Pledge to Sign the Petition', '3to5' ), 2, 'pledge-section__title', 'center' );
$inner .= three_to_five_paragraph( esc_html__( 'Petitions have to be signed in ink, so you can’t sign online. Tell us you’re in and we’ll make it easy: we’ll let you know about a signing near you, or bring a petition sheet to you.', '3to5' ), 'pledge-section__intro', 'center' );
$inner .= three_to_five_block( 'threetofive/pledge-count' );
$inner .= three_to_five_block( 'threetofive/pledge-form' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo three_to_five_section_wrap( $inner, 'pledge-section section', 'pledge' );
