<?php
/**
 * Template Name: Contact Page
 *
 * All contact info fields are stored on THIS page (not in Theme Global Settings).
 * Edit them via Pages → Contact → Contact Info tab in the backend.
 *
 * @package siteorigin-corp-child
 */

get_header();
?>
</div><!-- .corp-container -->
</div><!-- #content -->

<!-- ========== INNER HERO ========== -->
<?php
$banner_img = get_quietink_image( 'contact_banner_image', 'homepage-main-banner.jpg' );
$cta_link_1  = get_field( 'banner_cta_link_1' ) ?: 'https://www.instagram.com/quietinkstudio/';
$cta_label_1 = get_field( 'banner_cta_label_1' ) ?: 'Talk To Us on Instagram →';
$cta_link_2  = get_field( 'banner_cta_link_2' ) ?: 'https://wa.me/message/IN66UKRMLTTMO1';
$cta_label_2 = get_field( 'banner_cta_label_2' ) ?: 'Talk To Us on Whatsapp →';
?>
<section class="inner-hero" style="background-image: url('<?php echo esc_url( $banner_img ); ?>');">
  <div class="container">
    <div class="fade-up visible">
      <h1><?php echo wp_kses_post( get_field('contact_hero_heading') ?: 'Book <span>A Session</span>' ); ?></h1>
      <div class="breadcrumbs">
        <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a>
        <span>/</span>
        <span><?php echo esc_html( get_field('contact_breadcrumb_label') ?: 'Contact & Booking' ); ?></span>
      </div>
      <div class="hero-cta-row">
		  <a href="<?php echo esc_url( $cta_link_1 ); ?>" target="_blank" class="btn btn-outline"><?php echo esc_html( $cta_label_1 ); ?></a>
		  <a href="<?php echo esc_url( $cta_link_2 ); ?>" target="_blank" class="btn btn-outline"><?php echo esc_html( $cta_label_2 ); ?></a>
		</div>
    </div>
  </div>
</section>

<!-- ========== CONTACT HUB ========== -->
<?php
// Read all contact info from THIS page's ACF fields
$info_label    = get_field('contact_info_label')    ?: 'Get In Touch';
$info_title    = get_field('contact_info_title')    ?: "Let's Connect";
$info_intro    = get_field('contact_info_intro')    ?: "Our booking coordinators are standing by to guide you through your conceptual design process. Whether you have a fully formed backpiece sketch or just a vague fine line concept, we help match you with the absolute perfect artist specialty across our Bali locations.";
$contact_email     = get_field('contact_email')        ?: 'info@quietinkstudio.com';
$contact_wa_url    = get_field('contact_whatsapp_url') ?: 'https://wa.me/6281234567890';
$contact_wa_text   = get_field('contact_whatsapp_display') ?: '+62 812 3456 7890';
$contact_hours     = get_field('contact_studio_hours') ?: 'Open Daily: 10:00 AM - 08:00 PM (All Locations)';
$contact_side_img  = get_quietink_image('contact_side_image', 'form-img.jpg');
$form_title        = get_field('contact_form_title')   ?: 'Book Your Session';
$form_subtitle     = get_field('contact_form_subtitle') ?: "Describe your tattoo concept below, attach reference files, and we'll reply with a custom quote within 24 hours.";
$form_shortcode    = get_field('contact_form_shortcode');
?>
<section class="contact section-pad light-section" id="contact-section">
<div class="container" style="grid-template-columns: 1fr 1.2fr; gap: 60px;">

  <!-- Left: Contact Channels & Info -->
  <div class="fade-up visible" style="order: 1;">
    <div class="section-label"><?php echo esc_html( $info_label ); ?></div>
    <h2 class="section-title" style="margin-bottom: 24px;"><?php echo esc_html( $info_title ); ?></h2>
    <p class="section-text" style="margin-bottom: 30px; font-size: 1.05rem; line-height: 1.8;"><?php echo esc_html( $info_intro ); ?></p>

    <div style="display: flex; flex-direction: column; gap: 24px; margin-bottom: 40px;">

      <!-- Email -->
      <div style="display: flex; gap: 16px; align-items: flex-start;">
        <div style="background: rgba(212,175,55,.1); width: 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent);"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        </div>
        <div>
          <h4 style="font-family: var(--font-display); font-size: 1.1rem; color: var(--black); text-transform: uppercase; letter-spacing: 1px;">Email Support</h4>
          <p style="color: var(--gunmetal); font-size: 0.95rem; margin-top: 2px;"><a href="mailto:<?php echo esc_attr( $contact_email ); ?>"><?php echo esc_html( $contact_email ); ?></a></p>
        </div>
      </div>

      <!-- WhatsApp -->
      <div style="display: flex; gap: 16px; align-items: flex-start;">
        <div style="background: rgba(212,175,55,.1); width: 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent);"><rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/></svg>
        </div>
        <div>
          <h4 style="font-family: var(--font-display); font-size: 1.1rem; color: var(--black); text-transform: uppercase; letter-spacing: 1px;">WhatsApp Direct</h4>
          <p style="color: var(--gunmetal); font-size: 0.95rem; margin-top: 2px;"><a href="<?php echo esc_url( $contact_wa_url ); ?>" target="_blank"><?php echo esc_html( $contact_wa_text ); ?></a></p>
        </div>
      </div>

      <!-- Hours -->
      <div style="display: flex; gap: 16px; align-items: flex-start;">
        <div style="background: rgba(212,175,55,.1); width: 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent);"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div>
          <h4 style="font-family: var(--font-display); font-size: 1.1rem; color: var(--black); text-transform: uppercase; letter-spacing: 1px;">Studio Hours</h4>
          <p style="color: var(--gunmetal); font-size: 0.95rem; margin-top: 2px;"><?php echo wp_kses_post( $contact_hours ); ?></p>
        </div>
      </div>

    </div>

    <div class="contact-image">
      <img src="<?php echo esc_url( $contact_side_img ); ?>" alt="Safe precision tattooing session in Bali">
    </div>
  </div>

  <!-- Right: Booking Form -->
  <div class="contact-form fade-up visible" style="order: 2;">
    <h3><?php echo esc_html( $form_title ); ?></h3>
    <p><?php echo esc_html( $form_subtitle ); ?></p>
    <div class="flex-btn-row">
      <a href="https://www.instagram.com/quietinkstudio" target="_blank" rel="noopener" class="btn-outline" style="background:#000; color:#fff; display:inline-block; padding:14px 32px; text-decoration:none; border:1px solid #000;">Talk To Us on Instagram →</a>
	  <a href="https://wa.me/message/IN66UKRMLTTMO1" target="_blank" class="btn-primary">Talk To Us on Whatsapp →</a>
	</div>

    <!--<?php if ( !empty($form_shortcode) ) : ?>-->
      <!-- Custom shortcode form -->
    <!--  <div class="acf-shortcode-form-wrap">-->
    <!--    <?php echo do_shortcode( $form_shortcode ); ?>-->
    <!--  </div>-->
  
    <?php endif; ?>
  </div>

</div>
</section>
<!-- ========== old MAP ========== -->
<?php
/* ========== PURANA MAP CODE (disabled, backup ke liye) ==========

<!-- ========== MAP ========== -->
<?php
// Use page-level map override if set, otherwise fall back to Global Map from Theme Global Settings
$map_override = get_field('contact_map_override');
$map_src = '';
if ( !empty($map_override) ) {
    $map_src = quietink_maybe_decode_svg( $map_override );
} else {
    $map_src = quietink_maybe_decode_svg( get_field('map_url', 'option') ) ?: 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15777.589285951328!2d115.1394498!3d-8.6537089!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd239fd94cf21ef%3A0xd06788f8f621627f!2sQuiet%20Ink%20Tattoo%20Studio!5e0!3m2!1sen!2sph!4v1684118711290!5m2!1sen!2sph';
}
?>
<section class="map-section" id="map-section" style="height: 500px;">
  <?php if ( strpos( $map_src, '<iframe' ) !== false ) : ?>
    <?php echo $map_src; ?>
  <?php else : ?>
    <iframe src="<?php echo esc_url( $map_src ); ?>" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
  <?php endif; ?>
</section>

========== PURANA MAP CODE END ========== */
?>

<!-- ========== MAP ========== -->
<?php
$map_override = get_field('contact_map_override');

$qi_locations = array(
  array( 'name' => 'Quiet Ink Studio Canggu',   'lat' => -8.6478, 'lng' => 115.1385, 'addr' => '11 Jalan Anggrek Tibubeneng, Canggu, Bali 80361',                         'link' => 'https://goo.gl/maps/qYUhPyT88WZbN7Qf9' ),
  array( 'name' => 'Quiet Ink Studio Uluwatu',  'lat' => -8.8150, 'lng' => 115.0880, 'addr' => 'Jl. Labuansait No.250, Pecatu, Uluwatu, Bali 80361',                      'link' => 'https://maps.app.goo.gl/okiUVYD8txJvMtfc6' ),
  array( 'name' => 'Quiet Ink Studio Seminyak', 'lat' => -8.6910, 'lng' => 115.1680, 'addr' => 'Jl. Raya Seminyak No.51, Seminyak, Bali 80351',                           'link' => 'https://maps.app.goo.gl/vHzT6quady1L9Frr5' ),
  array( 'name' => 'Quiet Ink Studio Ubud',     'lat' => -8.5160, 'lng' => 115.2600, 'addr' => 'Jl. Monkey Forest No.14, Ubud, Gianyar, Bali 80571',                      'link' => 'https://maps.app.goo.gl/pZsrkqVFd1jwQYXz7' ),
  array( 'name' => 'Quiet Ink Studio Lombok',   'lat' => -8.8960, 'lng' => 116.2790, 'addr' => 'Jl. Raya Kuta, Dusa Baturtii, Kuta, Kec. Pujut, Lombok Tengah, NTB 83573', 'link' => 'https://maps.app.goo.gl/98tYFfRLxzpTKBd78' ),
  // Approximate Nusa Dua district pin; the popup opens Maps with the exact supplied address.
  array( 'name' => 'Quiet Ink Studio Nusa Dua', 'lat' => -8.8006, 'lng' => 115.2240, 'addr' => 'Jl. Nusa Dua, Benoa, Kec. Kuta Sel., Kabupaten Badung, Bali 80362', 'link' => 'https://www.google.com/maps/search/?api=1&query=Quiet+Ink+Studio+Nusa+Dua%2C+Jl.+Nusa+Dua%2C+Benoa%2C+Kec.+Kuta+Sel.%2C+Kabupaten+Badung%2C+Bali+80362' ),
);
?>
<section class="map-section" id="map-section" style="height: 500px; position: relative; z-index: 0; isolation: isolate;">
  <?php if ( ! empty( $map_override ) ) : ?>

    <?php
    $map_src = quietink_maybe_decode_svg( $map_override );
    if ( strpos( $map_src, '<iframe' ) !== false ) {
        echo $map_src;
    } else { ?>
        <iframe src="<?php echo esc_url( $map_src ); ?>" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    <?php } ?>

  <?php else : ?>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
      #qi-locations-map { width:100%; height:100%; background:#000; font-family:inherit; }

      /* Normal: black (#000) & white (#fff) */
      #qi-locations-map .leaflet-darkPane-pane {
        filter: grayscale(1) invert(1) brightness(.85) contrast(1.5);
      }

      /* Colour map: hidden, hover par fade-in */
      #qi-locations-map .leaflet-colorPane-pane { opacity:0; transition:opacity .5s ease; }
      #map-section.qi-hover #qi-locations-map .leaflet-colorPane-pane { opacity:1; }

      /* Pins: normal = white, hover = black */
      .qi-pin svg path   { fill:#fff; stroke:#000; stroke-width:1.5; transition:fill .4s ease, stroke .4s ease; }
      .qi-pin svg circle { fill:#000; transition:fill .4s ease; }
      #map-section.qi-hover .qi-pin svg path   { fill:#000; stroke:#fff; }
      #map-section.qi-hover .qi-pin svg circle { fill:#fff; }

      /* Popup */
      #qi-locations-map .leaflet-popup-content-wrapper,
      #qi-locations-map .leaflet-popup-tip { background:#000; color:#fff; border-radius:4px; }
      #qi-locations-map .leaflet-popup-content a { color:#fff; text-decoration:underline; }
      #qi-locations-map .leaflet-container a.leaflet-popup-close-button { color:#fff; }

      /* Zoom buttons + attribution */
      #qi-locations-map .leaflet-bar a { background:#000; color:#fff; border-bottom:1px solid #fff; }
      #qi-locations-map .leaflet-bar a:hover { background:#fff; color:#000; }
      #qi-locations-map .leaflet-control-attribution { background:rgba(0,0,0,.7); color:#fff; }
      #qi-locations-map .leaflet-control-attribution a { color:#fff; }
    </style>

    <div id="qi-locations-map"></div>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
    (function () {
      var locations = <?php echo wp_json_encode( $qi_locations ); ?>;
      var section = document.getElementById('map-section');

      var map = L.map('qi-locations-map', { scrollWheelZoom: false });

      map.createPane('darkPane');  map.getPane('darkPane').style.zIndex  = 200;
      map.createPane('colorPane'); map.getPane('colorPane').style.zIndex = 201;

      var osm = 'https://tile.openstreetmap.org/{z}/{x}/{y}.png';
      var attr = '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors';

      // Normal: black & white (CSS filter se)
      L.tileLayer(osm, { pane: 'darkPane', attribution: attr, maxZoom: 19 }).addTo(map);

      // Hover: asli colours
      L.tileLayer(osm, { pane: 'colorPane', maxZoom: 19 }).addTo(map);

      var pinSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="30" height="42" viewBox="0 0 30 42">' +
        '<path d="M15 1C7.3 1 1 7.3 1 15c0 10.5 14 26 14 26s14-15.5 14-26C29 7.3 22.7 1 15 1z"/>' +
        '<circle cx="15" cy="15" r="5"/></svg>';
      var pinIcon = L.divIcon({
        className: 'qi-pin', html: pinSvg,
        iconSize: [30, 42], iconAnchor: [15, 42], popupAnchor: [0, -38]
      });

      var points = [];
      locations.forEach(function (l) {
        L.marker([l.lat, l.lng], { icon: pinIcon }).addTo(map).bindPopup(
          '<strong>' + l.name + '</strong><br>' + l.addr +
          '<br><a href="' + l.link + '" target="_blank" rel="noopener">Open in Google Maps</a>'
        );
        points.push([l.lat, l.lng]);
      });
      map.fitBounds(points, { padding: [40, 40] });

      // Hover (desktop) / tap (mobile)
      section.addEventListener('mouseenter', function () { section.classList.add('qi-hover'); });
      section.addEventListener('mouseleave', function () { section.classList.remove('qi-hover'); });
      section.addEventListener('touchstart', function () { section.classList.add('qi-hover'); }, { passive: true });
    })();
    </script>

  <?php endif; ?>
</section>


<?php
get_footer();
