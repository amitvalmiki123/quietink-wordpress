<?php
/**
 * Template Name: Location Page
 *
 * @package siteorigin-corp-child
 */

get_header();
?>
</div><!-- .corp-container -->
</div><!-- #content -->

<!-- ========== INNER HERO ========== -->
<?php
$banner_img = get_quietink_image( 'location_banner_image', 'homepage-main-banner.jpg' );
$cta_link_1  = get_field( 'banner_cta_link_1' ) ?: 'https://www.instagram.com/quietinkstudio/';
$cta_label_1 = get_field( 'banner_cta_label_1' ) ?: 'Talk To Us on Instagram →';
$cta_link_2  = get_field( 'banner_cta_link_2' ) ?: 'https://wa.me/message/IN66UKRMLTTMO1';
$cta_label_2 = get_field( 'banner_cta_label_2' ) ?: 'Talk To Us on Whatsapp →';
?>
<section class="inner-hero" style="background-image: url('<?php echo esc_url( $banner_img ); ?>');">
  <div class="container">
    <div class="fade-up visible">
      <h1><?php echo wp_kses_post( get_field('location_hero_heading') ?: 'Our <span>Locations</span>' ); ?></h1>
      <div class="breadcrumbs">
        <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a>
        <span>/</span>
        <span><?php echo esc_html( get_field('location_breadcrumb_label') ?: 'Find Our Studios' ); ?></span>
      </div>
      <div class="hero-cta-row">
		  <a href="<?php echo esc_url( $cta_link_1 ); ?>" target="_blank" class="btn btn-outline"><?php echo esc_html( $cta_label_1 ); ?></a>
		  <a href="<?php echo esc_url( $cta_link_2 ); ?>" target="_blank" class="btn btn-outline"><?php echo esc_html( $cta_label_2 ); ?></a>
		</div>
    </div>
  </div>
</section>

<!-- ========== STUDIOS DIRECTORY ========== -->
<section class="about section-pad light-section stud-exp custom-section">
<div class="container">
  <div class="about-content fade-up visible" style="grid-column: 1 / -1; background: none; text-align: center; margin-bottom: 30px;">
    <div class="section-label"><?php echo esc_html( get_field('location_section_label') ?: 'Find Us' ); ?></div>
    <h2 class="section-title"><?php echo esc_html( get_field('location_section_title') ?: "Visit Bali's Premium Tattoo Havens" ); ?></h2>
    <p class="section-text" style="margin: 0 auto; max-width: 800px;"><?php echo esc_html( get_field('location_section_subtitle') ?: "Quiet Ink Studio operates four state-of-the-art tattoo facilities across Bali's primary hubs. Each location has its own signature creative vibe, while maintaining identical clinical safety protocols, award-winning artists, and exceptional customer service." ); ?></p>
  </div>

  <div class="locations-grid" style="grid-column: 1 / -1;">

  <?php if ( is_active_sidebar( 'our_locations' ) ) : ?>
    <?php
      ob_start();
      dynamic_sidebar( 'our_locations' );
      $locations_widget_output = ob_get_clean();
      echo $locations_widget_output; // Widgets are authored by trusted site administrators.
    ?>
    <?php if ( stripos( $locations_widget_output, 'Nusa Dua' ) === false ) : ?>
      <div class="location-card fade-up visible">
        <div class="location-card-info">
          <h3>Nusa Dua Studio</h3>
          <p>Jl. Nusa Dua, Benoa, Kec. Kuta Sel., Kabupaten Badung, Bali 80362</p>
          <p>Open Daily: <strong>10:00 AM - 10:00 PM</strong></p>
          <p>WhatsApp Enquiry: <strong><a href="https://wa.me/6285190554335" target="_blank" rel="noopener">+62 851 9055 4335</a></strong></p>
          <a href="<?php echo esc_url( home_url('/contact') . '?location=nusa-dua-studio' ); ?>" class="btn btn-primary" style="width: 100%; justify-content: center;">Book Nusa Dua Studio →</a>
        </div>
      </div>
    <?php endif; ?>
  <?php elseif( have_rows('studio_locations') ): ?>
    <?php while( have_rows('studio_locations') ): the_row();
      $loc_name          = get_sub_field('studio_name');
      $loc_tagline       = get_sub_field('studio_tagline');
      $loc_address       = get_sub_field('studio_address');
      $loc_hours         = get_sub_field('studio_hours');
      $loc_whatsapp_url  = get_sub_field('studio_whatsapp_url');
      $loc_whatsapp_disp = get_sub_field('studio_whatsapp_display');
      $loc_slug          = sanitize_title( $loc_name );
      $contact_url       = esc_url( home_url('/contact') . '?location=' . $loc_slug );
    ?>
    <div class="location-card fade-up visible">
      <div class="location-card-info">
        <h3><?php echo esc_html($loc_name); ?></h3>
        <p style="color: var(--silver); font-size: 0.75rem; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 20px; font-weight: 600;"><?php echo esc_html($loc_tagline); ?></p>
        <div class="location-meta-list">
          <div class="location-meta-item">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <span><?php echo esc_html($loc_address); ?></span>
          </div>
          <div class="location-meta-item">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <span>Open Daily: <strong><?php echo esc_html($loc_hours); ?></strong></span>
          </div>
          <div class="location-meta-item">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <span>WhatsApp Enquiry: <strong><a href="<?php echo esc_url($loc_whatsapp_url); ?>" target="_blank" rel="noopener"><?php echo esc_html($loc_whatsapp_disp); ?></a></strong></span>
          </div>
        </div>
        <a href="<?php echo $contact_url; ?>" class="btn btn-primary" style="width: 100%; justify-content: center;">Book <?php echo esc_html($loc_name); ?> →</a>
      </div>
    </div>
    <?php endwhile; ?>

    <?php
      $studio_location_rows = get_field('studio_locations');
      $has_nusa_dua = false;
      if ( is_array( $studio_location_rows ) ) {
        foreach ( $studio_location_rows as $studio_location_row ) {
          if ( ! empty( $studio_location_row['studio_name'] ) && stripos( $studio_location_row['studio_name'], 'Nusa Dua' ) !== false ) {
            $has_nusa_dua = true;
            break;
          }
        }
      }
    ?>
    <?php if ( ! $has_nusa_dua ) : ?>
      <div class="location-card fade-up visible">
        <div class="location-card-info">
          <h3>Nusa Dua Studio</h3>
          <p style="color: var(--silver); font-size: 0.75rem; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 20px; font-weight: 600;"></p>
          <div class="location-meta-list">
            <div class="location-meta-item">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              <span>Jl. Nusa Dua, Benoa, Kec. Kuta Sel., Kabupaten Badung, Bali 80362</span>
            </div>
            <div class="location-meta-item">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              <span>Open Daily: <strong>10:00 AM - 10:00 PM</strong></span>
            </div>
            <div class="location-meta-item">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
              <span>WhatsApp Enquiry: <strong><a href="https://wa.me/6285190554335" target="_blank" rel="noopener">+62 851 9055 4335</a></strong></span>
            </div>
          </div>
          <a href="<?php echo esc_url( home_url('/contact') . '?location=nusa-dua-studio' ); ?>" class="btn btn-primary" style="width: 100%; justify-content: center;">Book Nusa Dua Studio →</a>
        </div>
      </div>
    <?php endif; ?>

  <?php else: ?>
    <?php
    $static_locations = [
      ['Uluwatu Studio',  'Cliffside Vibe & Custom Mandala Hub',    'Jalan Labuan Sait No. 43, Pecatu, Uluwatu, Bali 80361',      '10:00 AM - 08:00 PM', 'https://wa.me/6281234567891', '+62 812 3456 7891', 'uluwatu'],
      ['Seminyak Studio', 'High-End Urban Art Sanctuary',           'Jalan Laksmana No. 72B, Seminyak, Kuta, Bali 80361',         '10:00 AM - 08:00 PM', 'https://wa.me/6281234567892', '+62 812 3456 7892', 'seminyak'],
      ['Ubud Studio',     'Jungle Retreat & Sacred Art Studio',     'Jalan Raya Ubud No. 18, Ubud, Gianyar, Bali 80571',          '10:00 AM - 08:00 PM', 'https://wa.me/6281234567893', '+62 812 3456 7893', 'ubud'],
      ['Canggu Studio',   'Beachside Vibe & Bold Blackwork Center', 'Jalan Batu Bolong No. 58, Canggu, Kuta Utara, Bali 80361',   '10:00 AM - 08:00 PM', 'https://wa.me/6281234567894', '+62 812 3456 7894', 'canggu'],
      ['Nusa Dua Studio', '', 'Jl. Nusa Dua, Benoa, Kec. Kuta Sel., Kabupaten Badung, Bali 80362', '10:00 AM - 10:00 PM', 'https://wa.me/6285190554335', '+62 851 9055 4335', 'nusa-dua-studio'],
    ];
    foreach($static_locations as $loc): ?>
    <div class="location-card fade-up visible">
      <div class="location-card-info">
        <h3><?php echo esc_html($loc[0]); ?></h3>
        <p style="color: var(--accent); font-size: 0.75rem; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 20px; font-weight: 600;"><?php echo esc_html($loc[1]); ?></p>
        <div class="location-meta-list">
          <div class="location-meta-item">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <span><?php echo esc_html($loc[2]); ?></span>
          </div>
          <div class="location-meta-item">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <span>Open Daily: <strong><?php echo esc_html($loc[3]); ?></strong></span>
          </div>
          <div class="location-meta-item">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <span>WhatsApp Enquiry: <strong><a href="<?php echo esc_url($loc[4]); ?>" target="_blank" rel="noopener"><?php echo esc_html($loc[5]); ?></a></strong></span>
          </div>
        </div>
        <a href="<?php echo esc_url( home_url('/contact') . '?location=' . $loc[6] ); ?>" class="btn btn-primary" style="width: 100%; justify-content: center;">Book <?php echo esc_html($loc[0]); ?> →</a>
      </div>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>

</div>
</div>
</section>

<?php get_footer(); ?>

