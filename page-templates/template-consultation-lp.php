<?php
/**
 * Template Name: Consultation Landing Page
 *
 * Free-consultation landing page (fine line tattoos), rebuilt to match the
 * current site design. Replaces the old Elementor Canvas version.
 *
 * Assets (CSS, JS, images, videos) live in /lp-consultation/ in this theme.
 * Copy is fixed in this file. The enquiry form is Gravity Form ID 2.
 *
 * @package siteorigin-corp-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$qi_lp_dir     = get_stylesheet_directory() . '/lp-consultation';
$qi_lp_uri     = get_stylesheet_directory_uri() . '/lp-consultation';
$qi_uploads    = content_url( '/uploads' );
$qi_home_id    = (int) get_option( 'page_on_front' );
$qi_form_code  = '[gravityform id="2" title="false" description="false" ajax="true"]';
$qi_wiser_id   = '69b97ad565c7b9121f37a755';
$qi_dm_link    = 'https://ig.me/m/quietinkstudio/';

/*
 * Photo reviews: the newest 5-star Google reviews that include a photo, per
 * studio, read from WiserReview (the same account as the embed above).
 * Slug => array( label, Google location id ). A slug that matches a location
 * tab in [global_testimonials] is shown when that tab is selected.
 */
$qi_wiser_ws      = '7hkmmmkf4f2';
$qi_wiser_gmb     = 'accounts/110675036373917567418/locations/';
$qi_wiser_media   = 'https://embed.wiserreview.com/review-media/';
$qi_wiser_studios = array(
	'canggu'    => array( 'Canggu', '11783583965779524366' ),
	'uluwatu'   => array( 'Uluwatu', '6944429005642186124' ),
	'ubud'      => array( 'Ubud', '11100397586635654668' ),
	'pererenan' => array( 'Pererenan', '7324233825509025159' ),
);

/* Returns a flat list of review cards. Cached 12 hours; on failure the last good list is reused. */
$qi_get_photo_reviews = function () use ( $qi_wiser_ws, $qi_wiser_gmb, $qi_wiser_media, $qi_wiser_studios ) {
	$cache_key = 'qi_lp_photo_reviews_v1';
	$cached    = get_transient( $cache_key );
	if ( is_array( $cached ) ) {
		return $cached;
	}

	$per_studio = 8;
	$by_studio  = array();
	$failed     = false;

	foreach ( $qi_wiser_studios as $slug => $studio ) {
		$response = wp_remote_post(
			'https://rs.wiserreview.com/api/nextPageRvw',
			array(
				'timeout' => 6,
				'headers' => array( 'Content-Type' => 'application/json' ),
				'body'    => wp_json_encode(
					array(
						'pageSize'  => 12,
						'pageNo'    => 1,
						'wsid'      => $qi_wiser_ws,
						'sort'      => 'pictures-first',
						'objWidget' => array(
							'ihwc'    => true,
							'ihwi'    => false,
							'mnrt'    => 5,
							'wdtyp'   => 'carousel',
							'exkw'    => array(),
							'inkw'    => array(),
							'arrwsid' => array(),
							'dsi'     => array(
								array(
									'inm'  => 'googlemybusiness',
									'pgid' => $qi_wiser_gmb . $studio[1],
									'name' => 'Google',
								),
							),
						),
					)
				),
			)
		);

		if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			$failed = true;
			break;
		}

		$json = json_decode( wp_remote_retrieve_body( $response ), true );
		$rows = ( is_array( $json ) && isset( $json['data'] ) && is_array( $json['data'] ) ) ? $json['data'] : array();
		$by_studio[ $slug ] = array();

		foreach ( $rows as $row ) {
			if ( count( $by_studio[ $slug ] ) >= $per_studio ) {
				break;
			}
			if ( ! is_array( $row ) || empty( $row['arrimg'] ) || ! is_array( $row['arrimg'] ) ) {
				continue;
			}
			$image = is_string( $row['arrimg'][0] ) ? $row['arrimg'][0] : '';
			if ( ! preg_match( '/^[A-Za-z0-9._-]+$/', $image ) ) {
				continue;
			}
			if ( isset( $row['rtng'] ) && (int) $row['rtng'] < 5 ) {
				continue;
			}

			/* "Lily Hird" becomes "Lily H." */
			$name  = isset( $row['un'] ) ? trim( wp_strip_all_tags( (string) $row['un'] ) ) : '';
			$parts = preg_split( '/\s+/', $name );
			if ( is_array( $parts ) && count( $parts ) > 1 && preg_match( '/^\pL/u', end( $parts ) ) ) {
				$last    = end( $parts );
				$initial = function_exists( 'mb_substr' ) ? mb_strtoupper( mb_substr( $last, 0, 1 ) ) : strtoupper( substr( $last, 0, 1 ) );
				$name    = $parts[0] . ' ' . $initial . '.';
			}
			if ( '' === $name ) {
				$name = 'Google reviewer';
			}

			$text = isset( $row['rtxt'] ) ? (string) $row['rtxt'] : '';
			$text = preg_replace( '/\{\{[^}]*\}\}/', '', $text );
			$text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $text ) ) );

			$time = isset( $row['cdt'] ) ? strtotime( (string) $row['cdt'] ) : false;

			$by_studio[ $slug ][] = array(
				'studio' => $slug,
				'label'  => $studio[0],
				'name'   => $name,
				'text'   => $text,
				'date'   => $time ? date_i18n( 'j M Y', $time ) : '',
				'img'    => $qi_wiser_media . $qi_wiser_ws . '/' . $image,
			);
		}
	}

	/* Interleave the studios so the "all studios" view is a mix; the first 4 of each are in it. */
	$cards = array();
	if ( ! $failed ) {
		for ( $i = 0; $i < $per_studio; $i++ ) {
			foreach ( $by_studio as $list ) {
				if ( isset( $list[ $i ] ) ) {
					$card        = $list[ $i ];
					$card['mix'] = ( $i < 4 );
					$cards[]     = $card;
				}
			}
		}
	}

	if ( count( $cards ) >= 4 ) {
		set_transient( $cache_key, $cards, 12 * HOUR_IN_SECONDS );
		update_option( $cache_key . '_last', $cards, false );
		return $cards;
	}

	/* WiserReview unreachable or empty: reuse the last good list and retry in 15 minutes. */
	$last  = get_option( $cache_key . '_last' );
	$cards = is_array( $last ) ? $last : array();
	set_transient( $cache_key, $cards, 15 * MINUTE_IN_SECONDS );
	return $cards;
};
$qi_photo_reviews = $qi_get_photo_reviews();

/* Page-only stylesheet and script. */
add_action(
	'wp_enqueue_scripts',
	function () use ( $qi_lp_dir, $qi_lp_uri ) {
		$css_ver = file_exists( $qi_lp_dir . '/lp.css' ) ? filemtime( $qi_lp_dir . '/lp.css' ) : '1';
		$js_ver  = file_exists( $qi_lp_dir . '/lp.js' ) ? filemtime( $qi_lp_dir . '/lp.js' ) : '1';
		wp_enqueue_style( 'qi-lp-consultation', $qi_lp_uri . '/lp.css', array(), $css_ver );
		wp_enqueue_script( 'qi-lp-consultation', $qi_lp_uri . '/lp.js', array(), $js_ver, true );
	},
	20
);

/* Scope hook for the page CSS. */
add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'qi-lp-page';
		return $classes;
	}
);

/* The site header is kept as is, except its button (menu item with the nav-cta class) scrolls to this page's form. */
add_filter(
	'wp_nav_menu_objects',
	function ( $items, $args ) {
		$location = isset( $args->theme_location ) ? $args->theme_location : '';
		if ( ! in_array( $location, array( 'quietink-primary', 'menu-1' ), true ) ) {
			return $items;
		}
		foreach ( $items as $item ) {
			if ( ! empty( $item->classes ) && in_array( 'nav-cta', (array) $item->classes, true ) ) {
				$item->url    = '#form';
				$item->target = '';
				$item->xfn    = '';
			}
		}
		return $items;
	},
	10,
	2
);

/* Hygiene section content is read from the Home page so the two stay in sync. */
$qi_hyg = function ( $name, $fallback ) use ( $qi_home_id ) {
	$value = ( function_exists( 'get_field' ) && $qi_home_id ) ? get_field( $name, $qi_home_id ) : '';
	return $value ? $value : $fallback;
};
/* Hero eyebrow and corner badge also come from the Home page. */
$qi_hero_eyebrow = $qi_hyg( 'hero_eyebrow', 'Canggu &middot; Uluwatu &middot; Ubud &middot; Seminyak &middot; Lombok <span class="walkins"><i>&middot;</i> Walk-ins Welcome</span>' );
$qi_hero_star    = $qi_hyg( 'hero_badge_star', '★' );
$qi_hero_badge   = $qi_hyg( 'hero_badge_label', "Bali's #1\nStudio" );

$qi_hyg_img = $qi_hyg( 'hygiene_image', '' );
if ( is_array( $qi_hyg_img ) ) {
	$qi_hyg_img = isset( $qi_hyg_img['url'] ) ? $qi_hyg_img['url'] : '';
} elseif ( is_numeric( $qi_hyg_img ) ) {
	$qi_hyg_img = wp_get_attachment_url( $qi_hyg_img );
}
if ( ! $qi_hyg_img ) {
	$qi_hyg_img = trailingslashit( get_stylesheet_directory_uri() ) . 'images/hygiene-content-image2.jpg';
}
$qi_hyg_points = ( function_exists( 'get_field' ) && $qi_home_id ) ? get_field( 'hygiene_points', $qi_home_id ) : array();
$qi_check_svg  = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>';
$qi_chevron    = '<span class="faq-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="20" height="20"><polyline points="6 9 12 15 18 9"/></svg></span>';

get_header();
?>
</div><!-- .corp-container -->
</div><!-- #content -->

<main class="qi-lp" id="qi-lp">

<!-- ========== HERO ========== -->
<section class="hero qi-lp-hero" id="hero">
  <div class="hero-bg"><img src="<?php echo esc_url( $qi_uploads ); ?>/2026/03/Quiet-INK-Studio-Header-Image.png" alt="Inside Quiet Ink Studio, Bali" class="hero-img loaded" fetchpriority="high" data-no-lazy="1"></div>
  <div class="hero-overlay"></div>

  <div class="hero-top-rule"></div>
  <div class="hero-side-left">Bali born - Trusted by thousands</div>
  <div class="hero-side-right">Fine Line Specialists</div>

  <div class="hero-corner-badge">
    <div class="cb-num"><?php echo esc_html( $qi_hero_star ); ?></div>
    <div class="cb-label"><?php echo nl2br( esc_html( $qi_hero_badge ) ); ?></div>
  </div>

  <div class="hero-center-content fade-up visible">
    <div class="hero-eyebrow-row">
      <span class="hero-eyebrow-text"><?php echo wp_kses_post( $qi_hero_eyebrow ); ?></span>
    </div>

    <h1 class="hero-mega-h1 qi-lp-hero-title">
      <span class="hm-solid">Planning Bali?</span>
      <span class="hm-outline">Plan your tattoo too.</span>
      <span class="hm-small">Because not all fine line tattoos age gracefully.</span>
    </h1>

    <div class="hero-center-rule">
      <span></span><i>&#10022;</i><span></span>
    </div>

    <p class="hero-sub-text qi-lp-hero-sub">Book a free in-person consultation at Quiet Ink Studio. 17,000+ tattoos later, we know how to make fine lines stay fine.</p>

    <div class="hero-cta-row">
      <a href="#form" class="btn btn-outline">Book Now &rarr;</a>
    </div>

    <p class="qi-lp-hero-ps">PS you&rsquo;ll get our 10-page flash lookbook of the fine line tattoos trending in Bali right now.</p>
  </div>

  <?php /* QI-LP:hero-stats */ quietink_render_hero_stats(); ?>
</section>

<?php /* QI-LP:trust-bar */ quietink_render_trust_bar(); ?>

<!-- ========== UGC VIDEOS ========== -->
<section class="qi-lp-ugc section-pad" id="real-clients">
  <div class="container">
    <p class="section-eyebrow text-center reveal-up">Real Clients. Real Ink.</p>
    <h2 class="section-title text-center reveal-up delay-1">See It Before You Book</h2>
    <p class="section-sub text-center reveal-up delay-2">Straight from our studios. Tap a clip to watch.</p>

    <div class="qi-lp-ugc-track reveal-up delay-2">
      <!-- QI-LP:ugc-cards:start -->
      <div class="qi-lp-ugc-card">
        <video playsinline preload="none" poster="<?php echo esc_url( $qi_lp_uri ); ?>/video/ugc-1.jpg" src="<?php echo esc_url( $qi_lp_uri ); ?>/video/ugc-1.mp4"></video>
        <button type="button" class="qi-lp-ugc-play" aria-label="Play video"><svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg></button>
      </div>
      <div class="qi-lp-ugc-card">
        <video playsinline preload="none" poster="<?php echo esc_url( $qi_lp_uri ); ?>/video/ugc-2.jpg" src="<?php echo esc_url( $qi_lp_uri ); ?>/video/ugc-2.mp4"></video>
        <button type="button" class="qi-lp-ugc-play" aria-label="Play video"><svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg></button>
      </div>
      <div class="qi-lp-ugc-card">
        <video playsinline preload="none" poster="<?php echo esc_url( $qi_lp_uri ); ?>/video/ugc-3.jpg" src="<?php echo esc_url( $qi_lp_uri ); ?>/video/ugc-3.mp4"></video>
        <button type="button" class="qi-lp-ugc-play" aria-label="Play video"><svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg></button>
      </div>
      <div class="qi-lp-ugc-card">
        <video playsinline preload="none" poster="<?php echo esc_url( $qi_lp_uri ); ?>/video/ugc-4.jpg" src="<?php echo esc_url( $qi_lp_uri ); ?>/video/ugc-4.mp4"></video>
        <button type="button" class="qi-lp-ugc-play" aria-label="Play video"><svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg></button>
      </div>
      <!-- QI-LP:ugc-cards:end -->
    </div>

    <div class="qi-lp-cta-row">
      <a href="#form" class="btn-primary">Book Your Free Consultation &rarr;</a>
    </div>
  </div>
</section>

<!-- ========== GOOGLE REVIEWS (location tabs + photo reviews) ========== -->
<div class="qi-lp-reviews">
  <?php /* QI-LP:reviews */ echo do_shortcode( '[global_testimonials]' ); ?>

  <!-- QI-LP:photo-reviews:start -->
  <?php if ( ! empty( $qi_photo_reviews ) ) : ?>
  <section class="qi-lp-pr" id="photo-reviews" aria-label="Photo reviews">
    <div class="container">
      <div class="qi-lp-pr-head">
        <p class="qi-lp-pr-label">Photo reviews <span class="qi-lp-pr-scope">from all studios</span></p>
        <div class="qi-lp-pr-nav">
          <button type="button" class="qi-lp-pr-arrow" data-dir="-1" aria-label="Previous photo reviews"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="18" height="18" aria-hidden="true"><polyline points="15 6 9 12 15 18"/></svg></button>
          <button type="button" class="qi-lp-pr-arrow" data-dir="1" aria-label="Next photo reviews"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="18" height="18" aria-hidden="true"><polyline points="9 6 15 12 9 18"/></svg></button>
        </div>
      </div>
    </div>
    <div class="qi-lp-pr-rail">
      <?php foreach ( $qi_photo_reviews as $qi_pr ) : ?>
      <article class="qi-lp-pr-card" data-studio="<?php echo esc_attr( $qi_pr['studio'] ); ?>" data-label="<?php echo esc_attr( $qi_pr['label'] ); ?>"<?php echo empty( $qi_pr['mix'] ) ? ' hidden' : ' data-mix="1"'; ?>>
        <img src="<?php echo esc_url( $qi_pr['img'] ); ?>" alt="<?php echo esc_attr( 'Tattoo photo from a Google review of Quiet Ink Studio ' . $qi_pr['label'] ); ?>" loading="lazy" decoding="async" width="400" height="500">
        <span class="qi-lp-pr-tag"><?php echo esc_html( $qi_pr['label'] ); ?></span>
        <div class="qi-lp-pr-body">
          <div class="qi-lp-pr-rating">
            <span class="qi-lp-pr-stars" role="img" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
            <svg class="qi-lp-pr-g" viewBox="0 0 48 48" width="16" height="16" role="img" aria-label="Google review"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>
          </div>
          <?php if ( '' !== $qi_pr['text'] ) : ?>
          <p class="qi-lp-pr-text"><?php echo esc_html( $qi_pr['text'] ); ?></p>
          <button type="button" class="qi-lp-pr-more" aria-expanded="false" hidden>Read more</button>
          <?php endif; ?>
          <p class="qi-lp-pr-meta"><strong><?php echo esc_html( $qi_pr['name'] ); ?></strong><?php echo $qi_pr['date'] ? ' &middot; ' . esc_html( $qi_pr['date'] ) : ''; ?></p>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </section>
  <?php else : ?>
  <section class="qi-lp-review-photos">
    <div class="container">
      <p class="qi-lp-review-photos-label">Photo reviews from all studios</p>
      <script async src="https://embed.wiserreview.com/embed/<?php echo esc_attr( $qi_wiser_id ); ?>/widget.js"></script>
      <div data-type="carousel" class="wiser_review_carousel" data-id="<?php echo esc_attr( $qi_wiser_id ); ?>"></div>
    </div>
  </section>
  <?php endif; ?>
  <!-- QI-LP:photo-reviews:end -->
</div>

<!-- ========== COMPARE: THEIR WORK vs OUR WORK ========== -->
<section class="qi-lp-compare-section section-pad" id="compare">
  <div class="container">
    <p class="section-eyebrow text-center reveal-up">Drag To Compare</p>
    <h2 class="section-title text-center reveal-up delay-1">Will your fine line tattoo stay fine?</h2>
    <p class="section-sub text-center reveal-up delay-2">There are over 2,000 tattoo studios in Bali. Some are world-class. Many are not. Even fewer understand fine line tattoos.</p>

    <div class="qi-lp-compare-grid">

      <figure class="qi-lp-compare reveal-up">
        <div class="qi-lp-compare-stage">
          <img class="qi-lp-compare-ours" src="<?php echo esc_url( $qi_lp_uri ); ?>/img/compare-1-ours.jpg" alt="Clean fine line tattoo by Quiet Ink Studio" width="800" height="1000" loading="lazy">
          <img class="qi-lp-compare-theirs" src="<?php echo esc_url( $qi_lp_uri ); ?>/img/compare-1-their.jpg" alt="Fine line tattoo that has blurred" width="800" height="1000" loading="lazy">
          <span class="qi-lp-compare-tag qi-lp-compare-tag--their">Their work</span>
          <span class="qi-lp-compare-tag qi-lp-compare-tag--ours">Our work</span>
          <span class="qi-lp-compare-handle" aria-hidden="true"></span>
          <input class="qi-lp-compare-range" type="range" min="0" max="100" value="50" aria-label="Fine lines blur: drag to compare their work with our work">
        </div>
        <figcaption>Fine lines blur</figcaption>
      </figure>

      <figure class="qi-lp-compare reveal-up delay-1">
        <div class="qi-lp-compare-stage">
          <img class="qi-lp-compare-ours" src="<?php echo esc_url( $qi_lp_uri ); ?>/img/compare-2-ours.jpg" alt="Steady fine line flower tattoo by Quiet Ink Studio" width="800" height="1000" loading="lazy">
          <img class="qi-lp-compare-theirs" src="<?php echo esc_url( $qi_lp_uri ); ?>/img/compare-2-their.jpg" alt="Flower tattoo with shaky outlines" width="800" height="1000" loading="lazy">
          <span class="qi-lp-compare-tag qi-lp-compare-tag--their">Their work</span>
          <span class="qi-lp-compare-tag qi-lp-compare-tag--ours">Our work</span>
          <span class="qi-lp-compare-handle" aria-hidden="true"></span>
          <input class="qi-lp-compare-range" type="range" min="0" max="100" value="50" aria-label="Shaky lines show: drag to compare their work with our work">
        </div>
        <figcaption>Shaky lines show</figcaption>
      </figure>

      <figure class="qi-lp-compare reveal-up delay-2">
        <div class="qi-lp-compare-stage">
          <img class="qi-lp-compare-ours" src="<?php echo esc_url( $qi_lp_uri ); ?>/img/compare-3-ours.jpg" alt="Readable fine line script tattoo by Quiet Ink Studio" width="800" height="1000" loading="lazy">
          <img class="qi-lp-compare-theirs" src="<?php echo esc_url( $qi_lp_uri ); ?>/img/compare-3-their.jpg" alt="Script tattoo that has become unreadable" width="800" height="1000" loading="lazy">
          <span class="qi-lp-compare-tag qi-lp-compare-tag--their">Their work</span>
          <span class="qi-lp-compare-tag qi-lp-compare-tag--ours">Our work</span>
          <span class="qi-lp-compare-handle" aria-hidden="true"></span>
          <input class="qi-lp-compare-range" type="range" min="0" max="100" value="50" aria-label="Unreadable: drag to compare their work with our work">
        </div>
        <figcaption>Unreadable</figcaption>
      </figure>

      <figure class="qi-lp-compare reveal-up">
        <div class="qi-lp-compare-stage">
          <img class="qi-lp-compare-ours" src="<?php echo esc_url( $qi_lp_uri ); ?>/img/compare-4-ours.jpg" alt="Detailed fine line butterfly tattoo by Quiet Ink Studio" width="800" height="1000" loading="lazy">
          <img class="qi-lp-compare-theirs" src="<?php echo esc_url( $qi_lp_uri ); ?>/img/compare-4-their.jpg" alt="Tattoo where the fine details have disappeared" width="800" height="1000" loading="lazy">
          <span class="qi-lp-compare-tag qi-lp-compare-tag--their">Their work</span>
          <span class="qi-lp-compare-tag qi-lp-compare-tag--ours">Our work</span>
          <span class="qi-lp-compare-handle" aria-hidden="true"></span>
          <input class="qi-lp-compare-range" type="range" min="0" max="100" value="50" aria-label="Details disappear: drag to compare their work with our work">
        </div>
        <figcaption>Details disappear</figcaption>
      </figure>

      <figure class="qi-lp-compare reveal-up delay-1">
        <div class="qi-lp-compare-stage">
          <img class="qi-lp-compare-ours" src="<?php echo esc_url( $qi_lp_uri ); ?>/img/compare-5-ours.jpg" alt="Crisp fine line compass tattoo by Quiet Ink Studio" width="800" height="1000" loading="lazy">
          <img class="qi-lp-compare-theirs" src="<?php echo esc_url( $qi_lp_uri ); ?>/img/compare-5-their.jpg" alt="Compass tattoo where the ink has spread" width="800" height="1000" loading="lazy">
          <span class="qi-lp-compare-tag qi-lp-compare-tag--their">Their work</span>
          <span class="qi-lp-compare-tag qi-lp-compare-tag--ours">Our work</span>
          <span class="qi-lp-compare-handle" aria-hidden="true"></span>
          <input class="qi-lp-compare-range" type="range" min="0" max="100" value="50" aria-label="Ink spreads: drag to compare their work with our work">
        </div>
        <figcaption>Ink spreads</figcaption>
      </figure>

      <figure class="qi-lp-compare reveal-up delay-2">
        <div class="qi-lp-compare-stage">
          <img class="qi-lp-compare-ours" src="<?php echo esc_url( $qi_lp_uri ); ?>/img/compare-6-ours.jpg" alt="Fine line pet portrait tattoo by Quiet Ink Studio" width="800" height="1000" loading="lazy">
          <img class="qi-lp-compare-theirs" src="<?php echo esc_url( $qi_lp_uri ); ?>/img/compare-6-their.jpg" alt="Pet portrait tattoo that shows inexperience" width="800" height="1000" loading="lazy">
          <span class="qi-lp-compare-tag qi-lp-compare-tag--their">Their work</span>
          <span class="qi-lp-compare-tag qi-lp-compare-tag--ours">Our work</span>
          <span class="qi-lp-compare-handle" aria-hidden="true"></span>
          <input class="qi-lp-compare-range" type="range" min="0" max="100" value="50" aria-label="Inexperience shows: drag to compare their work with our work">
        </div>
        <figcaption>Inexperience shows</figcaption>
      </figure>

    </div>
  </div>
</section>

<!-- ========== PROOF OVER PROMISES ========== -->
<section class="qi-lp-proof section-pad" id="proof">
  <div class="container">
    <p class="section-eyebrow text-center reveal-up">Why Quiet Ink</p>
    <h2 class="section-title text-center reveal-up delay-1">Proof Over Promises</h2>
    <p class="section-sub text-center reveal-up delay-2">At Quiet Ink Studio, we specialize in the art of fine lines.<br>17,000+ tattoos later, we know how to ink lines that stay fine long after your trip is over.</p>

    <div class="qi-lp-proof-grid">
      <article class="qi-lp-proof-card reveal-up">
        <div class="qi-lp-proof-video">
          <video class="qi-lp-autoplay" muted loop playsinline preload="none" poster="<?php echo esc_url( $qi_lp_uri ); ?>/video/tile-perfect-ink-depth.jpg" aria-label="Perfect ink depth">
            <source src="<?php echo esc_url( $qi_lp_uri ); ?>/video/tile-perfect-ink-depth.mp4" type="video/mp4">
          </video>
        </div>
        <h3>Perfect ink depth</h3>
        <p>Placed in the sweet spot of the skin so the ink doesn&rsquo;t spread over time.</p>
      </article>

      <article class="qi-lp-proof-card reveal-up delay-1">
        <div class="qi-lp-proof-video">
          <video class="qi-lp-autoplay" muted loop playsinline preload="none" poster="<?php echo esc_url( $qi_lp_uri ); ?>/video/tile-ultra-fine-needles.jpg" aria-label="Ultra-fine needles">
            <source src="<?php echo esc_url( $qi_lp_uri ); ?>/video/tile-ultra-fine-needles.mp4" type="video/mp4">
          </video>
        </div>
        <h3>Ultra-fine needles</h3>
        <p>The smallest needles in the world for delicate, feminine detail.</p>
      </article>

      <article class="qi-lp-proof-card reveal-up delay-2">
        <div class="qi-lp-proof-video">
          <video class="qi-lp-autoplay" muted loop playsinline preload="none" poster="<?php echo esc_url( $qi_lp_uri ); ?>/video/tile-designs-that-last.jpg" aria-label="Designs that last">
            <source src="<?php echo esc_url( $qi_lp_uri ); ?>/video/tile-designs-that-last.mp4" type="video/mp4">
          </video>
        </div>
        <h3>Designs that last</h3>
        <p>Balance size and design details that stay clear and readable over years.</p>
      </article>
    </div>

    <p class="qi-lp-proof-outro reveal-up">Because we want you to meet your artist, refine the design together, choose the right placement and enjoy the process of seeing your ideas become ink.</p>

    <div class="qi-lp-cta-row">
      <a href="#form" class="btn btn-outline qi-lp-btn-light">Book Now &rarr;</a>
    </div>
  </div>
</section>

<!-- ========== HYGIENE (content from the Home page) ========== -->
<!-- QI-LP:hygiene:start -->
<section class="hygiene-section section-pad" id="hygiene">
  <div class="container hygiene-grid">
    <div class="hygiene-content reveal-left">
      <p class="section-eyebrow"><?php echo esc_html( $qi_hyg( 'hygiene_eyebrow', 'Health & Safety' ) ); ?></p>
      <h2 class="section-title"><?php echo nl2br( esc_html( $qi_hyg( 'hygiene_title', "Your Safety Is\nOur Priority" ) ) ); ?></h2>
      <p><?php echo esc_html( $qi_hyg( 'hygiene_description', 'At Quiet Ink Studio, we follow the strictest international hygiene protocols to ensure every client receives a safe tattoo experience.' ) ); ?></p>
      <ul class="hygiene-list">
        <?php if ( ! empty( $qi_hyg_points ) && is_array( $qi_hyg_points ) ) : ?>
          <?php foreach ( $qi_hyg_points as $qi_point ) : ?>
            <li>
              <?php echo ! empty( $qi_point['svg_icon'] ) ? $qi_point['svg_icon'] : $qi_check_svg; // phpcs:ignore WordPress.Security.EscapeOutput ?>
              <?php echo esc_html( isset( $qi_point['text'] ) ? $qi_point['text'] : '' ); ?>
            </li>
          <?php endforeach; ?>
        <?php else : ?>
          <li><?php echo $qi_check_svg; // phpcs:ignore WordPress.Security.EscapeOutput ?> Single-use, sterile needles for every session</li>
          <li><?php echo $qi_check_svg; // phpcs:ignore WordPress.Security.EscapeOutput ?> Hospital-grade sterilisation equipment (autoclave)</li>
          <li><?php echo $qi_check_svg; // phpcs:ignore WordPress.Security.EscapeOutput ?> Medical-grade disposable gloves &amp; supplies</li>
          <li><?php echo $qi_check_svg; // phpcs:ignore WordPress.Security.EscapeOutput ?> Premium, certified tattoo inks only</li>
          <li><?php echo $qi_check_svg; // phpcs:ignore WordPress.Security.EscapeOutput ?> Sanitised workstations between every client</li>
        <?php endif; ?>
      </ul>
      <div class="artistry-links flex-btn-row" style="align-items: start;">
        <a href="#form" class="btn-outline">Book Your Free Consultation &rarr;</a>
        <a href="<?php echo esc_url( $qi_hyg( 'hygiene_cta_link_two', 'https://wa.me/message/IN66UKRMLTTMO1' ) ); ?>" target="_blank" rel="noopener" class="btn-primary"><?php echo esc_html( $qi_hyg( 'hygiene_cta_label_two', 'Talk To Us on Whatsapp →' ) ); ?></a>
      </div>
    </div>
    <div class="hygiene-img reveal-right">
      <img src="<?php echo esc_url( $qi_hyg_img ); ?>" alt="Medical-grade hygiene at Quiet Ink Studio Bali" loading="lazy">
      <div class="hygiene-cert-badge">
        <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.4" width="32" height="32"><path d="M24 4l4.5 8.5 9.5 1.5-7 6.5 1.5 9.5L24 25.5 15.5 30l1.5-9.5-7-6.5 9.5-1.5Z"/></svg>
        <span><?php echo nl2br( esc_html( $qi_hyg( 'hygiene_badge_text', "Internationally\nCertified" ) ) ); ?></span>
      </div>
    </div>
  </div>
</section>
<!-- QI-LP:hygiene:end -->

<!-- ========== FAQ ========== -->
<section class="faq-section section-pad" id="faq">
  <div class="container">
    <p class="section-eyebrow text-center reveal-up">FAQ</p>
    <h2 class="section-title text-center reveal-up delay-1">Frequently Asked Questions</h2>
    <p class="section-sub text-center reveal-up delay-2">Everything you need to know before your free consultation at Quiet Ink Studio.</p>

    <div class="faq-list reveal-up delay-3">

      <div class="faq-item active">
        <button type="button" class="faq-question">Where are Quiet Ink Studio locations?<?php echo $qi_chevron; // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
        <div class="faq-answer">
          <p>We have five studios located in Uluwatu, Seminyak, Ubud, Canggu, and Lombok. All studios are open daily from 10AM&ndash;10PM. Walk-ins are welcome at all locations.</p>
          <p>You can choose your preferred location when booking your consultation. But if your plans change so can your location choice.</p>
        </div>
      </div>

      <div class="faq-item">
        <button type="button" class="faq-question">How much do fine line tattoos cost?<?php echo $qi_chevron; // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
        <div class="faq-answer">
          <p>Our minimum tattoo price is:</p>
          <ul>
            <li>700,000 IDR per person</li>
            <li>3 minimum tattoos for 1.5 million IDR per person</li>
          </ul>
          <p>Minimum size reference: approximately 3cm x 3cm.</p>
          <p>Final pricing depends on size, detail, and placement. We confirm everything clearly during your consultation before anything begins.</p>
        </div>
      </div>

      <div class="faq-item">
        <button type="button" class="faq-question">What happens during the free 15-minute consultation?<?php echo $qi_chevron; // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
        <div class="faq-answer">
          <p>You meet your tattoo artist in person. Together you:</p>
          <ul>
            <li>Refine your design</li>
            <li>Adjust size and detail</li>
            <li>Plan the best body placement</li>
            <li>Go over aftercare to protect your tattoo for the long term</li>
          </ul>
          <p>It&rsquo;s relaxed, collaborative, and designed to make sure you love it before it becomes permanent.</p>
        </div>
      </div>

      <div class="faq-item">
        <button type="button" class="faq-question">Do you specialise in fine line tattoos?<?php echo $qi_chevron; // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
        <div class="faq-answer">
          <p>Yes.</p>
          <p>Fine line work requires precision, depth control, spacing, and understanding how skin heals.</p>
          <p>We&rsquo;ve done over 17,000 tattoos and specialise in delicate, single-needle fine line designs.</p>
        </div>
      </div>

      <div class="faq-item">
        <button type="button" class="faq-question">What should I do before my tattoo appointment?<?php echo $qi_chevron; // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
        <div class="faq-answer">
          <ul>
            <li>Avoid alcohol 24 hours before</li>
            <li>Eat before your appointment</li>
            <li>Stay hydrated</li>
            <li>Avoid sunburn on the tattoo area</li>
            <li>Wear comfortable clothing</li>
          </ul>
          <p>We will guide you further during your consultation.</p>
        </div>
      </div>

      <div class="faq-item">
        <button type="button" class="faq-question">What is the healing process like?<?php echo $qi_chevron; // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
        <div class="faq-answer">
          <p>Healing usually takes 2&ndash;4 weeks.</p>
          <p><strong>Days 1&ndash;3</strong><br>Your tattoo may be red and slightly swollen. This is normal. Keep it clean. Avoid soaps at first. Let it dry out.</p>
          <p><strong>Days 4&ndash;7</strong><br>Light peeling or an &ldquo;onion skin&rdquo; layer may appear. Use a small amount of Bepanthen or tattoo aftercare cream twice daily. Do not scratch or pick.</p>
          <p><strong>Days 8&ndash;14</strong><br>Flaking may occur. Avoid direct sun, swimming, and saunas. Keep the area hydrated.</p>
          <p><strong>Days 15&ndash;30</strong><br>Top layers are mostly healed. Continue gentle care if skin feels dry.</p>
          <p>Healing varies by person and skin type.</p>
        </div>
      </div>

      <div class="faq-item">
        <button type="button" class="faq-question">Can I swim or go in the sun after getting tattooed?<?php echo $qi_chevron; // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
        <div class="faq-answer">
          <p>Avoid swimming, saunas, and direct sun exposure during the healing period.</p>
          <p>Bali sun is strong, and UV exposure can affect healing and fine lines. This is why planning your tattoo later in your trip is recommended.</p>
          <p>We actually recommend you always take care of your tattoo with special focus on sun protection from the moment you get your tattoo onwards. Not just during the healing process. That way you can ensure it stays fine for years to come.</p>
        </div>
      </div>

      <div class="faq-item">
        <button type="button" class="faq-question">Can I bring my own design?<?php echo $qi_chevron; // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
        <div class="faq-answer">
          <p>Yes.</p>
          <p>You can bring inspiration images or ideas. We will refine the design together to ensure it works well as a fine line tattoo and will hold up over time.</p>
        </div>
      </div>

      <div class="faq-item">
        <button type="button" class="faq-question">Do fine line tattoos fade or blur?<?php echo $qi_chevron; // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
        <div class="faq-answer">
          <p>Fine line tattoos can blur if:</p>
          <ul>
            <li>Done too small with too much detail</li>
            <li>Placed in thin skin areas</li>
            <li>Done at incorrect depth</li>
          </ul>
          <p>We help you balance the amount of white space between lines so that your fine line tattoo ages with grace. The space between lines ensures any slight thickening after the healing process doesn&rsquo;t affect the readability of your tattoo.</p>
          <p>That&rsquo;s why we plan size, spacing, and placement carefully during your consultation. When done properly, fine lines stay clean and age beautifully.</p>
        </div>
      </div>

      <div class="faq-item">
        <button type="button" class="faq-question">Do you accept walk-ins?<?php echo $qi_chevron; // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
        <div class="faq-answer">
          <p>Yes, when availability allows.</p>
          <p>However, booking a consultation ensures your time, artist, and design are properly planned.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ========== PLANNING GUIDE ========== -->
<section class="qi-lp-guide section-pad" id="guide">
  <div class="container">
    <div class="qi-lp-guide-grid">
      <div class="qi-lp-guide-copy reveal-left">
        <p class="section-eyebrow">Free With Your Consultation</p>
        <h2 class="section-title">The Bali Tattoo Planning Guide</h2>
        <p class="qi-lp-guide-intro">Inside you&rsquo;ll find:</p>
        <ul class="qi-lp-guide-list">
          <li>10-pages of the most requested fine line flash designs trending in 2026</li>
          <li>Inspiration for quotes, florals, symbols, and tiny tattoos our clients are loving right now</li>
          <li>Ideas you can build upon to make your own unique design</li>
          <li>A Bali travel checklist for visiting the island including a few important steps to do before you fly that most people don&rsquo;t find out until they land</li>
        </ul>
        <a href="#form" class="btn-primary">Book &amp; Get The Guide &rarr;</a>
      </div>
      <div class="qi-lp-guide-img reveal-right">
        <img src="<?php echo esc_url( $qi_uploads ); ?>/2026/03/Quiet-INK-Studio-45.png" alt="Pages from the Bali Tattoo Planning Guide" loading="lazy">
      </div>
    </div>
  </div>
</section>

<!-- ========== DM CTA ========== -->
<section class="cta-section qi-lp-dm" id="dm">
  <div class="container">
    <div class="cta-card reveal-up">
      <div class="cta-star">&#10022;</div>
      <h2 class="cta-heading">Want answers right away?</h2>
      <p class="cta-sub">If you don&rsquo;t want to wait for your consultation, send us a DM.</p>
      <ul class="qi-lp-dm-list">
        <li>Your idea</li>
        <li>Where you want it</li>
        <li>When you&rsquo;re in Bali</li>
      </ul>
      <p class="cta-sub">We&rsquo;ll guide you from there.</p>
      <div class="text-center flex-btn-row" style="align-items: center;">
        <a href="<?php echo esc_url( $qi_dm_link ); ?>" target="_blank" rel="noopener" class="btn-primary">Start a Conversation &rarr;</a>
      </div>
    </div>
  </div>
</section>

<!-- ========== BOOKING FORM ========== -->
<section class="qi-lp-form section-pad" id="form">
  <div class="container">
    <div class="qi-lp-form-grid">
      <div class="qi-lp-form-copy reveal-left">
        <p class="section-eyebrow">Free 15-Minute Consultation</p>
        <h2 class="section-title">Plan your tattoo before you fly.</h2>
        <p class="qi-lp-form-lead">Fill out the form and we&rsquo;ll DM on Instagram to lock in your 15 minute in-studio chat.</p>
        <ul class="qi-lp-form-assurances">
          <li><?php echo $qi_check_svg; // phpcs:ignore WordPress.Security.EscapeOutput ?> No obligation</li>
          <li><?php echo $qi_check_svg; // phpcs:ignore WordPress.Security.EscapeOutput ?> No credit card required</li>
          <li><?php echo $qi_check_svg; // phpcs:ignore WordPress.Security.EscapeOutput ?> Consultation in-studio of choice</li>
        </ul>
      </div>
      <div class="qi-lp-form-card reveal-right">
        <!-- QI-LP:form:start -->
        <?php echo do_shortcode( $qi_form_code ); ?>
        <!-- QI-LP:form:end -->
      </div>
    </div>
  </div>
</section>

<!-- ========== INSTAGRAM (global section, same as Home) ========== -->
<?php /* QI-LP:instagram */ get_template_part( 'template-parts/instagram-section' ); ?>

</main>

<?php get_footer(); ?>
