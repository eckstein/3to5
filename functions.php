<?php
/**
 * 3 to 5 Theme Functions
 *
 * The front page is a regular WordPress page edited in the block editor.
 * The footer is a synced pattern ("Site Footer") edited under
 * Appearance > Patterns. There are no Customizer panels.
 *
 * @package 3to5
 * @version 2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'THREE_TO_FIVE_VERSION', '2.1.0' );
define( 'THREE_TO_FIVE_DIR', get_template_directory() );
define( 'THREE_TO_FIVE_URI', get_template_directory_uri() );

require_once THREE_TO_FIVE_DIR . '/inc/legacy.php';
require_once THREE_TO_FIVE_DIR . '/inc/block-markup.php';
require_once THREE_TO_FIVE_DIR . '/inc/sections.php';
require_once THREE_TO_FIVE_DIR . '/inc/migrate.php';
require_once THREE_TO_FIVE_DIR . '/inc/pledge.php';

/**
 * Theme setup
 */
function three_to_five_setup() {
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );

    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Block editor.
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'editor-styles' );
    add_editor_style( array( 'style.css', 'assets/css/editor.css' ) );
    add_theme_support( 'editor-color-palette', three_to_five_palette() );

    // The page excerpt is used as the meta description and share text.
    add_post_type_support( 'page', 'excerpt' );

    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', '3to5' ),
        'footer'  => esc_html__( 'Footer Menu', '3to5' ),
    ) );
}
add_action( 'after_setup_theme', 'three_to_five_setup' );

/**
 * Brand colors. These were Customizer settings; the saved values are kept.
 *
 * @return array
 */
function three_to_five_colors() {
    return array(
        'primary'   => sanitize_hex_color( get_theme_mod( '3to5_color_primary', '#1e3a5f' ) ),
        'secondary' => sanitize_hex_color( get_theme_mod( '3to5_color_secondary', '#c9a227' ) ),
    );
}

/**
 * Editor color palette.
 *
 * @return array
 */
function three_to_five_palette() {
    $colors = three_to_five_colors();
    return array(
        array( 'name' => __( 'Primary', '3to5' ), 'slug' => 'primary', 'color' => $colors['primary'] ),
        array( 'name' => __( 'Accent', '3to5' ), 'slug' => 'secondary', 'color' => $colors['secondary'] ),
        array( 'name' => __( 'White', '3to5' ), 'slug' => 'white', 'color' => '#ffffff' ),
        array( 'name' => __( 'Light gray', '3to5' ), 'slug' => 'light-gray', 'color' => '#f8f9fa' ),
        array( 'name' => __( 'Text', '3to5' ), 'slug' => 'text', 'color' => '#333333' ),
    );
}

/**
 * CSS variables for the brand colors.
 *
 * @return string
 */
function three_to_five_color_css() {
    $colors = three_to_five_colors();
    // The second selector beats the copy of style.css loaded into the editor.
    return ":root,:root .editor-styles-wrapper{--color-primary:{$colors['primary']};--color-secondary:{$colors['secondary']};--color-hero-overlay:{$colors['primary']}d9;}";
}

/**
 * Button styles shown in the editor's Styles panel.
 */
function three_to_five_register_block_styles() {
    $styles = array(
        'primary' => __( 'Accent', '3to5' ),
        'donate'  => __( 'Donate', '3to5' ),
        'accent'  => __( 'Accent (small)', '3to5' ),
    );
    foreach ( $styles as $name => $label ) {
        register_block_style( 'core/button', array( 'name' => $name, 'label' => $label ) );
    }

    register_block_pattern_category( '3to5', array( 'label' => __( '3 to 5 sections', '3to5' ) ) );
}
add_action( 'init', 'three_to_five_register_block_styles' );

/**
 * Whether the front page has a section with the given anchor.
 *
 * @param string $anchor Section id.
 * @return bool
 */
function three_to_five_front_page_has_section( $anchor ) {
    if ( ! three_to_five_front_page_ready() ) {
        return false;
    }
    $page = get_post( (int) get_option( 'page_on_front' ) );
    return $page && false !== strpos( $page->post_content, 'id="' . $anchor . '"' );
}

/**
 * Add Donate link to primary menu when the page has a donate section
 */
function three_to_five_add_donate_menu_item( $items, $args ) {
    if ( 'primary' !== $args->theme_location ) {
        return $items;
    }

    $has_donate = three_to_five_front_page_ready()
        ? three_to_five_front_page_has_section( 'donate' )
        : get_theme_mod( '3to5_donation_stripe_enable', true );

    if ( ! $has_donate ) {
        return $items;
    }

    $items .= '<li class="menu-item menu-item-donate"><a href="' . esc_url( home_url( '/#donate' ) ) . '">' . esc_html__( 'Donate', '3to5' ) . '</a></li>';

    return $items;
}
add_filter( 'wp_nav_menu_items', 'three_to_five_add_donate_menu_item', 10, 2 );

/**
 * Enqueue scripts and styles
 */
function three_to_five_scripts() {
    wp_enqueue_style(
        '3to5-style',
        get_stylesheet_uri(),
        array(),
        THREE_TO_FIVE_VERSION
    );
    wp_add_inline_style( '3to5-style', three_to_five_color_css() );

    wp_enqueue_script(
        '3to5-script',
        THREE_TO_FIVE_URI . '/assets/js/main.js',
        array(),
        THREE_TO_FIVE_VERSION,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'three_to_five_scripts' );

/**
 * Brand colors inside the block editor canvas.
 */
function three_to_five_editor_assets() {
    if ( ! is_admin() ) {
        return;
    }
    wp_register_style( '3to5-editor-colors', false, array(), THREE_TO_FIVE_VERSION );
    wp_enqueue_style( '3to5-editor-colors' );
    wp_add_inline_style( '3to5-editor-colors', three_to_five_color_css() );
}
add_action( 'enqueue_block_assets', 'three_to_five_editor_assets' );

/**
 * Print the site footer content: the "Site Footer" synced pattern, or the
 * old Customizer footer until the content has been moved.
 */
function three_to_five_footer_content() {
    $footer_id = (int) get_option( '3to5_footer_block_id' );
    if ( $footer_id && 'publish' === get_post_status( $footer_id ) ) {
        echo do_blocks( '<!-- wp:block {"ref":' . $footer_id . '} /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        return;
    }
    get_template_part( 'template-parts/legacy-footer' );
}

/**
 * Link to the footer pattern under Appearance.
 */
function three_to_five_admin_menu() {
    $footer_id = (int) get_option( '3to5_footer_block_id' );
    if ( $footer_id ) {
        add_theme_page(
            __( 'Edit Footer', '3to5' ),
            __( 'Edit Footer', '3to5' ),
            'edit_theme_options',
            'post.php?post=' . $footer_id . '&action=edit'
        );
    }
}
add_action( 'admin_menu', 'three_to_five_admin_menu' );

/**
 * Share text and image for the front page.
 *
 * @return array title, description, image.
 */
function three_to_five_share_data() {
    $data = array(
        'title'       => get_bloginfo( 'name' ),
        'description' => get_bloginfo( 'description' ),
        'image'       => '',
    );

    if ( three_to_five_front_page_ready() ) {
        $page                = get_post( (int) get_option( 'page_on_front' ) );
        $data['title']       = get_the_title( $page );
        $data['description'] = has_excerpt( $page ) ? wp_strip_all_tags( get_the_excerpt( $page ) ) : $data['description'];
        $data['image']       = (string) get_the_post_thumbnail_url( $page, 'full' );
    } else {
        $data['title']       = get_theme_mod( '3to5_og_title', '' ) ? get_theme_mod( '3to5_og_title' ) : $data['title'];
        $data['description'] = get_theme_mod( '3to5_og_description', '' ) ? get_theme_mod( '3to5_og_description' ) : $data['description'];
        $data['image']       = get_theme_mod( '3to5_og_image', '' );
    }

    if ( $data['image'] && is_ssl() ) {
        $data['image'] = set_url_scheme( $data['image'], 'https' );
    }

    return $data;
}

/**
 * Output meta description, Open Graph and Twitter Card tags
 */
function three_to_five_social_meta_tags() {
    if ( ! is_front_page() ) {
        return;
    }

    $share = three_to_five_share_data();
    ?>
    <?php if ( $share['description'] ) : ?>
    <meta name="description" content="<?php echo esc_attr( $share['description'] ); ?>">
    <?php endif; ?>
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo esc_url( home_url( '/' ) ); ?>">
    <meta property="og:title" content="<?php echo esc_attr( $share['title'] ); ?>">
    <?php if ( $share['description'] ) : ?>
    <meta property="og:description" content="<?php echo esc_attr( $share['description'] ); ?>">
    <?php endif; ?>
    <meta property="og:site_name" content="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
    <?php if ( $share['image'] ) : ?>
    <meta property="og:image" content="<?php echo esc_url( $share['image'] ); ?>">
    <meta property="og:image:alt" content="<?php echo esc_attr( $share['title'] ); ?>">
    <?php
        $image_id = attachment_url_to_postid( $share['image'] );
        $meta     = $image_id ? wp_get_attachment_image_src( $image_id, 'full' ) : false;
        if ( $meta ) {
            echo '<meta property="og:image:width" content="' . esc_attr( $meta[1] ) . '">' . "\n";
            echo '<meta property="og:image:height" content="' . esc_attr( $meta[2] ) . '">' . "\n";
        }
    ?>
    <?php endif; ?>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo esc_attr( $share['title'] ); ?>">
    <?php if ( $share['description'] ) : ?>
    <meta name="twitter:description" content="<?php echo esc_attr( $share['description'] ); ?>">
    <?php endif; ?>
    <?php if ( $share['image'] ) : ?>
    <meta name="twitter:image" content="<?php echo esc_url( $share['image'] ); ?>">
    <?php endif; ?>
    <?php
}
add_action( 'wp_head', 'three_to_five_social_meta_tags', 5 );
