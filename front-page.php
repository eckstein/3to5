<?php
/**
 * Front page.
 *
 * Shows the page set under Settings > Reading > "Your homepage displays",
 * edited in the block editor. Until the old Customizer content has been
 * moved into that page, the old layout is shown instead.
 *
 * @package 3to5
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

if ( three_to_five_front_page_ready() ) {
    while ( have_posts() ) {
        the_post();
        the_content();
    }
} else {
    get_template_part( 'template-parts/legacy-front' );
}

get_footer();
