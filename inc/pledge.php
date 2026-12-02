<?php
/**
 * Pledge to sign.
 *
 * Voters can't sign the petition online, so the site asks them to pledge to
 * sign instead. Each pledge is saved as a private "Pledge" post (see Pledges
 * in wp-admin, with a CSV export) and, when a Google Apps Script URL is set
 * under Pledges > Settings, copied to a Google Sheet.
 *
 * Two blocks put this on a page:
 * - "Pledge form" (threetofive/pledge-form)
 * - "Pledge counter" (threetofive/pledge-count), a live "N people have pledged" line
 *   with an optional progress bar.
 *
 * The same output is available as the [pledge_form] and [pledge_count]
 * shortcodes.
 *
 * @package 3to5
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'THREE_TO_FIVE_PLEDGE_TYPE', '3to5_pledge' );

/**
 * Fields stored with each pledge, in export order.
 *
 * @return array meta key => label.
 */
function three_to_five_pledge_fields() {
    return array(
        'first_name' => __( 'First name', '3to5' ),
        'last_name'  => __( 'Last name', '3to5' ),
        'email'      => __( 'Email', '3to5' ),
        'phone'      => __( 'Phone', '3to5' ),
        'address'    => __( 'Street address', '3to5' ),
        'town'       => __( 'City or town', '3to5' ),
        'updates'    => __( 'Email updates', '3to5' ),
        'volunteer'  => __( 'Wants to help collect', '3to5' ),
        'source'     => __( 'Page', '3to5' ),
    );
}

/**
 * Towns and communities offered as suggestions in the town field.
 *
 * @return array
 */
function three_to_five_pledge_towns() {
    return apply_filters( '3to5_pledge_towns', array(
        'Adna', 'Centralia', 'Chehalis', 'Cinebar', 'Curtis', 'Doty', 'Ethel',
        'Galvin', 'Glenoma', 'Mineral', 'Morton', 'Mossyrock', 'Napavine',
        'Onalaska', 'Packwood', 'Pe Ell', 'Randle', 'Salkum', 'Silver Creek',
        'Toledo', 'Vader', 'Winlock',
    ) );
}

/* --------------------------------------------------------------------------
   Storage
   -------------------------------------------------------------------------- */

/**
 * Register the private Pledge post type and the blocks.
 */
function three_to_five_pledge_init() {
    register_post_type( THREE_TO_FIVE_PLEDGE_TYPE, array(
        'labels'              => array(
            'name'               => __( 'Pledges', '3to5' ),
            'singular_name'      => __( 'Pledge', '3to5' ),
            'all_items'          => __( 'All Pledges', '3to5' ),
            'edit_item'          => __( 'Pledge', '3to5' ),
            'search_items'       => __( 'Search Pledges', '3to5' ),
            'not_found'          => __( 'No pledges yet.', '3to5' ),
            'not_found_in_trash' => __( 'No pledges in the trash.', '3to5' ),
        ),
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_rest'        => false,
        'menu_icon'           => 'dashicons-edit-page',
        'menu_position'       => 25,
        'supports'            => array( 'title' ),
        'capability_type'     => 'post',
        'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
        'map_meta_cap'        => true,
        'exclude_from_search' => true,
        'rewrite'             => false,
        'query_var'           => false,
    ) );

    wp_register_style( '3to5-pledge', THREE_TO_FIVE_URI . '/assets/css/pledge.css', array(), THREE_TO_FIVE_VERSION );
    wp_register_script( '3to5-pledge', THREE_TO_FIVE_URI . '/assets/js/pledge.js', array(), THREE_TO_FIVE_VERSION, true );
    wp_localize_script( '3to5-pledge', 'threeToFivePledge', array(
        'submitUrl' => esc_url_raw( rest_url( '3to5/v1/pledge' ) ),
        'countUrl'  => esc_url_raw( rest_url( '3to5/v1/pledge-count' ) ),
    ) );
    wp_register_script(
        '3to5-pledge-editor',
        THREE_TO_FIVE_URI . '/assets/js/pledge-editor.js',
        array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render', 'wp-i18n' ),
        THREE_TO_FIVE_VERSION,
        true
    );

    register_block_type( 'threetofive/pledge-form', array(
        'api_version'     => 3,
        'title'           => __( 'Pledge form', '3to5' ),
        'category'        => 'widgets',
        'editor_script'   => '3to5-pledge-editor',
        'style'           => '3to5-pledge',
        'view_script'     => '3to5-pledge',
        'attributes'      => array(
            'buttonText'     => array( 'type' => 'string', 'default' => __( 'I pledge to sign', '3to5' ) ),
            'successMessage' => array( 'type' => 'string', 'default' => __( 'Thank you! We will be in touch about where and when you can sign, or bring a petition sheet to you.', '3to5' ) ),
            'privacyNote'    => array( 'type' => 'string', 'default' => __( 'We only use this to help you sign the petition and, if you check the box, to send campaign updates. We never sell or share it.', '3to5' ) ),
        ),
        'supports'        => array( 'html' => false, 'align' => array( 'wide' ) ),
        'render_callback' => 'three_to_five_render_pledge_form',
    ) );

    register_block_type( 'threetofive/pledge-count', array(
        'api_version'     => 3,
        'title'           => __( 'Pledge counter', '3to5' ),
        'category'        => 'widgets',
        'editor_script'   => '3to5-pledge-editor',
        'style'           => '3to5-pledge',
        'view_script'     => '3to5-pledge',
        'attributes'      => array(
            'label'   => array( 'type' => 'string', 'default' => __( 'neighbors have pledged to sign', '3to5' ) ),
            'goal'    => array( 'type' => 'number', 'default' => 0 ),
            'minimum' => array( 'type' => 'number', 'default' => 25 ),
            'extra'   => array( 'type' => 'number', 'default' => 0 ),
        ),
        'supports'        => array( 'html' => false ),
        'render_callback' => 'three_to_five_render_pledge_count',
    ) );

    add_shortcode( 'pledge_form', 'three_to_five_pledge_form_shortcode' );
    add_shortcode( 'pledge_count', 'three_to_five_pledge_count_shortcode' );
}
add_action( 'init', 'three_to_five_pledge_init' );

/**
 * Number of pledges received (published pledge posts).
 *
 * @return int
 */
function three_to_five_pledge_total() {
    $counts = wp_count_posts( THREE_TO_FIVE_PLEDGE_TYPE );
    return isset( $counts->publish ) ? (int) $counts->publish : 0;
}

/**
 * Find an existing pledge with the same email or phone.
 *
 * @param string $email Email.
 * @param string $phone Digits-only phone.
 * @return int Post ID or 0.
 */
function three_to_five_pledge_find( $email, $phone ) {
    $or = array( 'relation' => 'OR' );
    if ( $email ) {
        $or[] = array( 'key' => '_pledge_email', 'value' => $email );
    }
    if ( $phone ) {
        $or[] = array( 'key' => '_pledge_phone_digits', 'value' => $phone );
    }
    if ( count( $or ) < 2 ) {
        return 0;
    }
    $found = get_posts( array(
        'post_type'      => THREE_TO_FIVE_PLEDGE_TYPE,
        'post_status'    => 'any',
        'posts_per_page' => 1,
        'fields'         => 'ids',
        'meta_query'     => $or, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
    ) );
    return $found ? (int) $found[0] : 0;
}

/* --------------------------------------------------------------------------
   Submission
   -------------------------------------------------------------------------- */

/**
 * Validate and save one submission.
 *
 * @param array $raw Unslashed request fields.
 * @return true|WP_Error
 */
function three_to_five_pledge_submit( $raw ) {
    $get = function ( $key, $max = 200 ) use ( $raw ) {
        $value = isset( $raw[ $key ] ) && is_scalar( $raw[ $key ] ) ? sanitize_text_field( (string) $raw[ $key ] ) : '';
        return mb_substr( $value, 0, $max );
    };

    // Spam traps: a hidden field people leave empty, and a minimum time on the page.
    if ( '' !== $get( 'website' ) ) {
        return true; // Pretend it worked.
    }
    $started = (int) $get( 'ts' );
    if ( $started && time() - $started < 3 ) {
        return true;
    }

    // Rate limit per visitor.
    $ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
    $key = '3to5_pledge_rl_' . md5( $ip . wp_salt( 'nonce' ) );
    $hits = (int) get_transient( $key );
    if ( $hits >= 10 ) {
        return new WP_Error( 'rate_limited', __( 'Too many pledges from this connection. Please try again later.', '3to5' ) );
    }

    $data = array(
        'first_name' => $get( 'first_name', 80 ),
        'last_name'  => $get( 'last_name', 80 ),
        'email'      => sanitize_email( $get( 'email', 200 ) ),
        'phone'      => $get( 'phone', 40 ),
        'address'    => $get( 'address', 200 ),
        'town'       => $get( 'town', 80 ),
        'updates'    => $get( 'updates' ) ? 'yes' : 'no',
        'volunteer'  => $get( 'volunteer' ) ? 'yes' : 'no',
        'source'     => esc_url_raw( $get( 'source', 300 ) ),
    );
    $phone_digits = preg_replace( '/\D+/', '', $data['phone'] );

    if ( '' === $data['first_name'] || '' === $data['last_name'] ) {
        return new WP_Error( 'name', __( 'Please enter your first and last name.', '3to5' ) );
    }
    if ( '' !== $get( 'email' ) && ! is_email( $data['email'] ) ) {
        return new WP_Error( 'email', __( 'That email address doesn’t look right.', '3to5' ) );
    }
    if ( '' !== $data['phone'] && strlen( $phone_digits ) < 10 ) {
        return new WP_Error( 'phone', __( 'Please enter a phone number with area code.', '3to5' ) );
    }
    if ( ! $data['email'] && ! $phone_digits ) {
        return new WP_Error( 'contact', __( 'Please give us an email or a phone number so we can reach you.', '3to5' ) );
    }
    if ( '' === $data['town'] ) {
        return new WP_Error( 'town', __( 'Please tell us your city or town.', '3to5' ) );
    }
    if ( ! $get( 'voter' ) ) {
        return new WP_Error( 'voter', __( 'Please confirm you are, or will be, registered to vote in Lewis County.', '3to5' ) );
    }

    $existing = three_to_five_pledge_find( strtolower( $data['email'] ), $phone_digits );
    if ( $existing ) {
        // Same person again: refresh their details, don't count them twice.
        $post_id = $existing;
    } else {
        $post_id = wp_insert_post( array(
            'post_type'   => THREE_TO_FIVE_PLEDGE_TYPE,
            'post_status' => 'publish',
            'post_title'  => $data['first_name'] . ' ' . $data['last_name'],
        ), true );
        if ( is_wp_error( $post_id ) ) {
            return new WP_Error( 'save', __( 'Sorry, something went wrong. Please try again.', '3to5' ) );
        }
    }

    foreach ( $data as $field => $value ) {
        if ( '' === $value && $existing ) {
            continue;
        }
        update_post_meta( $post_id, '_pledge_' . $field, 'email' === $field ? strtolower( $value ) : $value );
    }
    if ( $phone_digits ) {
        update_post_meta( $post_id, '_pledge_phone_digits', $phone_digits );
    }

    set_transient( $key, $hits + 1, HOUR_IN_SECONDS );

    $data['date']   = current_time( 'mysql' );
    $data['repeat'] = $existing ? 'yes' : 'no';
    three_to_five_pledge_send_to_sheet( $data );

    do_action( '3to5_pledge_saved', $post_id, $data );
    return true;
}

/**
 * Copy a pledge to the Google Sheet, if a script URL is set.
 *
 * @param array $data Pledge fields.
 */
function three_to_five_pledge_send_to_sheet( $data ) {
    $url = get_option( '3to5_pledge_sheet_url', '' );
    if ( ! $url ) {
        return;
    }
    wp_remote_post( $url, array(
        'timeout'     => 8,
        'redirection' => 0,
        'headers'     => array( 'Content-Type' => 'application/json' ),
        'body'        => wp_json_encode( array_merge( $data, array( 'secret' => get_option( '3to5_pledge_sheet_secret', '' ) ) ) ),
    ) );
}

/**
 * REST routes: submit a pledge, read the count.
 */
function three_to_five_pledge_routes() {
    register_rest_route( '3to5/v1', '/pledge', array(
        'methods'             => 'POST',
        'permission_callback' => '__return_true',
        'callback'            => function ( WP_REST_Request $request ) {
            $result = three_to_five_pledge_submit( $request->get_params() );
            if ( is_wp_error( $result ) ) {
                return new WP_REST_Response( array( 'ok' => false, 'message' => $result->get_error_message() ), 400 );
            }
            return array( 'ok' => true, 'count' => three_to_five_pledge_total() );
        },
    ) );

    register_rest_route( '3to5/v1', '/pledge-count', array(
        'methods'             => 'GET',
        'permission_callback' => '__return_true',
        'callback'            => function () {
            $response = new WP_REST_Response( array( 'count' => three_to_five_pledge_total() ) );
            $response->header( 'Cache-Control', 'no-store' );
            return $response;
        },
    ) );
}
add_action( 'rest_api_init', 'three_to_five_pledge_routes' );

/**
 * Form fallback for visitors without JavaScript: post to admin-post.php and
 * come back to the page with a status in the URL.
 */
function three_to_five_pledge_post_fallback() {
    $result = three_to_five_pledge_submit( wp_unslash( $_POST ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- public form; pages are cached, so no nonce.
    $back   = wp_get_referer() ? wp_get_referer() : home_url( '/' );
    $back   = remove_query_arg( array( 'pledge', 'pledge_error' ), $back );
    if ( is_wp_error( $result ) ) {
        $back = add_query_arg( array( 'pledge' => 'error', 'pledge_error' => rawurlencode( $result->get_error_message() ) ), $back );
    } else {
        $back = add_query_arg( 'pledge', 'thanks', $back );
    }
    wp_safe_redirect( $back . '#pledge' );
    exit;
}
add_action( 'admin_post_nopriv_3to5_pledge', 'three_to_five_pledge_post_fallback' );
add_action( 'admin_post_3to5_pledge', 'three_to_five_pledge_post_fallback' );

/* --------------------------------------------------------------------------
   Front end
   -------------------------------------------------------------------------- */

/**
 * Render the pledge form.
 *
 * @param array $attrs Block attributes.
 * @return string
 */
function three_to_five_render_pledge_form( $attrs ) {
    $attrs = wp_parse_args( $attrs, array(
        'buttonText'     => __( 'I pledge to sign', '3to5' ),
        'successMessage' => __( 'Thank you! We will be in touch about where and when you can sign, or bring a petition sheet to you.', '3to5' ),
        'privacyNote'    => __( 'We only use this to help you sign the petition and, if you check the box, to send campaign updates. We never sell or share it.', '3to5' ),
    ) );

    wp_enqueue_style( '3to5-pledge' );
    wp_enqueue_script( '3to5-pledge' );

    // phpcs:disable WordPress.Security.NonceVerification.Recommended
    $status = isset( $_GET['pledge'] ) ? sanitize_key( $_GET['pledge'] ) : '';
    $error  = isset( $_GET['pledge_error'] ) ? sanitize_text_field( wp_unslash( $_GET['pledge_error'] ) ) : '';
    // phpcs:enable

    static $n = 0;
    $n++;
    $id = 'pledge-form-' . $n;

    $wrapper = function_exists( 'get_block_wrapper_attributes' ) && WP_Block_Supports::$block_to_render
        ? get_block_wrapper_attributes( array( 'class' => 'pledge' ) )
        : 'class="pledge"';

    $towns = '';
    foreach ( three_to_five_pledge_towns() as $town ) {
        $towns .= '<option value="' . esc_attr( $town ) . '"></option>';
    }

    ob_start();
    ?>
    <div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
        <div class="pledge__success" role="status" tabindex="-1" <?php echo 'thanks' === $status ? '' : 'hidden'; ?>>
            <p class="pledge__success-title"><?php esc_html_e( 'You’re on the list!', '3to5' ); ?></p>
            <p><?php echo esc_html( $attrs['successMessage'] ); ?></p>
        </div>
        <form class="pledge__form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate <?php echo 'thanks' === $status ? 'hidden' : ''; ?>>
            <input type="hidden" name="action" value="3to5_pledge">
            <input type="hidden" name="ts" value="<?php echo esc_attr( time() ); ?>">
            <input type="hidden" name="source" value="<?php echo esc_url( get_permalink() ? get_permalink() : home_url( '/' ) ); ?>">
            <div class="pledge__trap" aria-hidden="true">
                <label for="<?php echo esc_attr( $id ); ?>-website"><?php esc_html_e( 'Leave this empty', '3to5' ); ?></label>
                <input type="text" id="<?php echo esc_attr( $id ); ?>-website" name="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="pledge__error" role="alert" <?php echo $error ? '' : 'hidden'; ?>><?php echo esc_html( $error ); ?></div>

            <div class="pledge__row">
                <p class="pledge__field">
                    <label for="<?php echo esc_attr( $id ); ?>-first"><?php esc_html_e( 'First name', '3to5' ); ?></label>
                    <input type="text" id="<?php echo esc_attr( $id ); ?>-first" name="first_name" autocomplete="given-name" required maxlength="80">
                </p>
                <p class="pledge__field">
                    <label for="<?php echo esc_attr( $id ); ?>-last"><?php esc_html_e( 'Last name', '3to5' ); ?></label>
                    <input type="text" id="<?php echo esc_attr( $id ); ?>-last" name="last_name" autocomplete="family-name" required maxlength="80">
                </p>
            </div>
            <div class="pledge__row">
                <p class="pledge__field">
                    <label for="<?php echo esc_attr( $id ); ?>-email"><?php esc_html_e( 'Email', '3to5' ); ?></label>
                    <input type="email" id="<?php echo esc_attr( $id ); ?>-email" name="email" autocomplete="email" maxlength="200">
                </p>
                <p class="pledge__field">
                    <label for="<?php echo esc_attr( $id ); ?>-phone"><?php esc_html_e( 'Phone', '3to5' ); ?></label>
                    <input type="tel" id="<?php echo esc_attr( $id ); ?>-phone" name="phone" autocomplete="tel" maxlength="40">
                </p>
            </div>
            <p class="pledge__hint"><?php esc_html_e( 'Email or phone, whichever you prefer.', '3to5' ); ?></p>
            <div class="pledge__row pledge__row--address">
                <p class="pledge__field">
                    <label for="<?php echo esc_attr( $id ); ?>-address"><?php esc_html_e( 'Street address', '3to5' ); ?> <span class="pledge__optional"><?php esc_html_e( '(optional)', '3to5' ); ?></span></label>
                    <input type="text" id="<?php echo esc_attr( $id ); ?>-address" name="address" autocomplete="street-address" maxlength="200">
                </p>
                <p class="pledge__field">
                    <label for="<?php echo esc_attr( $id ); ?>-town"><?php esc_html_e( 'City or town', '3to5' ); ?></label>
                    <input type="text" id="<?php echo esc_attr( $id ); ?>-town" name="town" autocomplete="address-level2" list="<?php echo esc_attr( $id ); ?>-towns" required maxlength="80">
                    <datalist id="<?php echo esc_attr( $id ); ?>-towns"><?php echo $towns; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></datalist>
                </p>
            </div>
            <p class="pledge__hint"><?php esc_html_e( 'Your address tells us which commissioner district you’re in, so we can bring a petition to the right place.', '3to5' ); ?></p>

            <div class="pledge__checks">
                <label class="pledge__check">
                    <input type="checkbox" name="voter" value="1" required>
                    <span><?php esc_html_e( 'I am registered to vote in Lewis County, or will be before I sign.', '3to5' ); ?></span>
                </label>
                <label class="pledge__check">
                    <input type="checkbox" name="volunteer" value="1">
                    <span><?php esc_html_e( 'I can help collect signatures from friends and neighbors.', '3to5' ); ?></span>
                </label>
                <label class="pledge__check">
                    <input type="checkbox" name="updates" value="1" checked>
                    <span><?php esc_html_e( 'Send me occasional campaign updates by email.', '3to5' ); ?></span>
                </label>
            </div>

            <button type="submit" class="btn btn--primary btn--large pledge__submit"><?php echo esc_html( $attrs['buttonText'] ); ?></button>
            <p class="pledge__privacy"><?php echo esc_html( $attrs['privacyNote'] ); ?></p>
        </form>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * Render the pledge counter. The number is filled in again by JavaScript so
 * it stays current on cached pages.
 *
 * @param array $attrs Block attributes.
 * @return string
 */
function three_to_five_render_pledge_count( $attrs ) {
    $attrs = wp_parse_args( $attrs, array(
        'label'   => __( 'neighbors have pledged to sign', '3to5' ),
        'goal'    => 0,
        'minimum' => 25,
        'extra'   => 0,
    ) );

    wp_enqueue_style( '3to5-pledge' );
    wp_enqueue_script( '3to5-pledge' );

    $extra   = max( 0, (int) $attrs['extra'] );
    $goal    = max( 0, (int) $attrs['goal'] );
    $minimum = max( 0, (int) $attrs['minimum'] );
    $count   = three_to_five_pledge_total() + $extra;
    $hidden  = $count < $minimum && ! is_admin() && ! ( defined( 'REST_REQUEST' ) && REST_REQUEST );
    $percent = $goal ? min( 100, round( $count / $goal * 100 ) ) : 0;

    $wrapper = function_exists( 'get_block_wrapper_attributes' ) && WP_Block_Supports::$block_to_render
        ? get_block_wrapper_attributes( array( 'class' => 'pledge-count' ) )
        : 'class="pledge-count"';

    ob_start();
    ?>
    <div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-extra="<?php echo esc_attr( $extra ); ?>" data-goal="<?php echo esc_attr( $goal ); ?>" data-minimum="<?php echo esc_attr( $minimum ); ?>" <?php echo $hidden ? 'hidden' : ''; ?>>
        <p class="pledge-count__line">
            <strong class="pledge-count__number"><?php echo esc_html( number_format_i18n( $count ) ); ?></strong>
            <span class="pledge-count__label"><?php echo esc_html( $attrs['label'] ); ?></span>
        </p>
        <?php if ( $goal ) : ?>
            <div class="pledge-count__bar" role="progressbar" aria-valuemin="0" aria-valuemax="<?php echo esc_attr( $goal ); ?>" aria-valuenow="<?php echo esc_attr( min( $count, $goal ) ); ?>">
                <span class="pledge-count__fill" style="width:<?php echo esc_attr( $percent ); ?>%"></span>
            </div>
            <p class="pledge-count__goal">
                <?php
                /* translators: %s: pledge goal */
                echo esc_html( sprintf( __( 'Goal: %s', '3to5' ), number_format_i18n( $goal ) ) );
                ?>
            </p>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * Shortcode: [pledge_form button="…"].
 *
 * @param array $atts Attributes.
 * @return string
 */
function three_to_five_pledge_form_shortcode( $atts ) {
    $atts  = shortcode_atts( array( 'button' => '', 'success' => '', 'privacy' => '' ), $atts, 'pledge_form' );
    $attrs = array_filter( array(
        'buttonText'     => $atts['button'],
        'successMessage' => $atts['success'],
        'privacyNote'    => $atts['privacy'],
    ) );
    return three_to_five_render_pledge_form( $attrs );
}

/**
 * Shortcode: [pledge_count goal="1000" minimum="25" extra="0" label="…"].
 *
 * @param array $atts Attributes.
 * @return string
 */
function three_to_five_pledge_count_shortcode( $atts ) {
    $atts = shortcode_atts( array( 'label' => '', 'goal' => 0, 'minimum' => 25, 'extra' => 0 ), $atts, 'pledge_count' );
    if ( '' === $atts['label'] ) {
        unset( $atts['label'] );
    }
    return three_to_five_render_pledge_count( $atts );
}

/* --------------------------------------------------------------------------
   Admin
   -------------------------------------------------------------------------- */

/**
 * Columns on the Pledges list.
 *
 * @param array $columns Columns.
 * @return array
 */
function three_to_five_pledge_columns( $columns ) {
    return array(
        'cb'        => $columns['cb'],
        'title'     => __( 'Name', '3to5' ),
        'email'     => __( 'Email', '3to5' ),
        'phone'     => __( 'Phone', '3to5' ),
        'address'   => __( 'Address', '3to5' ),
        'town'      => __( 'Town', '3to5' ),
        'updates'   => __( 'Updates', '3to5' ),
        'volunteer' => __( 'Will collect', '3to5' ),
        'date'      => __( 'Pledged', '3to5' ),
    );
}
add_filter( 'manage_' . THREE_TO_FIVE_PLEDGE_TYPE . '_posts_columns', 'three_to_five_pledge_columns' );

/**
 * Column values.
 *
 * @param string $column  Column.
 * @param int    $post_id Post ID.
 */
function three_to_five_pledge_column( $column, $post_id ) {
    $value = get_post_meta( $post_id, '_pledge_' . $column, true );
    if ( 'email' === $column && $value ) {
        echo '<a href="' . esc_url( 'mailto:' . $value ) . '">' . esc_html( $value ) . '</a>';
        return;
    }
    if ( in_array( $column, array( 'updates', 'volunteer' ), true ) ) {
        echo 'yes' === $value ? '&#10003;' : '';
        return;
    }
    echo esc_html( $value );
}
add_action( 'manage_' . THREE_TO_FIVE_PLEDGE_TYPE . '_posts_custom_column', 'three_to_five_pledge_column', 10, 2 );

/**
 * Search pledges by email, phone and town as well as name.
 *
 * @param WP_Query $query Query.
 */
function three_to_five_pledge_admin_search( $query ) {
    if ( ! is_admin() || ! $query->is_main_query() || THREE_TO_FIVE_PLEDGE_TYPE !== $query->get( 'post_type' ) || ! $query->get( 's' ) ) {
        return;
    }
    $term = $query->get( 's' );
    $ids  = get_posts( array(
        'post_type'      => THREE_TO_FIVE_PLEDGE_TYPE,
        'post_status'    => 'any',
        'posts_per_page' => -1,
        'fields'         => 'ids',
        'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
            'relation' => 'OR',
            array( 'key' => '_pledge_email', 'value' => $term, 'compare' => 'LIKE' ),
            array( 'key' => '_pledge_phone', 'value' => $term, 'compare' => 'LIKE' ),
            array( 'key' => '_pledge_town', 'value' => $term, 'compare' => 'LIKE' ),
            array( 'key' => '_pledge_address', 'value' => $term, 'compare' => 'LIKE' ),
            array( 'key' => '_pledge_last_name', 'value' => $term, 'compare' => 'LIKE' ),
        ),
    ) );
    if ( $ids ) {
        $query->set( 's', '' );
        $query->set( 'post__in', $ids );
    }
}
add_action( 'pre_get_posts', 'three_to_five_pledge_admin_search' );

/**
 * Details box on a single pledge.
 */
function three_to_five_pledge_meta_box() {
    add_meta_box( '3to5-pledge-details', __( 'Pledge details', '3to5' ), function ( $post ) {
        echo '<table class="form-table"><tbody>';
        foreach ( three_to_five_pledge_fields() as $field => $label ) {
            echo '<tr><th>' . esc_html( $label ) . '</th><td>' . esc_html( get_post_meta( $post->ID, '_pledge_' . $field, true ) ) . '</td></tr>';
        }
        echo '</tbody></table>';
    }, THREE_TO_FIVE_PLEDGE_TYPE, 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'three_to_five_pledge_meta_box' );

/**
 * Export button above the list.
 *
 * @param string $which top or bottom.
 */
function three_to_five_pledge_export_button( $which ) {
    $screen = get_current_screen();
    if ( 'top' !== $which || ! $screen || 'edit-' . THREE_TO_FIVE_PLEDGE_TYPE !== $screen->id ) {
        return;
    }
    $url = wp_nonce_url( admin_url( 'admin-post.php?action=3to5_pledge_export' ), '3to5_pledge_export' );
    echo '<div class="alignleft actions"><a class="button" href="' . esc_url( $url ) . '">' . esc_html__( 'Export CSV', '3to5' ) . '</a></div>';
}
add_action( 'manage_posts_extra_tablenav', 'three_to_five_pledge_export_button' );

/**
 * Download every pledge as CSV.
 */
function three_to_five_pledge_export() {
    if ( ! current_user_can( 'edit_posts' ) ) {
        wp_die( esc_html__( 'Sorry, you are not allowed to export pledges.', '3to5' ) );
    }
    check_admin_referer( '3to5_pledge_export' );

    $fields = three_to_five_pledge_fields();
    $ids    = get_posts( array(
        'post_type'      => THREE_TO_FIVE_PLEDGE_TYPE,
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => 'date',
        'order'          => 'ASC',
        'fields'         => 'ids',
    ) );

    nocache_headers();
    header( 'Content-Type: text/csv; charset=utf-8' );
    header( 'Content-Disposition: attachment; filename="pledges-' . gmdate( 'Y-m-d' ) . '.csv"' );

    $out = fopen( 'php://output', 'w' );
    fwrite( $out, "\xEF\xBB\xBF" ); // Excel UTF-8 marker.
    fputcsv( $out, array_merge( array( __( 'Date', '3to5' ) ), array_values( $fields ) ) );
    foreach ( $ids as $id ) {
        $row = array( get_the_date( 'Y-m-d H:i', $id ) );
        foreach ( array_keys( $fields ) as $field ) {
            $value = (string) get_post_meta( $id, '_pledge_' . $field, true );
            // Keep spreadsheet apps from treating text as a formula.
            if ( '' !== $value && in_array( $value[0], array( '=', '+', '-', '@' ), true ) ) {
                $value = "'" . $value;
            }
            $row[] = $value;
        }
        fputcsv( $out, $row );
    }
    fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
    exit;
}
add_action( 'admin_post_3to5_pledge_export', 'three_to_five_pledge_export' );

/**
 * Pledges > Settings: Google Sheet link.
 */
function three_to_five_pledge_settings_page() {
    add_submenu_page(
        'edit.php?post_type=' . THREE_TO_FIVE_PLEDGE_TYPE,
        __( 'Pledge Settings', '3to5' ),
        __( 'Settings', '3to5' ),
        'manage_options',
        '3to5-pledge-settings',
        'three_to_five_pledge_settings_render'
    );
}
add_action( 'admin_menu', 'three_to_five_pledge_settings_page' );

/**
 * Register the settings.
 */
function three_to_five_pledge_register_settings() {
    register_setting( '3to5_pledge', '3to5_pledge_sheet_url', array(
        'type'              => 'string',
        'sanitize_callback' => function ( $value ) {
            $value = esc_url_raw( trim( (string) $value ), array( 'https' ) );
            return 0 === strpos( $value, 'https://script.google.com/' ) ? $value : '';
        },
        'default'           => '',
    ) );
    register_setting( '3to5_pledge', '3to5_pledge_sheet_secret', array(
        'type'              => 'string',
        'sanitize_callback' => 'sanitize_text_field',
        'default'           => '',
    ) );
}
add_action( 'admin_init', 'three_to_five_pledge_register_settings' );

/**
 * Settings page.
 */
function three_to_five_pledge_settings_render() {
    if ( ! get_option( '3to5_pledge_sheet_secret' ) ) {
        update_option( '3to5_pledge_sheet_secret', wp_generate_password( 24, false ) );
    }
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Pledge Settings', '3to5' ); ?></h1>
        <p><?php esc_html_e( 'Every pledge is saved here in WordPress. To also copy each new pledge to a Google Sheet, follow the steps in the theme README ("Pledge form") and paste the web app URL below.', '3to5' ); ?></p>
        <form method="post" action="options.php">
            <?php settings_fields( '3to5_pledge' ); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="3to5_pledge_sheet_url"><?php esc_html_e( 'Google Apps Script web app URL', '3to5' ); ?></label></th>
                    <td>
                        <input type="url" class="large-text" id="3to5_pledge_sheet_url" name="3to5_pledge_sheet_url" value="<?php echo esc_attr( get_option( '3to5_pledge_sheet_url', '' ) ); ?>" placeholder="https://script.google.com/macros/s/…/exec">
                        <p class="description"><?php esc_html_e( 'Leave empty to keep pledges in WordPress only.', '3to5' ); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="3to5_pledge_sheet_secret"><?php esc_html_e( 'Shared secret', '3to5' ); ?></label></th>
                    <td>
                        <input type="text" class="regular-text code" id="3to5_pledge_sheet_secret" name="3to5_pledge_sheet_secret" value="<?php echo esc_attr( get_option( '3to5_pledge_sheet_secret', '' ) ); ?>">
                        <p class="description"><?php esc_html_e( 'Paste this into the Apps Script as SECRET so only this site can add rows.', '3to5' ); ?></p>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
        <p>
            <?php
            /* translators: %s: number of pledges */
            echo esc_html( sprintf( __( 'Pledges so far: %s', '3to5' ), number_format_i18n( three_to_five_pledge_total() ) ) );
            ?>
        </p>
    </div>
    <?php
}

/**
 * "Pledges" count on the dashboard's At a Glance box.
 *
 * @param array $items Items.
 * @return array
 */
function three_to_five_pledge_glance( $items ) {
    $total   = three_to_five_pledge_total();
    /* translators: %s: number of pledges */
    $text    = sprintf( _n( '%s Pledge', '%s Pledges', $total, '3to5' ), number_format_i18n( $total ) );
    $items[] = '<a class="pledge-count-glance" href="' . esc_url( admin_url( 'edit.php?post_type=' . THREE_TO_FIVE_PLEDGE_TYPE ) ) . '">' . esc_html( $text ) . '</a>';
    return $items;
}
add_filter( 'dashboard_glance_items', 'three_to_five_pledge_glance' );
