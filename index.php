<?php
/**
 * Fallback template for any other page or post.
 *
 * @package 3to5
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>
<div class="section">
    <div class="container entry-content">
        <?php
        if ( have_posts() ) :
            while ( have_posts() ) :
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
                    <?php the_content(); ?>
                </article>
                <?php
            endwhile;
        else :
            ?>
            <h1><?php esc_html_e( 'Nothing here', '3to5' ); ?></h1>
            <p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the home page', '3to5' ); ?></a></p>
            <?php
        endif;
        ?>
    </div>
</div>
<?php
get_footer();
