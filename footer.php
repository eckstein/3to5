<?php
/**
 * The footer template
 *
 * The footer content is the "Site Footer" synced pattern
 * (Appearance > Edit Footer). Only the copyright line lives here.
 *
 * @package 3to5
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
</main><!-- #main -->

<footer class="site-footer" role="contentinfo">
    <div class="container">
        <?php three_to_five_footer_content(); ?>

        <div class="footer__bottom">
            <p>
                &copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>.
                <?php esc_html_e( 'All rights reserved.', '3to5' ); ?>
            </p>
        </div>
    </div>
</footer>

<?php get_template_part( 'template-parts/email-modal' ); ?>

<?php wp_footer(); ?>
</body>
</html>
