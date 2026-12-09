<?php
/**
 * Template Part: Global Contact Section + Map
 * All fields come from Admin → Theme Global Settings (ACF Options Page 'Theme Global Settings')
 */

// ── Global Contact Section fields (with static fallbacks) ──────────────────
$contact_img_field = get_field( 'contact_image', 'option' );
if ( $contact_img_field && is_array( $contact_img_field ) ) {
    $contact_img = esc_url( $contact_img_field['url'] );
} elseif ( $contact_img_field ) {
    $contact_img = esc_url( wp_get_attachment_url( $contact_img_field ) );
} else {
    $contact_img = esc_url( get_stylesheet_directory_uri() . '/images/form-img.jpg' );
}

$contact_label   = 'Get In Touch';
$contact_heading = get_field( 'contact_section_title', 'option' ) ?: 'Book Your Tattoo Session';
$contact_desc    = get_field( 'contact_section_description', 'option' ) ?: 'Fill out the form below and we\'ll get back to you within 24 hours.';
$contact_shortcode = get_field( 'contact_form_shortcode', 'option' );
$map_src         = quietink_maybe_decode_svg( get_field( 'map_url', 'option' ) ) ?: 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15777.589285951328!2d115.1394498!3d-8.6537089!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd239fd94cf21ef%3A0xd06788f8f621627f!2sQuiet%20Ink%20Tattoo%20Studio!5e0!3m2!1sen!2sph!4v1684118711290!5m2!1sen!2sph';
?>

<!-- ========== GLOBAL CONTACT SECTION ========== -->
<section class="contact section-pad" id="contact-section">
<div class="container">
  <div class="contact-image fade-up">
    <img src="<?php echo $contact_img; ?>" alt="Tattoo in progress">
  </div>
  <div class="contact-form fade-up">
    <div class="section-label"><?php echo esc_html( $contact_label ); ?></div>
    <h3><?php echo esc_html( $contact_heading ); ?></h3>
    <p><?php echo esc_html( $contact_desc ); ?></p>
    
    <?php if ( !empty($contact_shortcode) ) : ?>
        <div class="acf-shortcode-form-wrap">
            <?php echo do_shortcode( $contact_shortcode ); ?>
        </div>
    <?php endif; ?>
  </div>
</div>
</section>

 <?php get_template_part('instagram-section'); ?>

<!-- ========== MAP SECTION ========== -->
<section class="map-section" id="map-section">
  <?php if ( strpos( $map_src, '<iframe' ) !== false ) : ?>
      <?php echo $map_src; ?>
  <?php else : ?>
      <iframe
        src="<?php echo esc_url( $map_src ); ?>"
        width="100%"
        height="600"
        style="border:0;"
        allowfullscreen=""
        loading="lazy">
      </iframe>
  <?php endif; ?>
</section>
