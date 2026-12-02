<?php
/**
 * Small helpers that write serialized core block markup.
 *
 * The migration (inc/migrate.php) and the block patterns (patterns/*.php)
 * build their content with these, so that every section they produce is
 * plain core blocks that the block editor can open without "invalid block"
 * warnings. Each helper returns the same HTML the block's save() function
 * produces.
 *
 * @package 3to5
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Wrap inner HTML in a block comment.
 *
 * @param string $name  Block name without the core/ prefix.
 * @param array  $attrs Comment attributes.
 * @param string $html  Saved HTML (null for a self-closing block).
 * @return string
 */
function three_to_five_block( $name, $attrs = array(), $html = null ) {
    $json = $attrs ? ' ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) : '';
    $json = str_replace( array( '--', '<', '>' ), array( '\\u002d\\u002d', '\\u003c', '\\u003e' ), $json );

    if ( null === $html ) {
        return "<!-- wp:{$name}{$json} /-->";
    }

    return "<!-- wp:{$name}{$json} -->\n{$html}\n<!-- /wp:{$name} -->";
}

/**
 * Build a class attribute value from parts, skipping empty ones.
 *
 * @param array $parts Class names.
 * @return string
 */
function three_to_five_classes( $parts ) {
    return trim( implode( ' ', array_filter( array_map( 'trim', $parts ) ) ) );
}

/**
 * core/group.
 *
 * @param string $inner Inner block markup.
 * @param array  $args  className, anchor, tagName.
 * @return string
 */
function three_to_five_group( $inner, $args = array() ) {
    $tag   = isset( $args['tagName'] ) ? $args['tagName'] : 'div';
    $class = isset( $args['className'] ) ? $args['className'] : '';

    $attrs = array();
    if ( 'div' !== $tag ) {
        $attrs['tagName'] = $tag;
    }
    if ( $class ) {
        $attrs['className'] = $class;
    }
    $attrs['layout'] = array( 'type' => 'default' );

    $id   = ! empty( $args['anchor'] ) ? ' id="' . esc_attr( $args['anchor'] ) . '"' : '';
    $html = '<' . $tag . $id . ' class="' . esc_attr( three_to_five_classes( array( 'wp-block-group', $class ) ) ) . '">' . $inner . '</' . $tag . '>';

    return three_to_five_block( 'group', $attrs, $html );
}

/**
 * core/paragraph.
 *
 * @param string $html      Inline HTML (already safe).
 * @param string $className Optional class.
 * @param string $align     Optional text alignment.
 * @return string
 */
function three_to_five_paragraph( $html, $className = '', $align = '' ) {
    $attrs = array();
    if ( $align ) {
        $attrs['align'] = $align;
    }
    if ( $className ) {
        $attrs['className'] = $className;
    }
    $class = three_to_five_classes( array( $align ? 'has-text-align-' . $align : '', $className ) );
    $open  = $class ? '<p class="' . esc_attr( $class ) . '">' : '<p>';

    return three_to_five_block( 'paragraph', $attrs, $open . $html . '</p>' );
}

/**
 * core/heading.
 *
 * @param string $html      Inline HTML (already safe).
 * @param int    $level     Heading level.
 * @param string $className Optional class.
 * @param string $align     Optional text alignment.
 * @return string
 */
function three_to_five_heading( $html, $level = 2, $className = '', $align = '' ) {
    $attrs = array();
    if ( $align ) {
        $attrs['textAlign'] = $align;
    }
    if ( 2 !== $level ) {
        $attrs['level'] = $level;
    }
    if ( $className ) {
        $attrs['className'] = $className;
    }
    $class = three_to_five_classes( array( 'wp-block-heading', $align ? 'has-text-align-' . $align : '', $className ) );

    return three_to_five_block( 'heading', $attrs, "<h{$level} class=\"" . esc_attr( $class ) . "\">{$html}</h{$level}>" );
}

/**
 * core/buttons containing core/button blocks.
 *
 * @param array  $buttons   Each: text, url, style (block style slug), newtab.
 * @param string $className Optional class on the buttons wrapper.
 * @return string
 */
function three_to_five_buttons( $buttons, $className = '' ) {
    $inner = '';
    foreach ( $buttons as $button ) {
        if ( empty( $button['text'] ) || empty( $button['url'] ) ) {
            continue;
        }
        $attrs = array();
        $class = '';
        if ( ! empty( $button['style'] ) ) {
            $class              = 'is-style-' . $button['style'];
            $attrs['className'] = $class;
        }
        $target = '';
        if ( ! empty( $button['newtab'] ) ) {
            $attrs['linkTarget'] = '_blank';
            $target              = ' target="_blank" rel="noreferrer noopener"';
        }
        $html   = '<div class="' . esc_attr( three_to_five_classes( array( 'wp-block-button', $class ) ) ) . '">'
            . '<a class="wp-block-button__link wp-element-button" href="' . esc_url( $button['url'] ) . '"' . $target . '>'
            . esc_html( $button['text'] ) . '</a></div>';
        $inner .= three_to_five_block( 'button', $attrs, $html );
    }

    if ( '' === $inner ) {
        return '';
    }

    $attrs = $className ? array( 'className' => $className ) : array();
    return three_to_five_block( 'buttons', $attrs, '<div class="' . esc_attr( three_to_five_classes( array( 'wp-block-buttons', $className ) ) ) . '">' . $inner . '</div>' );
}

/**
 * core/image.
 *
 * @param string $url       Image URL.
 * @param string $alt       Alt text.
 * @param string $className Optional class.
 * @return string
 */
function three_to_five_image( $url, $alt = '', $className = '' ) {
    $id    = attachment_url_to_postid( $url );
    if ( '' === $alt && $id ) {
        $alt = (string) get_post_meta( $id, '_wp_attachment_image_alt', true );
    }
    $attrs = array();
    if ( $id ) {
        $attrs['id'] = $id;
    }
    $attrs['sizeSlug']        = 'full';
    $attrs['linkDestination'] = 'none';
    if ( $className ) {
        $attrs['className'] = $className;
    }

    $img_class = $id ? ' class="wp-image-' . $id . '"' : '';
    $html      = '<figure class="' . esc_attr( three_to_five_classes( array( 'wp-block-image', 'size-full', $className ) ) ) . '">'
        . '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '"' . $img_class . '/></figure>';

    return three_to_five_block( 'image', $attrs, $html );
}

/**
 * core/quote with one paragraph and an optional citation.
 *
 * @param string $text Quote text (plain).
 * @param string $cite Citation HTML (already safe).
 * @return string
 */
function three_to_five_quote( $text, $cite = '' ) {
    $inner = three_to_five_paragraph( esc_html( $text ) );
    $cite  = $cite ? '<cite>' . $cite . '</cite>' : '';

    return three_to_five_block( 'quote', array( 'className' => 'quote-card' ), '<blockquote class="wp-block-quote quote-card">' . $inner . $cite . '</blockquote>' );
}

/**
 * core/details (used for FAQ items).
 *
 * @param string $summary Question (plain).
 * @param string $inner   Inner block markup.
 * @return string
 */
function three_to_five_details( $summary, $inner ) {
    return three_to_five_block(
        'details',
        array( 'className' => 'faq-item' ),
        '<details class="wp-block-details faq-item"><summary>' . esc_html( $summary ) . '</summary>' . $inner . '</details>'
    );
}

/**
 * core/social-links.
 *
 * @param array $links service => url.
 * @return string
 */
function three_to_five_social_links( $links ) {
    $inner = '';
    foreach ( $links as $service => $url ) {
        if ( $url ) {
            $inner .= three_to_five_block( 'social-link', array( 'url' => $url, 'service' => $service ) );
        }
    }
    if ( '' === $inner ) {
        return '';
    }

    return three_to_five_block(
        'social-links',
        array( 'openInNewTab' => true, 'className' => 'is-style-logos-only social-links' ),
        '<ul class="wp-block-social-links is-style-logos-only social-links">' . $inner . '</ul>'
    );
}

/**
 * core/embed for a YouTube or Vimeo URL.
 *
 * @param string $url Video URL.
 * @return string
 */
function three_to_five_video_embed( $url ) {
    $provider = false !== stripos( $url, 'vimeo.com' ) ? 'vimeo' : 'youtube';
    $class    = 'wp-embed-aspect-16-9 wp-has-aspect-ratio';
    $attrs    = array(
        'url'              => $url,
        'type'             => 'video',
        'providerNameSlug' => $provider,
        'responsive'       => true,
        'className'        => $class,
    );
    $html     = '<figure class="' . esc_attr( "wp-block-embed is-type-video is-provider-{$provider} wp-block-embed-{$provider} {$class}" ) . '"><div class="wp-block-embed__wrapper">' . "\n" . esc_url( $url ) . "\n" . '</div></figure>';

    return three_to_five_block( 'embed', $attrs, $html );
}

/**
 * core/cover with an image background and a solid overlay (the hero).
 *
 * @param string $inner     Inner block markup.
 * @param string $image_url Background image URL (may be empty).
 * @param string $overlay   Overlay color hex.
 * @param array  $args      className, anchor, dimRatio.
 * @return string
 */
function three_to_five_cover( $inner, $image_url, $overlay, $args = array() ) {
    $dim   = isset( $args['dimRatio'] ) ? (int) $args['dimRatio'] : 80;
    $class = isset( $args['className'] ) ? $args['className'] : '';
    $id    = $image_url ? attachment_url_to_postid( $image_url ) : 0;

    $attrs = array();
    if ( $image_url ) {
        $attrs['url'] = $image_url;
    }
    if ( $id ) {
        $attrs['id'] = $id;
    }
    $attrs['dimRatio']           = $dim;
    $attrs['customOverlayColor'] = $overlay;
    $attrs['isUserOverlayColor'] = true;
    if ( $image_url ) {
        $attrs['isDark'] = true;
    }
    if ( $class ) {
        $attrs['className'] = $class;
    }
    $attrs['layout'] = array( 'type' => 'default' );

    $anchor    = ! empty( $args['anchor'] ) ? ' id="' . esc_attr( $args['anchor'] ) . '"' : '';
    $dim_class = 0 === $dim ? '' : 'has-background-dim-' . ( 10 * round( $dim / 10 ) ) . ' has-background-dim';
    $span      = '<span aria-hidden="true" class="' . esc_attr( three_to_five_classes( array( 'wp-block-cover__background', $dim_class ) ) ) . '" style="background-color:' . esc_attr( $overlay ) . '"></span>';
    $img       = '';
    if ( $image_url ) {
        $img = '<img class="' . esc_attr( three_to_five_classes( array( 'wp-block-cover__image-background', $id ? 'wp-image-' . $id : '' ) ) ) . '" alt="" src="' . esc_url( $image_url ) . '" data-object-fit="cover"/>';
    }

    $html = '<div' . $anchor . ' class="' . esc_attr( three_to_five_classes( array( 'wp-block-cover', $class ) ) ) . '">'
        . $span . $img
        . '<div class="wp-block-cover__inner-container">' . $inner . '</div></div>';

    return three_to_five_block( 'cover', $attrs, $html );
}

/**
 * Turn stored rich text (wpautop-style HTML) into paragraph, list and
 * heading blocks. Anything else is kept in a Custom HTML block.
 *
 * @param string $html Stored HTML.
 * @return string
 */
function three_to_five_html_to_blocks( $html ) {
    $html = trim( (string) $html );
    if ( '' === $html ) {
        return '';
    }

    $html = wpautop( $html );
    $doc  = new DOMDocument();
    libxml_use_internal_errors( true );
    $doc->loadHTML( '<?xml encoding="utf-8"?><div id="root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD );
    libxml_clear_errors();

    $root = $doc->getElementById( 'root' );
    if ( ! $root ) {
        return three_to_five_block( 'html', array(), $html );
    }

    $out = '';
    foreach ( $root->childNodes as $node ) {
        if ( XML_TEXT_NODE === $node->nodeType ) {
            $text = trim( $node->textContent );
            if ( '' !== $text ) {
                $out .= three_to_five_paragraph( esc_html( $text ) );
            }
            continue;
        }
        if ( XML_ELEMENT_NODE !== $node->nodeType ) {
            continue;
        }

        $tag   = strtolower( $node->nodeName );
        $inner = three_to_five_inner_html( $node );

        if ( 'p' === $tag ) {
            if ( '' !== trim( $inner ) ) {
                $out .= three_to_five_paragraph( three_to_five_clean_inline( $inner ) );
            }
        } elseif ( in_array( $tag, array( 'h2', 'h3', 'h4', 'h5', 'h6' ), true ) ) {
            $out .= three_to_five_heading( three_to_five_clean_inline( $inner ), (int) substr( $tag, 1 ) );
        } elseif ( 'ul' === $tag || 'ol' === $tag ) {
            $items = '';
            foreach ( $node->childNodes as $li ) {
                if ( XML_ELEMENT_NODE === $li->nodeType && 'li' === strtolower( $li->nodeName ) ) {
                    $items .= three_to_five_block( 'list-item', array(), '<li>' . three_to_five_clean_inline( three_to_five_inner_html( $li ) ) . '</li>' );
                }
            }
            $attrs = 'ol' === $tag ? array( 'ordered' => true ) : array();
            $out  .= three_to_five_block( 'list', $attrs, "<{$tag} class=\"wp-block-list\">{$items}</{$tag}>" );
        } else {
            $out .= three_to_five_block( 'html', array(), $doc->saveHTML( $node ) );
        }
    }

    return $out;
}

/**
 * Inner HTML of a DOM node.
 *
 * @param DOMNode $node Node.
 * @return string
 */
function three_to_five_inner_html( $node ) {
    $html = '';
    foreach ( $node->childNodes as $child ) {
        $html .= $node->ownerDocument->saveHTML( $child );
    }
    return $html;
}

/**
 * Keep only simple inline formatting in rich text, and drop stray classes
 * that came along with pasted text.
 *
 * @param string $html Inline HTML.
 * @return string
 */
function three_to_five_clean_inline( $html ) {
    $html = wp_kses(
        $html,
        array(
            'a'      => array( 'href' => true, 'target' => true, 'rel' => true ),
            'strong' => array(),
            'b'      => array(),
            'em'     => array(),
            'i'      => array(),
            'br'     => array(),
            'code'   => array(),
            's'      => array(),
            'sup'    => array(),
            'sub'    => array(),
        )
    );
    $html = preg_replace( '#<br\s*/?>\s*#i', '<br>', $html );
    $html = str_replace( "\n", ' ', $html );
    return trim( $html );
}
