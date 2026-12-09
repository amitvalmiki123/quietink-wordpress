<?php
/**
 * Custom WPBakery Element: Quiet Ink FAQ Section
 * File: wpb-quiet-ink-faq.php
 * Include this file from the child theme's functions.php
 *
 * IMPORTANT - please read before editing FAQs in WPBakery:
 * Never type a raw HTML tag (like <a href="...">) directly into the
 * Question or Answer fields. WPBakery's own edit-panel JS clears a field's
 * value on save whenever it contains a double-quote character (") - this
 * happens in the browser before the data even reaches this PHP file, so
 * it cannot be fixed here. It is a limitation of WPBakery itself.
 *
 * Instead, use plain text only, and for links use the placeholder
 * {link1} or {link2} inside the Answer text, then fill in the separate
 * Link 1 / Link 2 Text + URL fields. This never involves typing a quote
 * character into Question/Answer, so it always saves correctly.
 *
 * Example Answer:
 *   You can book by messaging us on Instagram ({link1}) or {link2},
 *   or by visiting one of our studios in person.
 *   Link 1 Text: @quietinkstudio | Link 1 URL: https://instagram.com/quietinkstudio
 *   Link 2 Text: WhatsApp        | Link 2 URL: https://wa.me/message/xxxx
 *
 * NOTE: eyebrow / section_title / subtitle values are also run through
 * quiet_ink_faq_maybe_decode_v4() before output, because WPBakery
 * percent-encodes a field's saved value whenever it contains characters
 * like quotes - without decoding, the text can come through blank or
 * garbled on the front end.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 1) Register the element with WPBakery (backend editor panel).
 *    Uses a repeater (param_group) so you can Add/Remove FAQ items freely.
 */
if ( ! function_exists( 'quiet_ink_faq_map_v4' ) ) {
    function quiet_ink_faq_map_v4() {

        if ( ! defined( 'WPB_VC_VERSION' ) ) {
            return;
        }

        vc_map( array(
            'name'        => __( 'Quiet Ink - FAQ Section', 'quiet-ink' ),
            'base'        => 'quiet_ink_faq_v4',
            'category'    => __( 'Quiet Ink', 'quiet-ink' ),
            'description' => __( 'FAQ accordion section', 'quiet-ink' ),
            'params'      => array(

                array(
                    'type'       => 'textfield',
                    'heading'    => __( 'Eyebrow Text', 'quiet-ink' ),
                    'param_name' => 'eyebrow',
                    'value'      => 'FAQ',
                ),
                array(
                    'type'       => 'textfield',
                    'heading'    => __( 'Section Title', 'quiet-ink' ),
                    'param_name' => 'section_title',
                    'value'      => 'Frequently Asked Questions',
                ),
                array(
                    'type'       => 'textarea',
                    'heading'    => __( 'Section Subtitle', 'quiet-ink' ),
                    'param_name' => 'subtitle',
                    'value'      => 'Everything you need to know before your tattoo session at Quiet Ink Studio.',
                ),
                array(
                    'type'       => 'textfield',
                    'heading'    => __( 'Instagram URL', 'quiet-ink' ),
                    'param_name' => 'instagram_url',
                    'value'      => 'https://www.instagram.com/quietinkstudio/',
                ),
                array(
                    'type'       => 'textfield',
                    'heading'    => __( 'WhatsApp URL', 'quiet-ink' ),
                    'param_name' => 'whatsapp_url',
                    'value'      => 'https://wa.me/message/IN66UKRMLTTMO1',
                ),

                array(
                    'type'        => 'param_group',
                    'heading'     => __( 'FAQ Items', 'quiet-ink' ),
                    'param_name'  => 'faq_items',
                    'description' => __( 'Plain text only in Question/Answer. For a link, type {link1} or {link2} in the Answer and fill in the matching Link fields.', 'quiet-ink' ),
                    'value'       => urlencode( wp_json_encode( array(
                        array(
                            'question'   => 'How do I book a tattoo appointment?',
                            'answer'     => 'You can book by messaging us on Instagram ({link1}) or {link2}, or visiting one of our studios in person.',
                            'link1_text' => '@quietinkstudio',
                            'link1_url'  => 'https://instagram.com/quietinkstudio',
                            'link2_text' => 'WhatsApp',
                            'link2_url'  => 'https://wa.me/message/IN66UKRMLTTMO1',
                        ),
                    ) ) ),
                    'params' => array(
                        array(
                            'type'        => 'textfield',
                            'heading'     => __( 'Question', 'quiet-ink' ),
                            'param_name'  => 'question',
                            'admin_label' => true,
                        ),
                        array(
                            'type'       => 'textarea',
                            'heading'    => __( 'Answer', 'quiet-ink' ),
                            'param_name' => 'answer',
                        ),
                        array(
                            'type'       => 'textfield',
                            'heading'    => __( 'Link 1 Text (optional)', 'quiet-ink' ),
                            'param_name' => 'link1_text',
                        ),
                        array(
                            'type'       => 'textfield',
                            'heading'    => __( 'Link 1 URL (optional)', 'quiet-ink' ),
                            'param_name' => 'link1_url',
                        ),
                        array(
                            'type'       => 'textfield',
                            'heading'    => __( 'Link 2 Text (optional)', 'quiet-ink' ),
                            'param_name' => 'link2_text',
                        ),
                        array(
                            'type'       => 'textfield',
                            'heading'    => __( 'Link 2 URL (optional)', 'quiet-ink' ),
                            'param_name' => 'link2_url',
                        ),
                    ),
                ),

            ),
        ) );
    }
    add_action( 'vc_before_init', 'quiet_ink_faq_map_v4' );
}

/**
 * Build a safe <a> tag from text + url. Returns '' if either is empty.
 */
if ( ! function_exists( 'quiet_ink_faq_build_link_v4' ) ) {
    function quiet_ink_faq_build_link_v4( $text, $url ) {
        $text = trim( (string) $text );
        $url  = trim( (string) $url );
        if ( '' === $text || '' === $url ) {
            return '';
        }
        return sprintf(
            '<a href="%1$s" target="_blank" rel="noopener">%2$s</a>',
            esc_url( $url ),
            esc_html( $text )
        );
    }
}

/**
 * Decode a value if WPBakery has percent-encoded it (happens automatically
 * whenever a field's content contains characters like quotes).
 */
if ( ! function_exists( 'quiet_ink_faq_maybe_decode_v4' ) ) {
    function quiet_ink_faq_maybe_decode_v4( $value ) {
        $value = (string) $value;
        if ( preg_match( '/%[0-9A-Fa-f]{2}/', $value ) ) {
            $value = urldecode( $value );
        }
        return $value;
    }
}

/**
 * 2) Shortcode render function (frontend HTML output).
 *    Markup/classes match the original section exactly, so existing CSS applies as-is.
 */
if ( ! function_exists( 'quiet_ink_faq_render_v4' ) ) {
    function quiet_ink_faq_render_v4( $atts ) {

        $atts = shortcode_atts( array(
            'eyebrow'       => 'FAQ',
            'section_title' => 'Frequently Asked Questions',
            'subtitle'      => '',
            'instagram_url' => '#',
            'whatsapp_url'  => '#',
            'faq_items'     => '',
        ), $atts, 'quiet_ink_faq_v4' );

        // Decode title/subtitle/eyebrow in case WPBakery percent-encoded them.
        $eyebrow       = quiet_ink_faq_maybe_decode_v4( $atts['eyebrow'] );
        $section_title = quiet_ink_faq_maybe_decode_v4( $atts['section_title'] );
        $subtitle      = quiet_ink_faq_maybe_decode_v4( $atts['subtitle'] );

        // Fallback so the heading is never blank even if the field is empty.
        if ( '' === trim( $section_title ) ) {
            $section_title = 'Frequently Asked Questions';
        }

        $raw_items = function_exists( 'vc_param_group_parse_atts' )
            ? vc_param_group_parse_atts( $atts['faq_items'] )
            : array();

        $faq_items = array();
        foreach ( $raw_items as $raw_item ) {

            $question = isset( $raw_item['question'] ) ? trim( quiet_ink_faq_maybe_decode_v4( $raw_item['question'] ) ) : '';
            if ( '' === $question ) {
                continue; // Skip empty items.
            }

            $answer = isset( $raw_item['answer'] ) ? quiet_ink_faq_maybe_decode_v4( $raw_item['answer'] ) : '';

            $link1_text = isset( $raw_item['link1_text'] ) ? quiet_ink_faq_maybe_decode_v4( $raw_item['link1_text'] ) : '';
            $link1_url  = isset( $raw_item['link1_url'] ) ? quiet_ink_faq_maybe_decode_v4( $raw_item['link1_url'] ) : '';
            $link2_text = isset( $raw_item['link2_text'] ) ? quiet_ink_faq_maybe_decode_v4( $raw_item['link2_text'] ) : '';
            $link2_url  = isset( $raw_item['link2_url'] ) ? quiet_ink_faq_maybe_decode_v4( $raw_item['link2_url'] ) : '';

            $link1 = quiet_ink_faq_build_link_v4( $link1_text, $link1_url );
            $link2 = quiet_ink_faq_build_link_v4( $link2_text, $link2_url );

            $answer = str_replace( '{link1}', $link1, $answer );
            $answer = str_replace( '{link2}', $link2, $answer );
            $answer = trim( $answer );

            $faq_items[] = array(
                'question' => $question,
                'answer'   => $answer,
            );
        }

        ob_start();
        ?>
        <section class="faq-section section-pad" id="faq">
          <div class="faq-svg" aria-hidden="true">
            <svg viewBox="0 0 500 500" xmlns="http://www.w3.org/2000/svg">
              <g opacity="0.04">
                <circle cx="250" cy="250" r="230" stroke="#111" stroke-width="0.6" fill="none" stroke-dasharray="5 10"></circle>
                <circle cx="250" cy="250" r="170" stroke="#111" stroke-width="0.4" fill="none"></circle>
                <circle cx="250" cy="250" r="110" stroke="#111" stroke-width="0.6" fill="none" stroke-dasharray="2 5"></circle>
                <circle cx="250" cy="250" r="50" stroke="#111" stroke-width="0.4" fill="none"></circle>
              </g>
            </svg>
          </div>
          <div class="container">
            <p class="section-eyebrow text-center reveal-up visible"><?php echo esc_html( $eyebrow ); ?></p>
            <h2 class="section-title text-center reveal-up delay-1 visible"><?php echo esc_html( $section_title ); ?></h2>
            <p class="section-sub text-center reveal-up delay-2 visible"><?php echo esc_html( $subtitle ); ?></p>

            <div class="faq-list reveal-up delay-3 visible">
              <?php if ( ! empty( $faq_items ) ) : ?>
                <?php foreach ( $faq_items as $index => $item ) :
                    $item_class = ( 0 === $index ) ? 'faq-item active' : 'faq-item';
                ?>
                  <div class="<?php echo esc_attr( $item_class ); ?>">
                    <button class="faq-question">
                      <?php echo esc_html( $item['question'] ); ?>
                      <span class="faq-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="20" height="20">
                          <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                      </span>
                    </button>
                    <div class="faq-answer">
                      <p><?php echo wp_kses_post( $item['answer'] ); ?></p>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>

            <div class="text-center text-center flex-btn-row" style="margin-top:3rem;align-items: center;">
              <a href="<?php echo esc_url( $atts['instagram_url'] ); ?>" target="_blank" class="btn btn-outline">Talk To Us on Instagram →</a>
              <a href="<?php echo esc_url( $atts['whatsapp_url'] ); ?>" target="_blank" class="btn-primary">Talk To Us on Whatsapp  →</a>
            </div>
          </div>
        </section>
        <?php
        return ob_get_clean();
    }
    add_shortcode( 'quiet_ink_faq_v4', 'quiet_ink_faq_render_v4' );
}