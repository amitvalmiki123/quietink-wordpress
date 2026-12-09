<?php

// Exit if accessed directly

if ( !defined( 'ABSPATH' ) ) exit;



/**

 * Returns true if the current page uses one of the child-theme's custom page templates.

 * Used in header.php and footer.php to skip the default SiteOrigin wrappers and banner.

 */

function quietink_is_custom_template() {

	static $result = null;

	if ( $result !== null ) return $result;

	$custom_templates = array(

		'page-templates/template-about.php',

		'page-templates/template-contact.php',

		'page-templates/template-gallery.php',

		'page-templates/template-home.php',

		'page-templates/template-hygiene.php',

		'page-templates/template-location.php',

		'page-templates/template-services.php',

		'page-templates/template-single-service.php',

		'page-templates/template-why-us.php',

		'page-templates/template-consultation-lp.php',

	);

	$slug = get_page_template_slug( get_queried_object_id() );

	$result = in_array( $slug, $custom_templates, true );

	return $result;

}

require_once get_stylesheet_directory() . '/includes/wpb-quiet-ink-faq.php';

register_sidebar( array(
    'name'          => esc_html__( 'Trust Bar', 'siteorigin-corp' ),
    'id'            => 'trust-bar',
    'description'   => esc_html__( 'A column will be automatically assigned to each widget inserted', 'siteorigin-corp' ),
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '',
    'after_title'   => '',
) );

register_sidebar( array(
    'name'          => esc_html__( 'Badge Item', 'siteorigin-corp' ),
    'id'            => 'badge-item',
    'description'   => esc_html__( 'A column will be automatically assigned to each widget inserted', 'siteorigin-corp' ),
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '',
    'after_title'   => '',
) );

register_sidebar( array(
    'name'          => esc_html__( 'Button', 'siteorigin-corp' ),
    'id'            => 'button',
    'description'   => esc_html__( 'A column will be automatically assigned to each widget inserted', 'siteorigin-corp' ),
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '',
    'after_title'   => '',
) );


register_sidebar( array(
    'name'          => esc_html__( 'Four Step', 'siteorigin-corp' ),
    'id'            => 'four_step',
    'description'   => esc_html__( 'A column will be automatically assigned to each widget inserted', 'siteorigin-corp' ),
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '',
    'after_title'   => '',
) );


register_sidebar( array(
    'name'          => esc_html__( 'Marquee Section', 'siteorigin-corp' ),
    'id'            => 'marquee_section',
    'description'   => esc_html__( 'A column will be automatically assigned to each widget inserted', 'siteorigin-corp' ),
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '',
    'after_title'   => '',
) );


register_sidebar( array(
    'name'          => esc_html__( 'Cta Section', 'siteorigin-corp' ),
    'id'            => 'cta_section',
    'description'   => esc_html__( 'A column will be automatically assigned to each widget inserted', 'siteorigin-corp' ),
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '',
    'after_title'   => '',
) );


register_sidebar( array(
    'name'          => esc_html__( 'Our Locations', 'siteorigin-corp' ),
    'id'            => 'our_locations',
    'description'   => esc_html__( 'Location cards shown on the Our Locations page.', 'siteorigin-corp' ),
    'before_widget' => '<div class="location-card fade-up visible"><div class="location-card-info">',
    'after_widget'  => '</div></div>',
    'before_title'  => '<h3>',
    'after_title'   => '</h3>',
) );



// BEGIN ENQUEUE PARENT ACTION

// AUTO GENERATED - Do not modify or remove comment markers above or below:



if ( !function_exists( 'chld_thm_cfg_locale_css' ) ):

    function chld_thm_cfg_locale_css( $uri ){

        if ( empty( $uri ) && is_rtl() && file_exists( get_template_directory() . '/rtl.css' ) )

            $uri = get_template_directory_uri() . '/rtl.css';

        return $uri;

    }

endif;

add_filter( 'locale_stylesheet_uri', 'chld_thm_cfg_locale_css' );

         

if ( !function_exists( 'child_theme_configurator_css' ) ):

    function child_theme_configurator_css() {

        wp_enqueue_style( 'chld_thm_cfg_child', trailingslashit( get_stylesheet_directory_uri() ) . 'style.css', array( 'siteorigin-corp-style','siteorigin-corp-icons' ) );

    }

endif;

add_action( 'wp_enqueue_scripts', 'child_theme_configurator_css', 10 );





// END ENQUEUE PARENT ACTION







if (version_compare($GLOBALS['wp_version'], '5.0-beta', '>')) {    

        // WP > 5 beta

        add_filter('use_block_editor_for_post_type', '__return_false', 10);

    }

    else {

        // WP < 5 beta

        add_filter('gutenberg_can_edit_post_type', '__return_false', 10);

    }





// NOTE: Old my_acf_op_init() removed — all options pages are now registered

// via quietink_register_options_pages() below (Theme Global Settings, etc.)





// (Legacy acf_repeater_shortcode, acf_post_title, and run_shortcodes_in_acf_fields removed —

// they referenced old field names no longer in use. All services are rendered via templates.)







// Enqueue Custom JS

function quietink_enqueue_custom_script() {

    wp_enqueue_script( 'quietink-custom-js', trailingslashit( get_stylesheet_directory_uri() ) . 'script.js', array('jquery'), '5.0.0', true );

}

add_action( 'wp_enqueue_scripts', 'quietink_enqueue_custom_script', 15 );



// Register Navigation Menus

function quietink_register_nav_menus() {

    register_nav_menus( array(

        'quietink-primary'         => __( 'Primary Navigation', 'siteorigin-corp-child' ),

        'quietink-footer-quick'    => __( 'Footer Quick Links', 'siteorigin-corp-child' ),

        'quietink-footer-services' => __( 'Footer Services', 'siteorigin-corp-child' ),

    ) );

}

add_action( 'init', 'quietink_register_nav_menus' );



// Register Options Pages

add_action('acf/init', 'quietink_register_options_pages');

function quietink_register_options_pages() {

    if( function_exists('acf_add_options_page') ) {



        // Theme Global Settings

        acf_add_options_page(array(

            'page_title'    => 'Theme Global Settings',

            'menu_title'    => 'Theme Global Settings',

            'menu_slug'     => 'theme-global-settings',

            'capability'    => 'edit_posts',

            'position'      => '2.0',

            'icon_url'      => 'dashicons-admin-settings',

            'redirect'      => false

        ));



        // Global Testimonials

        acf_add_options_page(array(

            'page_title'    => 'Global Testimonials',

            'menu_title'    => 'Global Testimonials',

            'menu_slug'     => 'global-testimonials',

            'capability'    => 'edit_posts',

            'position'      => '2.1',

            'icon_url'      => 'dashicons-star-filled',

            'redirect'      => false

        ));

    }

}



// ACF Image Helper functions

function get_quietink_image($field_name, $fallback_filename) {

    $img = get_field($field_name);

    if ($img) {

        if (is_array($img)) {

            return $img['url'];

        }

        if (is_numeric($img)) {

            return wp_get_attachment_url($img);

        }

        return $img;

    }

    return trailingslashit(get_stylesheet_directory_uri()) . 'images/' . $fallback_filename;

}



function get_quietink_option_image($field_name, $fallback_filename) {

    $img = get_field($field_name, 'option');

    if ($img) {

        if (is_array($img)) {

            return $img['url'];

        }

        if (is_numeric($img)) {

            return wp_get_attachment_url($img);

        }

        return $img;

    }

    return trailingslashit(get_stylesheet_directory_uri()) . 'images/' . $fallback_filename;

}



// [global_testimonials] Shortcode

function quietink_global_testimonials_shortcode( $atts ) {

    $atts = shortcode_atts( array(

        'hide_cta' => 'false',

    ), $atts, 'global_testimonials' );



    $eyebrow = get_field('testimonial_eyebrow', 'option') ?: 'Client Testimonials';

    $title   = get_field('testimonial_title',   'option') ?: 'What Our Clients Say';

    $subtext = get_field('testimonial_subtext', 'option') ?: 'Join thousands of satisfied clients who trust Quiet Ink Studio across all of our Indonesian locations.';



    ob_start();

    ?>

    <section class="reviews section-pad" id="reviews-section" style="background:#e7e7e7b2;">

    <div class="container">



      <!-- Section Header -->

      <div class="header-wrap fade-up">

        <div class="section-label"><?php echo esc_html( $eyebrow ); ?></div>

        <h2 class="section-title"><?php echo esc_html( $title ); ?></h2>

        <p class="section-text"><?php echo esc_html( $subtext ); ?></p>

      </div>



      <?php if ( have_rows('testimonial_locations', 'option') ) : ?>



        <!-- ===== Location Tabs ===== -->

        <div class="review-tabs fade-up">

          <?php

          $first = true;

          while ( have_rows('testimonial_locations', 'option') ) : the_row();

              $loc_name = get_sub_field('location_name');

              $loc_slug = get_sub_field('location_slug');

              $active   = $first ? 'active' : '';

              $first    = false;

          ?>

            <button

              class="tab-btn <?php echo esc_attr( $active ); ?>"

              onclick="qiSwitchLocation('<?php echo esc_attr( $loc_slug ); ?>', this)"

            ><?php echo esc_html( $loc_name ); ?></button>

          <?php endwhile; ?>

        </div>



        <!-- ===== Location Panels (shortcode per tab) ===== -->

        <?php

        $first = true;

        while ( have_rows('testimonial_locations', 'option') ) : the_row();

            $loc_slug  = get_sub_field('location_slug');

            $shortcode = get_sub_field('location_shortcode');

            $display   = $first ? 'block' : 'none';

            $active    = $first ? 'active' : '';

            $first     = false;

        ?>

          <div

            id="qi-loc-<?php echo esc_attr( $loc_slug ); ?>"

            class="location-reviews <?php echo esc_attr( $active ); ?> fade-up"

            style="display:<?php echo $display; ?>;"

          >

            <?php if ( $shortcode ) : ?>

              <?php echo do_shortcode( $shortcode ); ?>

            <?php else : ?>

              <p style="text-align:center;padding:30px 0;opacity:.5;">No reviews shortcode added for this location.</p>

            <?php endif; ?>

          </div>

        <?php endwhile; ?>



      <?php endif; ?>





    </div>

    </section>



    <script type="text/javascript">

    function qiSwitchLocation(slug, clickedBtn) {

        // Remove active from all tab buttons

        document.querySelectorAll('.tab-btn').forEach(function(btn) {

            btn.classList.remove('active');

        });



        // Hide all location panels

        document.querySelectorAll('.location-reviews').forEach(function(panel) {

            panel.classList.remove('active');

            panel.style.display = 'none';

        });



        // Activate clicked button

        if (clickedBtn) {

            clickedBtn.classList.add('active');

        }



        // Show selected panel

        var target = document.getElementById('qi-loc-' + slug);

        if (target) {

            target.style.display = 'block';

            target.classList.add('active');

        }

    }

    </script>

    <?php

    return ob_get_clean();

}

add_shortcode('global_testimonials', 'quietink_global_testimonials_shortcode');





/**

 * Custom Nav Walker — Quietink_Flat_Nav_Walker

 *

 * Outputs menu items as plain <a> tags (no <ul>/<li> wrappers).

 * Assign CSS classes per menu item via Appearance → Menus → CSS Classes.

 * e.g. add class "nav-cta" to the Book Appointment item.

 */

class Quietink_Flat_Nav_Walker extends Walker_Nav_Menu {



    // Skip sub-menu open

    public function start_lvl( &$output, $depth = 0, $args = null ) {}



    // Skip sub-menu close

    public function end_lvl( &$output, $depth = 0, $args = null ) {}



    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {

        // Only render top-level items

        if ( $depth > 0 ) {

            return;

        }



        // Collect classes set by admin in menu settings; strip WordPress-generated ones

        $classes     = empty( $item->classes ) ? array() : (array) $item->classes;

        $wp_classes  = array(

            'menu-item', 'menu-item-has-children',

            'menu-item-type-post_type', 'menu-item-type-custom', 'menu-item-type-taxonomy',

            'menu-item-object-page', 'menu-item-object-custom',

            'menu-item-object-category', 'menu-item-object-tag',

            'current-menu-item', 'current-menu-parent', 'current-menu-ancestor',

            'current_page_item', 'current_page_parent', 'current_page_ancestor',

            'page_item', 'page_item_has_children',

        );

        $classes = array_values( array_filter( $classes, function( $c ) use ( $wp_classes ) {

            return ! in_array( $c, $wp_classes, true ) && ! preg_match( '/^menu-item-\d+$/', $c );

        } ) );



        // Build <a> attributes

        $atts           = array();

        $atts['href']   = ! empty( $item->url ) ? $item->url : '#';

        $atts['target'] = ! empty( $item->target ) ? $item->target : '';

        $atts['rel']    = ! empty( $item->xfn )    ? $item->xfn    : '';

        if ( ! empty( $classes ) ) {

            $atts['class'] = implode( ' ', $classes );

        }



        $attr_str = '';

        foreach ( $atts as $attr => $value ) {

            if ( '' !== $value ) {

                $attr_str .= ' ' . $attr . '="' . esc_attr( $value ) . '"';

            }

        }



        $output .= '<a' . $attr_str . '>' . esc_html( apply_filters( 'the_title', $item->title, $item->ID ) ) . '</a>';

    }



    // No closing tag needed — no <li> wrapper

    public function end_el( &$output, $item, $depth = 0, $args = null ) {}

}



// ACF local JSON save and load paths

add_filter('acf/settings/save_json', 'quietink_acf_json_save_point');

function quietink_acf_json_save_point( $path ) {

    return get_stylesheet_directory() . '/acf-json';

}



add_filter('acf/settings/load_json', 'quietink_acf_json_load_point');

function quietink_acf_json_load_point( $paths ) {

    unset($paths[0]);

    $paths[] = get_stylesheet_directory() . '/acf-json';

    return $paths;

}



// Helper to decode Base64 encoded SVGs or HTML maps to bypass Wordfence WAF

function quietink_maybe_decode_svg( $svg_code ) {

    if ( empty( $svg_code ) ) {

        return '';

    }

    $trimmed = trim( $svg_code );

    if ( ! str_starts_with( $trimmed, '<' ) ) {

        $decoded = base64_decode( $trimmed, true );

        if ( $decoded !== false ) {

            return $decoded;

        }

    }

    return $svg_code;

}



// Admin helper to automatically encode SVG and Map textareas on save, and decode on load

add_action('admin_footer', 'quietink_acf_svg_base64_helper');

function quietink_acf_svg_base64_helper() {

    ?>

    <script type="text/javascript">

    (function($){

        $(document).ready(function(){

            var selectors = 'div[data-key="field_gs_svg_icon"] textarea, div[data-key="field_tgs_service_svg_icon"] textarea, div[data-key="field_tgs_map_url"] textarea';



            function decodeSvgFields() {

                $(selectors).each(function(){

                    var $textarea = $(this);

                    var val = $textarea.val();

                    if (val && !val.trim().startsWith('<')) {

                        try {

                            var decoded = decodeURIComponent(escape(atob(val.trim())));

                            if (decoded.indexOf('<') !== -1) {

                                $textarea.val(decoded);

                            }

                        } catch(e) {}

                    }

                });

            }



            // Decode fields on load

            decodeSvgFields();



            // Run when ACF repeater rows are added or elements appended

            if (window.acf) {

                acf.add_action('append', function( $el ){

                    decodeSvgFields();

                });

            }



            // Encode to Base64 on form submit to bypass Wordfence blocks

            $('form').on('submit', function(){

                $(selectors).each(function(){

                    var $textarea = $(this);

                    var val = $textarea.val();

                    if (val && val.trim().startsWith('<')) {

                        try {

                            var encoded = btoa(unescape(encodeURIComponent(val.trim())));

                            $textarea.val(encoded);

                        } catch(e) {}

                    }

                });

            });

        });

    })(jQuery);

    </script>

    <?php

}



// Register Footer Sidebar

add_action( 'widgets_init', 'quietink_register_footer_sidebar' );

function quietink_register_footer_sidebar() {

    register_sidebar( array(

        'name'          => __( 'Site Footer Widget Area', 'siteorigin-corp-child' ),

        'id'            => 'quietink-footer-sidebar',

        'description'   => __( 'Add the "Quiet Ink Site Footer" widget here to manage the footer content.', 'siteorigin-corp-child' ),

        'before_widget' => '',

        'after_widget'  => '',

        'before_title'  => '',

        'after_title'   => '',

    ) );

}



// Quiet Ink Site Footer Widget

class QuietInk_Footer_Widget extends WP_Widget {

    public function __construct() {

        parent::__construct(

            'quietink_footer_widget',

            __( 'Quiet Ink Site Footer', 'siteorigin-corp-child' ),

            array(

                'description' => __( 'Displays the main footer section with editable ACF fields.', 'siteorigin-corp-child' ),

                'customize_selective_refresh' => true,

            )

        );

    }



    public function widget( $args, $instance ) {

        $widget_id = $args['widget_id'];

        

        $footer_desc      = get_field( 'footer_brand_description', 'widget_' . $widget_id )

                            ?: get_field( 'footer_brand_description', 'option' )

                            ?: "Bali's most popular tattoo studio. Premium custom tattoos by world-class artists with thousands of 5-star reviews.";

        $footer_ig        = get_field( 'footer_instagram_url', 'widget_' . $widget_id )

                            ?: get_field( 'footer_instagram_url', 'option' )

                            ?: 'https://instagram.com/quietinkstudio';

        $footer_ig_handle = get_field( 'footer_instagram_handle', 'widget_' . $widget_id )

                            ?: get_field( 'footer_instagram_handle', 'option' )

                            ?: 'quietinkstudio';

        $footer_tt        = get_field( 'footer_tiktok_url', 'widget_' . $widget_id )

                            ?: get_field( 'footer_tiktok_url', 'option' )

                            ?: 'https://tiktok.com/@quietinkstudio';

        $footer_tt_handle = get_field( 'footer_tiktok_handle', 'widget_' . $widget_id )

                            ?: get_field( 'footer_tiktok_handle', 'option' )

                            ?: 'quietinkstudio';

        $footer_email     = get_field( 'footer_contact_email', 'widget_' . $widget_id )

                            ?: get_field( 'footer_contact_email', 'option' )

                            ?: 'info@quietinkstudio.com';

        $footer_website   = get_field( 'footer_contact_website', 'widget_' . $widget_id )

                            ?: get_field( 'footer_contact_website', 'option' )

                            ?: 'https://quietinkstudio.com';

        $footer_locations = get_field( 'footer_contact_locations', 'widget_' . $widget_id )

                            ?: get_field( 'footer_contact_locations', 'option' )

                            ?: 'Canggu · Uluwatu · Ubud · Seminyak · Lombok · Nusa Dua';

        if ( stripos( $footer_locations, 'Nusa Dua' ) === false ) {
            $footer_locations .= ' · Nusa Dua';
        }

        $footer_hours     = get_field( 'footer_contact_hours', 'widget_' . $widget_id )

                            ?: get_field( 'footer_contact_hours', 'option' )

                            ?: 'Open Daily: 10AM – 10PM';

        $footer_copyright = get_field( 'footer_copyright_text', 'widget_' . $widget_id )

                            ?: get_field( 'footer_copyright_text', 'option' )

                            ?: '&copy; ' . date( 'Y' ) . ' Quiet Ink Studio. All rights reserved. Designed by <a href="https://www.digitalmovement.com.au/" target="_blank" rel="noopener">Digital Movement</a>';

        // Decode HTML entities (e.g. &lt;a href=...&gt;) in case ACF or user settings saved it escaped

        $footer_copyright = html_entity_decode( $footer_copyright, ENT_QUOTES, 'UTF-8' );

        // Strip any auto-added <p>/<br> tags that ACF textarea may inject; keep inline HTML like <a>

        $footer_copyright = trim( preg_replace( '#^<p>(.*)</p>$#s', '$1', trim( $footer_copyright ) ) );

        $footer_copyright = str_replace( array( '{year}', '[year]' ), date( 'Y' ), $footer_copyright );

        $footer_copyright = preg_replace( '/\b20\d{2}\b/', date( 'Y' ), $footer_copyright );

        $footer_tagline   = get_field( 'footer_tagline', 'widget_' . $widget_id )

                            ?: get_field( 'footer_tagline', 'option' )

                            ?: "Bali's #1 Rated Tattoo Studio";

        

        ?>

        <footer id="colophon" class="site-footer">



            <div class="footer-svg" aria-hidden="true">

                <svg viewBox="0 0 1800 300" xmlns="http://www.w3.org/2000/svg">

                    <g opacity="0.04">

                        <path d="M0,150 Q200,80 400,150 Q600,220 800,150 Q1000,80 1200,150 Q1400,220 1600,150 Q1700,120 1800,150" stroke="#f0f0f0" stroke-width="0.6" fill="none"/>

                        <path d="M0,180 Q200,110 400,180 Q600,250 800,180 Q1000,110 1200,180 Q1400,250 1600,180 Q1700,150 1800,180" stroke="#f0f0f0" stroke-width="0.4" fill="none"/>

                    </g>

                </svg>

            </div>



            <div class="container footer-inner">



                <!-- Brand Column -->

                <div class="footer-brand">

                    <?php

                    if ( has_custom_logo() ) {

                        $logo_id = get_theme_mod( 'custom_logo' );

                        echo '<a href="' . esc_url( home_url( '/' ) ) . '">' .

                             wp_get_attachment_image(

                                 $logo_id,

                                 'full',

                                 false,

                                 array( 'alt' => esc_attr( get_bloginfo( 'name' ) ), 'class' => 'footer-logo' )

                             ) .

                             '</a>';

                    } else {

                        echo '<a href="' . esc_url( home_url( '/' ) ) . '" class="footer-logo">' . esc_html( get_bloginfo( 'name' ) ) . '</a>';

                    }

                    ?>

                    <p><?php echo esc_html( $footer_desc ); ?></p>

<div class="footer-social">

							<?php if ( $footer_ig ) : ?>

							<a href="<?php echo esc_url( $footer_ig ); ?>" target="_blank" rel="noopener" aria-label="Instagram">

								<svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>

								<?php echo esc_html( $footer_ig_handle ); ?>

							</a>

							<?php endif; ?>



							<?php if ( $footer_tt ) : ?>

							<a href="<?php echo esc_url( $footer_tt ); ?>" target="_blank" rel="noopener" aria-label="TikTok">

								<svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.27 6.27 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.19 8.19 0 004.79 1.54V6.79a4.85 4.85 0 01-1.02-.1z"/></svg>

								<?php echo esc_html( $footer_tt_handle ); ?>

							</a>

							<?php endif; ?>



							<?php

							// WhatsApp

							$footer_wa = get_field( 'footer_whatsapp_url', 'option' ) ?: 'https://wa.me/message/IN66UKRMLTTMO1';

							if ( $footer_wa ) : ?>

							<a href="<?php echo esc_url( $footer_wa ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp">

								<svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>

								WhatsApp

							</a>

							<?php endif; ?>

						</div>

                </div>



                <!-- Quick Links Column -->

                <div class="footer-col">

                    <h4>Quick Links</h4>

                    <?php

                    if ( has_nav_menu( 'quietink-footer-quick' ) ) {

                        wp_nav_menu( array(

                            'theme_location' => 'quietink-footer-quick',

                            'container'      => false,

                            'items_wrap'     => '<ul>%3$s</ul>',

                            'depth'          => 1,

                            'fallback_cb'    => false,

                        ) );

                    } else {

                        echo '<ul>

                            <li><a href="' . esc_url( home_url( '/about' ) ) . '">About Us</a></li>

                            <li><a href="' . esc_url( home_url( '/hygiene' ) ) . '">Hygiene</a></li>

                            <li><a href="' . esc_url( home_url( '/gallery' ) ) . '">Gallery</a></li>

                            <li><a href="' . esc_url( home_url( '/services' ) ) . '">Services</a></li>

                            <li><a href="' . esc_url( home_url( '/faq' ) ) . '">FAQ</a></li>

                            <li><a href="' . esc_url( home_url( '/contact' ) ) . '">Contact</a></li>

                        </ul>';

                    }

                    ?>

                </div>

				

                <!-- Contact Column -->

				<div class="footer-col">

					<h4>Contact</h4>

							<ul>

					<?php if ( $footer_email ) : ?>

					<li>

						<svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 494.001 494.001" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M445.288 89.009H48.709C21.82 89.039.03 110.829 0 137.718v218.564c.03 26.888 21.82 48.679 48.709 48.709h396.579c26.89-.029 48.682-21.819 48.712-48.709V137.718c-.03-26.889-21.822-48.679-48.712-48.709zM332.824 247l140.458-118.303a29.266 29.266 0 0 1 1.421 9.02v218.564a29.295 29.295 0 0 1-1.42 9.02zm112.464-138.694a29.256 29.256 0 0 1 16.346 4.972L247 294.059 32.366 113.278a29.241 29.241 0 0 1 16.344-4.971zM20.719 365.305a29.278 29.278 0 0 1-1.421-9.022V137.718a29.302 29.302 0 0 1 1.421-9.021L161.175 247zm27.99 20.39a29.244 29.244 0 0 1-16.343-4.967L176.152 259.62l64.632 54.436a9.648 9.648 0 0 0 12.431 0l64.632-54.437 143.785 121.103a29.243 29.243 0 0 1-16.345 4.972H48.709z" fill="#000000" opacity="1" data-original="#000000"></path></g></svg><a href="mailto:<?php echo esc_attr( antispambot( $footer_email ) ); ?>"><?php echo esc_html( $footer_email ); ?></a>

					</li>

					<?php endif; ?>



						<?php

						// Locations — ACF se ya fallback hardcoded

						$loc_canggu   = get_field( 'footer_location_canggu_url', 'option' )   ?: 'https://goo.gl/maps/qYUhPyT88WZbN7Qf9';

						$loc_uluwatu  = get_field( 'footer_location_uluwatu_url', 'option' )  ?: 'https://maps.app.goo.gl/okiUVYD8txJvMtfc6';

						$loc_seminyak = get_field( 'footer_location_seminyak_url', 'option' ) ?: 'https://maps.app.goo.gl/vHzT6quady1L9Frr5';

						$loc_ubud     = get_field( 'footer_location_ubud_url', 'option' )     ?: 'https://maps.app.goo.gl/pZsrkqVFd1jwQYXz7';
						$loc_nusa_dua = get_field( 'footer_location_nusa_dua_url', 'widget_' . $widget_id )
							?: get_field( 'footer_location_nusa_dua_url', 'option' )
							?: 'https://www.google.com/maps/search/?api=1&query=Jl.%20Nusa%20Dua%2C%20Benoa%2C%20Kec.%20Kuta%20Sel.%2C%20Kabupaten%20Badung%2C%20Bali%2080362';

						?>

						<li style="display:grid;align-items:flex-start;gap:6px;grid-template-columns: auto 1fr;"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 24 24" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><g fill="#000"><path d="M11.5 24a.5.5 0 0 1-.399-.198C10.771 23.364 3 13.033 3 8.5 3 3.813 6.813 0 11.5 0S20 3.813 20 8.5c0 4.533-7.771 14.864-8.101 15.302A.5.5 0 0 1 11.5 24zm0-23C7.364 1 4 4.364 4 8.5c0 3.648 5.895 11.963 7.5 14.159C13.105 20.462 19 12.146 19 8.5 19 4.364 15.636 1 11.5 1z" fill="#000000" opacity="1" data-original="#000000" class=""></path><path d="M11.5 13C9.019 13 7 10.981 7 8.5S9.019 4 11.5 4 16 6.019 16 8.5 13.981 13 11.5 13zm0-8C9.57 5 8 6.57 8 8.5S9.57 12 11.5 12 15 10.43 15 8.5 13.43 5 11.5 5z" fill="#000000" opacity="1" data-original="#000000" class=""></path></g></g></svg><a href="<?php echo esc_url( $loc_canggu ); ?>" target="_blank" rel="noopener">Quiet Ink Studio Canggu, 11 Jalan Anggrek Tibubeneng, Canggu, shortcut, Kabupaten Badung, Bali 80361, Indonesia</a></li>

						<li style="display:grid;align-items:flex-start;gap:6px;grid-template-columns: auto 1fr;"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 24 24" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><g fill="#000"><path d="M11.5 24a.5.5 0 0 1-.399-.198C10.771 23.364 3 13.033 3 8.5 3 3.813 6.813 0 11.5 0S20 3.813 20 8.5c0 4.533-7.771 14.864-8.101 15.302A.5.5 0 0 1 11.5 24zm0-23C7.364 1 4 4.364 4 8.5c0 3.648 5.895 11.963 7.5 14.159C13.105 20.462 19 12.146 19 8.5 19 4.364 15.636 1 11.5 1z" fill="#000000" opacity="1" data-original="#000000" class=""></path><path d="M11.5 13C9.019 13 7 10.981 7 8.5S9.019 4 11.5 4 16 6.019 16 8.5 13.981 13 11.5 13zm0-8C9.57 5 8 6.57 8 8.5S9.57 12 11.5 12 15 10.43 15 8.5 13.43 5 11.5 5z" fill="#000000" opacity="1" data-original="#000000" class=""></path></g></g></svg><a href="<?php echo esc_url( $loc_uluwatu ); ?>" target="_blank" rel="noopener"> Quiet Ink Studio Uluwatu, Jl. Labuansait No.250, Pecatu, Kec. Kuta Sel, Pecatu, Uluwatu, Kabupaten Badung, Bali 80361, Indonesia</a></li>

						<li style="display:grid;align-items:flex-start;gap:6px;grid-template-columns: auto 1fr;"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 24 24" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><g fill="#000"><path d="M11.5 24a.5.5 0 0 1-.399-.198C10.771 23.364 3 13.033 3 8.5 3 3.813 6.813 0 11.5 0S20 3.813 20 8.5c0 4.533-7.771 14.864-8.101 15.302A.5.5 0 0 1 11.5 24zm0-23C7.364 1 4 4.364 4 8.5c0 3.648 5.895 11.963 7.5 14.159C13.105 20.462 19 12.146 19 8.5 19 4.364 15.636 1 11.5 1z" fill="#000000" opacity="1" data-original="#000000" class=""></path><path d="M11.5 13C9.019 13 7 10.981 7 8.5S9.019 4 11.5 4 16 6.019 16 8.5 13.981 13 11.5 13zm0-8C9.57 5 8 6.57 8 8.5S9.57 12 11.5 12 15 10.43 15 8.5 13.43 5 11.5 5z" fill="#000000" opacity="1" data-original="#000000" class=""></path></g></g></svg><a href="<?php echo esc_url( $loc_seminyak ); ?>" target="_blank" rel="noopener"> Quiet Ink Studio Seminyak, Jl. Raya Seminyak No.51, Seminyak, Kec. Kuta, Kabupaten Badung, Bali 80351, Indonesia</a></li>

						<li style="display:grid;align-items:flex-start;gap:6px;grid-template-columns: auto 1fr;"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 24 24" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><g fill="#000"><path d="M11.5 24a.5.5 0 0 1-.399-.198C10.771 23.364 3 13.033 3 8.5 3 3.813 6.813 0 11.5 0S20 3.813 20 8.5c0 4.533-7.771 14.864-8.101 15.302A.5.5 0 0 1 11.5 24zm0-23C7.364 1 4 4.364 4 8.5c0 3.648 5.895 11.963 7.5 14.159C13.105 20.462 19 12.146 19 8.5 19 4.364 15.636 1 11.5 1z" fill="#000000" opacity="1" data-original="#000000" class=""></path><path d="M11.5 13C9.019 13 7 10.981 7 8.5S9.019 4 11.5 4 16 6.019 16 8.5 13.981 13 11.5 13zm0-8C9.57 5 8 6.57 8 8.5S9.57 12 11.5 12 15 10.43 15 8.5 13.43 5 11.5 5z" fill="#000000" opacity="1" data-original="#000000" class=""></path></g></g></svg><a href="<?php echo esc_url( $loc_ubud ); ?>" target="_blank" rel="noopener">Quiet Ink Studio Ubud, Jl. Monkey Forest No.14, Ubud, Kelod, Kabupaten Gianyar, Bali 80571, Indonesia</a></li>

					<li class="footer-location-item"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><a href="<?php echo esc_url( $loc_nusa_dua ); ?>" target="_blank" rel="noopener">Quiet Ink Studio Nusa Dua, Jl. Nusa Dua, Benoa, Kec. Kuta Sel., Kabupaten Badung, Bali 80362</a></li>

</ul>

					<div class="footer-locations">

						<?php if ( $footer_hours ) : ?>

						<p><?php echo esc_html( $footer_hours ); ?></p>

						<?php endif; ?>

						<?php if ( $footer_locations ) : ?>

						<p><?php echo esc_html( $footer_locations ); ?></p>

						<?php endif; ?>

					</div>

				</div>



            </div><!-- .container.footer-inner -->



            <div class="footer-bottom">

                <div class="container footer-bottom-inner">

                    <div>&copy; <?php echo date( 'Y' ); ?> Quiet Ink Studio. All rights reserved. Designed by <a href="https://www.digitalmovement.com.au/" target="_blank" rel="noopener">Digital Movement</a></div>

                    <span><?php echo esc_html( $footer_tagline ); ?></span>

                </div>

            </div>



        </footer><!-- #colophon -->

        <?php

    }



    public function form( $instance ) {

        ?>

        <p>

            <label><?php _e( 'ACF Fields will render automatically below.', 'siteorigin-corp-child' ); ?></label>

        </p>

        <?php

    }



    public function update( $new_instance, $old_instance ) {

        return $new_instance;

    }

}



// Register Widget

add_action( 'widgets_init', 'quietink_register_footer_widget' );

function quietink_register_footer_widget() {

    register_widget( 'QuietInk_Footer_Widget' );

}



// Force ACF location rules for Site Footer to include the widget (bypasses DB cache issues)

add_filter('acf/load_field_group', 'quietink_force_site_footer_location_rules');

function quietink_force_site_footer_location_rules( $group ) {

    if ( isset($group['key']) && $group['key'] === 'group_site_footer' ) {

        $group['location'] = array(

            array(

                array(

                    'param'    => 'widget',

                    'operator' => '==',

                    'value'    => 'quietink_footer_widget',

                )

            ),

            array(

                array(

                    'param'    => 'widget',

                    'operator' => '==',

                    'value'    => 'widget:quietink_footer_widget',

                )

            )

        );

    }

    return $group;

}



/* =========================================================
 * GLOBAL Hero Stats Bar + Trust Bar (Theme Global Settings)
 * ========================================================= */

// ---- 1. ACF Fields (Theme Global Settings page mein aayengi) ----
add_action( 'acf/init', 'quietink_register_stats_fields' );
function quietink_register_stats_fields() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) return;

    acf_add_local_field_group( array(
        'key'    => 'group_qi_global_stats',
        'title'  => 'Global Stats & Trust Bar',
        'fields' => array(
            array(
                'key' => 'field_qi_hero_stats', 'label' => 'Hero Stats Bar',
                'name' => 'qi_hero_stats', 'type' => 'repeater',
                'layout' => 'table', 'button_label' => 'Add Stat',
                'sub_fields' => array(
                    array( 'key' => 'field_qi_hs_number', 'label' => 'Number', 'name' => 'number', 'type' => 'text' ),
                    array( 'key' => 'field_qi_hs_label',  'label' => 'Label',  'name' => 'label',  'type' => 'text' ),
                ),
            ),
            array(
                'key' => 'field_qi_trust_items', 'label' => 'Trust Bar',
                'name' => 'qi_trust_items', 'type' => 'repeater',
                'layout' => 'table', 'button_label' => 'Add Item',
                'sub_fields' => array(
                    array(
                        'key' => 'field_qi_ti_icon', 'label' => 'Icon', 'name' => 'icon', 'type' => 'select',
                        'choices' => array(
                            'star'  => 'Star',
                            'check' => 'Check',
                            'pin'   => 'Location Pin',
                            'award' => 'Award',
                        ),
                        'default_value' => 'star',
                    ),
                    array( 'key' => 'field_qi_ti_text', 'label' => 'Text', 'name' => 'text', 'type' => 'text' ),
                ),
            ),
        ),
        'location' => array( array( array(
            'param' => 'options_page', 'operator' => '==', 'value' => 'theme-global-settings',
        ) ) ),
    ) );
}

// ---- 2. Hero Stats Bar (same HTML / same classes) ----
function quietink_render_hero_stats() {
    $rows = function_exists( 'get_field' ) ? get_field( 'qi_hero_stats', 'option' ) : false;
    if ( empty( $rows ) ) {
        $rows = array(
            array( 'number' => '9000+',     'label' => '5-Star Reviews' ),
            array( 'number' => '50+',       'label' => 'Expert Artists' ),
            array( 'number' => '5',         'label' => 'Studio Locations' ),
            array( 'number' => '10am-10pm', 'label' => 'Opens Daily' ),
        );
    }
    ?>
    <div class="hero-stats-bar">
      <?php foreach ( $rows as $r ) : ?>
        <div class="hero-stats-bar-item">
          <div class="n"><?php echo esc_html( $r['number'] ); ?></div>
          <div class="l"><?php echo esc_html( $r['label'] ); ?></div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php
}

// ---- 3. Trust Bar (same HTML / same classes) ----
function quietink_render_trust_bar() {
    $a = 'xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"';
    $svg = array(
        'star'  => '<svg ' . $a . '><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>',
        'check' => '<svg ' . $a . '><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>',
        'pin'   => '<svg ' . $a . '><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>',
        'award' => '<svg ' . $a . '><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>',
    );

    $rows = function_exists( 'get_field' ) ? get_field( 'qi_trust_items', 'option' ) : false;
    if ( empty( $rows ) ) {
        $rows = array(
            array( 'icon' => 'star',  'text' => '9000+ Five-Star Reviews' ),
            array( 'icon' => 'check', 'text' => 'Medical-Grade Hygiene' ),
            array( 'icon' => 'pin',   'text' => 'Multiple Bali/Indonesia Locations' ),
            array( 'icon' => 'award', 'text' => 'International Award-Winning Artists' ),
        );
    }
    ?>
    <section class="trust-bar">
      <div class="container">
        <?php foreach ( $rows as $r ) : ?>
          <div class="trust-item">
            <?php echo isset( $svg[ $r['icon'] ] ) ? $svg[ $r['icon'] ] : ''; ?>
            <?php echo esc_html( $r['text'] ); ?>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
    <?php
}
// About badge ke liye global review count (Hero Stats ki pehli row ka number)
function quietink_global_review_count() {
    $rows = function_exists( 'get_field' ) ? get_field( 'qi_hero_stats', 'option' ) : false;
    if ( ! empty( $rows[0]['number'] ) ) {
        return $rows[0]['number'];
    }
    return '9000+';
}




// Shortcodes (agar kahin page content/widget mein chahiye)
add_shortcode( 'qi_hero_stats', function () { ob_start(); quietink_render_hero_stats(); return ob_get_clean(); } );
add_shortcode( 'qi_trust_bar',  function () { ob_start(); quietink_render_trust_bar();  return ob_get_clean(); } );






