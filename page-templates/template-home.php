<?php
/**
 * Template Name: Home Page
 */

get_header(); ?>

</div><!-- .corp-container -->
</div><!-- #content -->

<?php 
// HERO SECTION FIELDS
$hero_bg = get_quietink_image('hero_bg_image', 'homepage-main-banner1.jpg');
$hero_left_text = get_field('hero_left_vertical_text') ?: 'Bali born - Trusted by thousands';
$hero_right_text = get_field('hero_right_vertical_text') ?: 'Fine Line — Blackwork — Custom';
$hero_star = get_field('hero_badge_star') ?: '★';
$hero_badge_label = get_field('hero_badge_label') ?: "Bali's #1\nStudio";
$hero_eyebrow = get_field('hero_eyebrow') ?: 'Canggu · Uluwatu · Ubud · Seminyak · Walk-ins Welcome';
$hero_title_solid = get_field('hero_title_solid') ?: 'We Ink';
$hero_title_outline = get_field('hero_title_outline') ?: 'Whatever';
$hero_title_small = get_field('hero_title_small') ?: 'You Think';
$hero_subtext = get_field('hero_subtext') ?: 'Premium custom tattoos by world-class artists across multiple studios in Bali. Thousands of 5-star reviews from clients worldwide.';
$hero_cta_label = get_field('hero_cta_label') ?: 'TALK TO OUR TEAM →';
$hero_cta_link = get_field('hero_cta_link') ?: '#gallery-section';
$hero_cta_label_two = get_field('hero_cta_label_two') ?: 'TALK TO OUR TEAM →';
$hero_cta_link_two = get_field('hero_cta_link_two') ?: '#gallery-section';
?>
<!-- HERO -->
<section class="hero" id="hero">
  <div class="hero-bg"><img src="<?php echo esc_url($hero_bg); ?>" alt="Quiet Ink Studio Bali" class="hero-img"></div>
  <div class="hero-overlay"></div>

  <!-- Decorative elements -->
  <div class="hero-top-rule"></div>
  <div class="hero-side-left"><?php echo esc_html($hero_left_text); ?></div>
  <div class="hero-side-right"><?php echo esc_html($hero_right_text); ?></div>

  <!-- Corner badge -->
  <div class="hero-corner-badge">
    <div class="cb-num"><?php echo esc_html($hero_star); ?></div>
    <div class="cb-label"><?php echo nl2br(esc_html($hero_badge_label)); ?></div>
  </div>

  <!-- Centre Content -->
  <div class="hero-center-content fade-up">
    <div class="hero-eyebrow-row">
      <span class="hero-eyebrow-text"><?php echo $hero_eyebrow; ?></span>
    </div>

    <h1 class="hero-mega-h1">
      <span class="hm-solid"><?php echo esc_html($hero_title_solid); ?></span>
      <span class="hm-outline"><?php echo esc_html($hero_title_outline); ?></span>
      <span class="hm-small"><?php echo esc_html($hero_title_small); ?></span>
    </h1>

    <div class="hero-center-rule">
      <span></span><i>✦</i><span></span>
    </div>

    <p class="hero-sub-text"><?php echo esc_html($hero_subtext); ?></p>

		<div class="hero-cta-row">
		  <a href="<?php echo esc_attr($hero_cta_link); ?>" target="_blank"  class="btn btn-outline"><?php echo esc_html($hero_cta_label); ?></a>
		  <a href="<?php echo esc_attr($hero_cta_link_two); ?>" target="_blank" class="btn btn-outline"><?php echo esc_html($hero_cta_label_two); ?></a>
		</div>
  </div>

  <!-- Bottom frosted stats bar -->
  <?php quietink_render_hero_stats(); ?>

  <?php /* PURANA HERO STATS CODE (comment kiya hua)
  <div class="hero-stats-bar">
    <?php if (have_rows('hero_stats')): ?>
        <?php while (have_rows('hero_stats')): the_row(); 
            $stat_num = get_sub_field('number');
            $stat_label = get_sub_field('label');
            ?>
            <div class="hero-stats-bar-item">
              <div class="n"><?php echo esc_html($stat_num); ?></div>
              <div class="l"><?php echo esc_html($stat_label); ?></div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="hero-stats-bar-item"><div class="n">7000+</div><div class="l">5-Star Reviews</div></div>
        <div class="hero-stats-bar-item"><div class="n">35+</div><div class="l">Expert Artists</div></div>
        <div class="hero-stats-bar-item"><div class="n">4</div><div class="l">Studio Locations</div></div>
        <div class="hero-stats-bar-item"><div class="n">10am</div><div class="l">Opens Daily</div></div>
    <?php endif; ?>
  </div>
  */ ?>
</section>

<!-- TRUST BAR -->
<?php quietink_render_trust_bar(); ?>

<?php /* PURANA TRUST BAR CODE (comment kiya hua)
<section class="trust-bar">
<div class="container">
  <?php if (have_rows('trust_items')): ?>
      <?php while (have_rows('trust_items')): the_row(); 
          $trust_text = get_sub_field('text');
          $trust_icon = get_sub_field('svg_icon');
          ?>
          <div class="trust-item">
            <?php echo $trust_icon; ?>
            <?php echo esc_html($trust_text); ?>
          </div>
      <?php endwhile; ?>
  <?php else: ?>
      <div class="trust-item"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg> 7000+ Five-Star Reviews</div>
      <div class="trust-item"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg> Medical-Grade Hygiene</div>
      <div class="trust-item"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg> Multiple Bali Locations</div>
      <div class="trust-item"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg> International Award-Winning Artists</div>
  <?php endif; ?>
</div>
</section>
*/ ?>


<!-- REVIEWS -->
<?php echo do_shortcode('[global_testimonials]'); ?>

<?php
// ABOUT SECTION FIELDS
$about_img = get_quietink_image('about_image', 'About Us.jpeg');
$about_eyebrow = get_field('about_eyebrow');
$about_title = get_field('about_title') ?: "Bali's Most Popular\nTattoo Studio";
$about_text_1 = get_field('about_text_1') ?: "Quiet Ink Studio has earned its reputation as Bali's premier tattoo destination, trusted by thousands of clients from around the world. Our team of highly skilled artists specialises in a wide range of styles — from intricate fine line and geometric designs to bold blackwork and stunning realism.";
$about_text_2 = get_field('about_text_2') ?: "With multiple studio locations across Bali / Indonesia, state-of-the-art equipment, and an unwavering commitment to the highest hygiene standards, we provide a safe, comfortable, and unforgettable tattoo experience every time.";
$about_cta_label = get_field('about_cta_label') ?: 'Talk to Our Team →';
$about_cta_link = get_field('about_cta_link') ?: '#contact';
$about_cta_label_two = get_field('about_cta_label_two') ?: 'Talk To Us on Whatsapp →';
$about_cta_link_two = get_field('about_cta_link_two') ?: 'https://wa.me/message/IN66UKRMLTTMO1';
?>
<!-- ========== ABOUT ========== -->
<section class="about-section section-pad" id="about">
  <div class="about-svg-bg" aria-hidden="true">
    <svg viewBox="0 0 800 600" xmlns="http://www.w3.org/2000/svg">
      <circle cx="400" cy="300" r="280" stroke="#111" stroke-width="0.5" fill="none" opacity="0.06" stroke-dasharray="3 9"/>
      <circle cx="400" cy="300" r="220" stroke="#111" stroke-width="0.4" fill="none" opacity="0.04"/>
      <circle cx="400" cy="300" r="160" stroke="#111" stroke-width="0.5" fill="none" opacity="0.05" stroke-dasharray="1 5"/>
    </svg>
  </div>
  <div class="container about-grid">
    <div class="about-image reveal-left">
      <div class="about-img-frame">
        <img src="<?php echo esc_url($about_img); ?>" alt="Quiet Ink Studio — Bali's Premier Tattoo Studio" />
      </div>
    </div>
    <div class="about-content reveal-right">
      <p class="section-eyebrow"><?php echo esc_html($about_eyebrow); ?></p>
      <h2 class="section-title"><?php echo nl2br(esc_html($about_title)); ?></h2>
     <p class="about-text"><?php echo esc_html($about_text_1); ?></p>

<?php if ($about_text_2 !== strip_tags($about_text_2)) : ?>
    <div class="about-text">
        <?php echo wp_kses_post($about_text_2); ?>
    </div>
<?php else : ?>
    <p class="about-text">
        <?php echo esc_html($about_text_2); ?>
    </p>
<?php endif; ?>
      <div class="about-badges">
        <?php if (have_rows('about_badges')): ?>
            <?php while (have_rows('about_badges')): the_row(); 
                $badge_text = get_sub_field('text');
                $badge_icon = get_sub_field('svg_icon');

                // Agar badge "Five-Star Reviews" wala hai to number global se lo
                if ( stripos( $badge_text, 'Five-Star Reviews' ) !== false ) {
                    $badge_text = preg_replace( '/^\s*[\d,\.]+\+?/', quietink_global_review_count(), $badge_text );
                }
                ?>
                <div class="badge-item">
                  <?php echo $badge_icon; ?>
                  <span><?php echo esc_html($badge_text); ?></span>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="badge-item">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            <span><?php echo esc_html( quietink_global_review_count() ); ?> Five-Star Reviews</span>
            </div>
            <div class="badge-item">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
              <span>Medical-Grade Hygiene</span>
            </div>
            <div class="badge-item">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="10" r="3"/><path d="M12 2a8 8 0 00-8 8c0 5.4 7.05 12.12 7.35 12.4a.94.94 0 001.3 0C12.95 22.12 20 15.4 20 10a8 8 0 00-8-8z"/></svg>
              <span>Multiple Bali Locations</span>
            </div>
            <div class="badge-item">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
              <span>International Award-Winning Artists</span>
            </div>
        <?php endif; ?>
      </div>
	<div class="flex-btn-row">
      <a href="<?php echo esc_attr($about_cta_link); ?>" target="_blank" class="btn-outline"><?php echo esc_html($about_cta_label); ?></a>
	  <a href="<?php echo esc_attr($about_cta_link_two); ?>" target="_blank" class="btn-primary"><?php echo esc_html($about_cta_label_two); ?></a>
	</div>
    </div>
  </div>
</section>

<?php
// PROCESS SECTION FIELDS
$proc_eyebrow = get_field('process_eyebrow') ?: 'FROM IDEA';
$proc_title = get_field('process_title') ?: 'To Ink in 4 Steps';
$proc_sub = get_field('process_sub') ?: "Getting a tattoo shouldn't be complicated.";
$proc_bg = get_stylesheet_directory_uri() . '/images/Background.png';
?>
<!-- ========== PROCESS (4 Steps) ========== -->
<section class="steps-section section-pad" id="process">
  <div class="steps-bg-img" style="background-image:url('<?php echo esc_url($proc_bg); ?>')"></div>
  <div class="container">
    <p class="section-eyebrow text-center reveal-up"><?php echo esc_html($proc_eyebrow); ?></p>
    <h2 class="section-title text-center reveal-up delay-1"><?php echo esc_html($proc_title); ?></h2>
    <p class="section-sub text-center reveal-up delay-2"><?php echo esc_html($proc_sub); ?></p>

    <div class="steps-grid">
      <?php if (have_rows('process_steps')): ?>
          <?php 
          $delay = 0;
          while (have_rows('process_steps')): the_row(); 
              $step_num = get_sub_field('step_number');
              $step_title = get_sub_field('title');
              $step_desc = get_sub_field('description');
              $step_icon = get_sub_field('svg_icon');
              $delay_class = $delay > 0 ? 'delay-' . $delay : '';
              $delay++;
              ?>
              <div class="step-card reveal-up <?php echo $delay_class; ?>">
                <div class="step-icon">
                  <?php echo $step_icon; ?>
                </div>
                <span class="step-number"><?php echo esc_html($step_num); ?></span>
                <h3><?php echo esc_html($step_title); ?></h3>
                <p><?php echo esc_html($step_desc); ?></p>
              </div>
          <?php endwhile; ?>
      <?php else: ?>
          <div class="step-card reveal-up">
            <div class="step-icon">
              <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.2" xmlns="http://www.w3.org/2000/svg">
                <circle cx="24" cy="24" r="21"/>
                <path d="M16 22h16M16 27h10"/>
                <path d="M30 34l4 4"/>
              </svg>
            </div>
            <span class="step-number">01</span>
            <h3>Send Us Your Idea</h3>
            <p>Tell us rough size, photo, word — whatever you have.</p>
          </div>
          <div class="step-card reveal-up delay-1">
            <div class="step-icon">
              <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.2" xmlns="http://www.w3.org/2000/svg">
                <circle cx="24" cy="24" r="21"/>
                <rect x="14" y="16" width="20" height="18" rx="2"/>
                <path d="M14 22h20M20 16v-3M28 16v-3"/>
              </svg>
            </div>
            <span class="step-number">02</span>
            <h3>Book a Date</h3>
            <p>Pick which date, time, and studio suits you best.</p>
          </div>
          <div class="step-card reveal-up delay-2">
            <div class="step-icon">
              <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.2" xmlns="http://www.w3.org/2000/svg">
                <circle cx="24" cy="24" r="21"/>
                <path d="M16 30l4-4 4 4 8-10"/>
              </svg>
            </div>
            <span class="step-number">03</span>
            <h3>Idea to Reality</h3>
            <p>Make your custom design with our skilled artists.</p>
          </div>
          <div class="step-card reveal-up delay-3">
            <div class="step-icon">
              <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.2" xmlns="http://www.w3.org/2000/svg">
                <circle cx="24" cy="24" r="21"/>
                <path d="M24 14v10l6 6"/>
                <circle cx="24" cy="24" r="6" stroke-dasharray="3 3"/>
              </svg>
            </div>
            <span class="step-number">04</span>
            <h3>Tattoo Time</h3>
            <p>Once design, sizing and stencil are perfect — we begin to tattoo.</p>
          </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php
// SERVICES SECTION FIELDS
$serv_eyebrow = get_field('services_eyebrow') ?: 'OUR SERVICES';
$serv_title = get_field('services_title') ?: 'Tattoo Styles We Specialise In';
$serv_sub = get_field('services_sub') ?: 'From subtle fine line pieces to full body coverage, our artists bring your vision to life with precision and artistry.';
$serv_cta_label = get_field('services_cta_label') ?: 'Book Your Session →';
$serv_cta_link = get_field('services_cta_link') ?: '#contact';
$serv_cta_label_two = get_field('services_cta_label_two') ?: 'Talk To Us on Whatsapp →';
$serv_cta_link_two = get_field('services_cta_link_two') ?: 'https://wa.me/message/IN66UKRMLTTMO1';
?>
<!-- ========== SERVICES ========== -->
<section class="services-section section-pad" id="services">
  <!-- Decorative SVG -->
  <div class="services-svg" aria-hidden="true">
    <svg viewBox="0 0 600 600" xmlns="http://www.w3.org/2000/svg">
      <g opacity="0.05">
        <path d="M300,20 L300,580M20,300 L580,300M60,60 L540,540M540,60 L60,540" stroke="#111" stroke-width="0.6" fill="none"/>
        <circle cx="300" cy="300" r="200" stroke="#111" stroke-width="0.6" fill="none"/>
        <circle cx="300" cy="300" r="140" stroke="#111" stroke-width="0.4" fill="none" stroke-dasharray="4 6"/>
        <circle cx="300" cy="300" r="80" stroke="#111" stroke-width="0.6" fill="none"/>
        <circle cx="300" cy="300" r="20" stroke="#111" stroke-width="0.6" fill="none"/>
      </g>
    </svg>
  </div>
  <div class="container">
    <p class="section-eyebrow text-center reveal-up"><?php echo esc_html($serv_eyebrow); ?></p>
    <h2 class="section-title text-center reveal-up delay-1"><?php echo esc_html($serv_title); ?></h2>
    <p class="section-sub text-center reveal-up delay-2"><?php echo esc_html($serv_sub); ?></p>

    <div class="services-grid">
      <?php 
      $all_services = get_field('services_repeater', 'option') ?: [];
      $selected_services = [];
      if (have_rows('services_selection')) {
          while (have_rows('services_selection')) {
              the_row();
              $sel_idx = get_sub_field('service_index');
              $array_idx = intval($sel_idx) - 1;
              if (isset($all_services[$array_idx])) {
                  $selected_services[] = $all_services[$array_idx];
              }
          }
      } else {
          $selected_services = $all_services;
      }
      
      if (!empty($selected_services)):
          $idx = 0;
          foreach ($selected_services as $service):
              $s_title = $service['service_name'];
              $s_desc = $service['service_description'];
              $s_img = $service['service_image'];
              $s_img_url = is_array($s_img) ? $s_img['url'] : ($s_img ? $s_img : '');
              $s_link = !empty($service['button_link']) ? $service['button_link'] : '#contact';
              $s_btn_label = !empty($service['button_label']) ? $service['button_label'] : 'Book This Style →';
              $s_icon = quietink_maybe_decode_svg( !empty($service['service_svg_icon']) ? $service['service_svg_icon'] : '' );
              
              // Dynamic fallback icons
              $s_icons = [
                  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M5 19L19 5M12 5l7 7-7 7-7-7 7-7" opacity="0.5"/><line x1="5" y1="19" x2="19" y2="5"/></svg>',
                  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M12 20h9M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>',
                  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="4"/></svg>',
                  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><rect x="3" y="3" width="18" height="18" rx="2"/><rect x="7" y="7" width="10" height="10" rx="1"/></svg>',
                  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><polygon points="12 2 22 8.5 22 15.5 12 22 2 15.5 2 8.5"/><circle cx="12" cy="12" r="4"/></svg>'
              ];
              $s_icon = !empty($s_icon) ? $s_icon : (isset($s_icons[$idx]) ? $s_icons[$idx] : '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>');
              
              $delay_class = $idx % 3 > 0 ? 'delay-' . ($idx % 3) : '';
              ?>
              <div class="service-card reveal-up <?php echo $delay_class; ?>" data-index="<?php echo $idx; ?>">
                <div class="service-img-wrap">
                  <img src="<?php echo esc_url($s_img_url); ?>" alt="<?php echo esc_attr($s_title); ?> — Quiet Ink Studio" loading="lazy"/>
                  <div class="service-img-overlay">
                    <a href="<?php echo esc_url($s_link); ?>" class="service-book-btn"><?php echo esc_html($s_btn_label); ?></a>
                  </div>
                </div>
                <div class="service-info">
                  <div class="service-icon">
                    <?php echo $s_icon; ?>
                  </div>
                  <h3><?php echo esc_html($s_title); ?></h3>
                  <p><?php echo esc_html($s_desc); ?></p>
                </div>
              </div>
          <?php 
          $idx++;
          endforeach;
      else: ?>
          <!-- Fallback static service cards if repeater is empty -->
          <div class="service-card reveal-up" data-index="0">
            <div class="service-img-wrap">
              <img src="<?php echo esc_url(trailingslashit(get_stylesheet_directory_uri()) . 'images/finelinetattoo.png'); ?>" alt="Fine Line Tattoo Bali — Quiet Ink Studio" loading="lazy"/>
              <div class="service-img-overlay">
                <a href="#contact" class="service-book-btn">Book This Style →</a>
              </div>
            </div>
            <div class="service-info">
              <div class="service-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M5 19L19 5M12 5l7 7-7 7-7-7 7-7z" opacity="0.5"/><line x1="5" y1="19" x2="19" y2="5"/></svg>
              </div>
              <h3>Fine Line</h3>
              <p>Delicate, intricate linework for elegant and minimalist designs. Perfect for those seeking subtle yet stunning body art.</p>
            </div>
          </div>

          <div class="service-card reveal-up delay-1" data-index="1">
            <div class="service-img-wrap">
              <img src="<?php echo esc_url(trailingslashit(get_stylesheet_directory_uri()) . 'images/customtattoos.png'); ?>" alt="Custom Tattoo Bali — Quiet Ink Studio" loading="lazy"/>
              <div class="service-img-overlay">
                <a href="#contact" class="service-book-btn">Book This Style →</a>
              </div>
            </div>
            <div class="service-info">
              <div class="service-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M12 20h9M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
              </div>
              <h3>Custom Tattoos</h3>
              <p>Every piece is uniquely designed in collaboration with you. Our artists create one-of-a-kind tattoos tailored to your vision and style.</p>
            </div>
          </div>

          <div class="service-card reveal-up delay-2" data-index="2">
            <div class="service-img-wrap">
              <img src="<?php echo esc_url(trailingslashit(get_stylesheet_directory_uri()) . 'images/bandgtattoo.jpg'); ?>" alt="Black and Grey Realism Tattoo Bali — Quiet Ink Studio" loading="lazy"/>
              <div class="service-img-overlay">
                <a href="#contact" class="service-book-btn">Book This Style →</a>
              </div>
            </div>
            <div class="service-info">
              <div class="service-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="4"/></svg>
              </div>
              <h3>Black &amp; Grey Realism</h3>
              <p>Photorealistic tattoos with incredible depth and detail. Our realism specialists bring portraits and scenes to life on your skin.</p>
            </div>
          </div>

          <div class="service-card reveal-up" data-index="3">
            <div class="service-img-wrap">
              <img src="<?php echo esc_url(trailingslashit(get_stylesheet_directory_uri()) . 'images/blckwork.jpg'); ?>" alt="Blackwork Tattoo Bali — Quiet Ink Studio" loading="lazy"/>
              <div class="service-img-overlay">
                <a href="#contact" class="service-book-btn">Book This Style →</a>
              </div>
            </div>
            <div class="service-info">
              <div class="service-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><rect x="3" y="3" width="18" height="18" rx="2"/><rect x="7" y="7" width="10" height="10" rx="1"/></svg>
              </div>
              <h3>Blackwork</h3>
              <p>Bold, striking designs using solid black ink. From ornamental patterns to large-scale pieces that make a powerful statement.</p>
            </div>
          </div>

          <div class="service-card reveal-up delay-1" data-index="4">
            <div class="service-img-wrap">
              <img src="<?php echo esc_url(trailingslashit(get_stylesheet_directory_uri()) . 'images/giomatricmandala.png'); ?>" alt="Geometric Mandala Tattoo Bali — Quiet Ink Studio" loading="lazy"/>
              <div class="service-img-overlay">
                <a href="#contact" class="service-book-btn">Book This Style →</a>
              </div>
            </div>
            <div class="service-info">
              <div class="service-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><polygon points="12 2 22 8.5 22 15.5 12 22 2 15.5 2 8.5"/><circle cx="12" cy="12" r="4"/></svg>
              </div>
              <h3>Geometric &amp; Mandala</h3>
              <p>Sacred geometry and mandala designs with mathematical precision. Complex patterns that create mesmerising visual harmony.</p>
            </div>
          </div>

          <div class="service-card reveal-up delay-2" data-index="5">
            <div class="service-img-wrap">
              <img src="<?php echo esc_url(trailingslashit(get_stylesheet_directory_uri()) . 'images/cover-reworks.png'); ?>" alt="Cover Up Tattoo Bali — Quiet Ink Studio" loading="lazy"/>
              <div class="service-img-overlay">
                <a href="#contact" class="service-book-btn">Book This Style →</a>
              </div>
            </div>
            <div class="service-info">
              <div class="service-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M3 12a9 9 0 109 9M3 12V6l3-3m-3 9h6"/></svg>
              </div>
              <h3>Cover-Ups &amp; Reworks</h3>
              <p>Transform old or unwanted tattoos into stunning new artwork. Our artists are experts at creative cover-up solutions.</p>
            </div>
          </div>
      <?php endif; ?>
    </div>
    <div class="text-center flex-btn-row" style="margin-top:3rem;  align-items: center;">
      <a href="<?php echo esc_attr($serv_cta_link); ?>" target="_blank" class="btn btn-outline"><?php echo esc_html($serv_cta_label); ?></a>
      <a href="<?php echo esc_attr($serv_cta_link_two); ?>" target="_blank" class="btn-primary"><?php echo esc_html($serv_cta_label_two); ?></a>
    </div>
  </div>
</section>

<?php
// MARQUEE SECTION
$marquee_text = get_field('marquee_text') ?: 'Masterpieces in the Making';
?>
<!-- ========== MASTERPIECES MARQUEE ========== -->
<section class="marquee-section">
  <div class="marquee-track" aria-hidden="true">
    <span><?php echo esc_html($marquee_text); ?></span>
    <span class="marquee-dot">✦</span>
    <span><?php echo esc_html($marquee_text); ?></span>
    <span class="marquee-dot">✦</span>
    <span><?php echo esc_html($marquee_text); ?></span>
    <span class="marquee-dot">✦</span>
    <span><?php echo esc_html($marquee_text); ?></span>
    <span class="marquee-dot">✦</span>
  </div>
</section>

<?php
// ARTISTRY SECTION FIELDS
$art_img = get_quietink_image('artistry_image', 'Our Process.jpg');
$art_quote = get_field('artistry_quote') ?: 'Where passion meets precision.';
$art_title = get_field('artistry_title') ?: "Artistry\nBeyond Ink";
$art_text_1 = get_field('artistry_text_1') ?: "At Quiet Ink Studio, a tattoo is more than just a design; it's a collaborative journey. We believe in creating bespoke artwork that perfectly captures your vision and translates beautifully onto skin.";
$art_text_2 = get_field('artistry_text_2') ?: "Our process starts with an in-depth consultation. We listen to your ideas, study your references, and then our artists take the lead, sketching and refining until the design is flawless. Every line, every shade, is meticulously planned.";
$art_cta_label = get_field('artistry_cta_label') ?: 'Start Your Journey →';
$art_cta_link = get_field('artistry_cta_link') ?: '#contact';
$artistry_portfolio_label = get_field('artistry_portfolio_label') ?: 'Start Your Journey →';
$artistry_portfolio_link = get_field('artistry_portfolio_link') ?: '#contact';

?>
<!-- ========== OUR PROCESS (Artistry) ========== -->
<section class="artistry-section section-pad">
  <div class="container artistry-grid">
    <div class="artistry-img reveal-left">
      <img src="<?php echo esc_url($art_img); ?>" alt="Quiet Ink Studio — Our Tattoo Process" />
      <div class="artistry-quote-block">
        <span>"<?php echo esc_html($art_quote); ?>"</span>
      </div>
    </div>
    <div class="artistry-content reveal-right">
      <h2 class="section-title"><?php echo nl2br(esc_html($art_title)); ?></h2>
<p><?php echo esc_html($art_text_1); ?></p>

<?php if ($art_text_2 !== strip_tags($art_text_2)) : ?>
    <div class="about-text">
        <?php echo wp_kses_post($art_text_2); ?>
    </div>
<?php else : ?>
    <p><?php echo esc_html($art_text_2); ?></p>
<?php endif; ?>
      <div class="artistry-links flex-btn-row" style="align-items: start;">
        <a href="<?php echo esc_attr($art_cta_link); ?>" target="_blank" class="btn btn-outline"><?php echo esc_html($art_cta_label); ?></a>
        <a href="<?php echo esc_attr($artistry_portfolio_link); ?>" target="_blank"  class="btn-primary"><?php echo esc_html($artistry_portfolio_label); ?></a>
      </div>
    </div>
  </div>
</section>

<?php get_template_part('template-parts/instagram-section'); ?>


<?php
// HYGIENE SECTION FIELDS
$hyg_eyebrow = get_field('hygiene_eyebrow');
$hyg_title = get_field('hygiene_title') ?: "Your Safety Is\nOur Priority";
$hyg_desc = get_field('hygiene_description') ?: 'At Quiet Ink Studio, we follow the strictest international hygiene protocols to ensure every client receives a safe tattoo experience.';
$hyg_img = get_quietink_image('hygiene_image', 'hygiene-content-image2.jpg');
$hyg_badge_text = get_field('hygiene_badge_text') ?: "Internationally\nCertified";
$hyg_cta_label = get_field('hygiene_cta_label') ?: 'Learn More →';
$hyg_cta_link = get_field('hygiene_cta_link') ?: '#faq';
$hyg_cta_label_two = get_field('hygiene_cta_label_two') ?: 'Talk To Us on Whatsapp →';
$hyg_cta_link_two = get_field('hygiene_cta_link_two') ?: 'https://wa.me/message/IN66UKRMLTTMO1';
?>
<!-- ========== HYGIENE ========== -->
<section class="hygiene-section section-pad" id="hygiene">
  <div class="container hygiene-grid">
    <div class="hygiene-content reveal-left">
      <p class="section-eyebrow"><?php echo esc_html($hyg_eyebrow); ?></p>
      <h2 class="section-title"><?php echo nl2br(esc_html($hyg_title)); ?></h2>
      <p><?php echo esc_html($hyg_desc); ?></p>
      <ul class="hygiene-list">
        <?php if (have_rows('hygiene_points')): ?>
            <?php while (have_rows('hygiene_points')): the_row(); 
                $point_text = get_sub_field('text');
                $point_icon = get_sub_field('svg_icon');
                ?>
                <li>
                  <?php echo $point_icon; ?>
                  <?php echo esc_html($point_text); ?>
                </li>
            <?php endwhile; ?>
        <?php else: ?>
            <li>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
              Single-use, sterile needles for every session
            </li>
            <li>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
              Hospital-grade sterilisation equipment (autoclave)
            </li>
            <li>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
              Medical-grade disposable gloves &amp; supplies
            </li>
            <li>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
              Premium, certified tattoo inks only
            </li>
            <li>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
              Sanitised workstations between every client
            </li>
        <?php endif; ?>
      </ul>
		<div class="artistry-links flex-btn-row" style="align-items: start;">
      <a href="<?php echo esc_attr($hyg_cta_link); ?>" target="_blank" class="btn-outline"><?php echo esc_html($hyg_cta_label); ?></a>
	  <a href="<?php echo esc_attr($hyg_cta_link_two); ?>" target="_blank" class="btn-primary"><?php echo esc_html($hyg_cta_label_two); ?></a>
		</div>
     </div>
    <div class="hygiene-img reveal-right">
      <img src="<?php echo esc_url($hyg_img); ?>" alt="Medical-grade hygiene at Quiet Ink Studio Bali" loading="lazy"/>
      <div class="hygiene-cert-badge">
        <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.4" width="32" height="32"><path d="M24 4l4.5 8.5 9.5 1.5-7 6.5 1.5 9.5L24 25.5 15.5 30l1.5-9.5-7-6.5 9.5-1.5Z"/></svg>
        <span><?php echo nl2br(esc_html($hyg_badge_text)); ?></span>
      </div>
    </div>
  </div>
</section>

<?php
// FAQ SECTION FIELDS
$faq_eyebrow = get_field('faq_eyebrow') ?: 'FAQ';
$faq_title = get_field('faq_title') ?: 'Frequently Asked Questions';
$faq_sub = get_field('faq_sub') ?: 'Everything you need to know before your tattoo session at Quiet Ink Studio.';
$faq_cta_label = get_field('faq_cta_label') ?: 'Book Your Session →';
$faq_cta_link = get_field('faq_cta_link') ?: '#contact';
$faq_cta_label_two = get_field('faq_cta_label_two') ?: 'Talk To Us on Whatsapp →';
$faq_cta_link_two = get_field('faq_cta_link_two') ?: 'https://wa.me/message/IN66UKRMLTTMO1';
?>
<!-- ========== FAQ ========== -->
<section class="faq-section section-pad" id="faq">
  <div class="faq-svg" aria-hidden="true">
    <svg viewBox="0 0 500 500" xmlns="http://www.w3.org/2000/svg">
      <g opacity="0.04">
        <circle cx="250" cy="250" r="230" stroke="#111" stroke-width="0.6" fill="none" stroke-dasharray="5 10"/>
        <circle cx="250" cy="250" r="170" stroke="#111" stroke-width="0.4" fill="none"/>
        <circle cx="250" cy="250" r="110" stroke="#111" stroke-width="0.6" fill="none" stroke-dasharray="2 5"/>
        <circle cx="250" cy="250" r="50" stroke="#111" stroke-width="0.4" fill="none"/>
      </g>
    </svg>
  </div>
  <div class="container">
    <p class="section-eyebrow text-center reveal-up"><?php echo esc_html($faq_eyebrow); ?></p>
    <h2 class="section-title text-center reveal-up delay-1"><?php echo esc_html($faq_title); ?></h2>
    <p class="section-sub text-center reveal-up delay-2"><?php echo esc_html($faq_sub); ?></p>

    <div class="faq-list reveal-up delay-3">
      <?php if (have_rows('faq_items')): ?>
          <?php 
          $first = true;
          while (have_rows('faq_items')): the_row(); 
              $q = get_sub_field('question');
              $a = get_sub_field('answer');
              $active_class = $first ? 'active' : '';
              $first = false;
              ?>
              <div class="faq-item <?php echo $active_class; ?>">
                <button class="faq-question">
                  <?php echo esc_html($q); ?>
                  <span class="faq-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="20" height="20"><polyline points="6 9 12 15 18 9"/></svg></span>
                </button>
                <div class="faq-answer">
                  <p><?php echo $a; ?></p>
                </div>
              </div>
          <?php endwhile; ?>
      <?php else: ?>
          <div class="faq-item active">
            <button class="faq-question">
              How do I book a tattoo appointment?
              <span class="faq-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="20" height="20"><polyline points="6 9 12 15 18 9"/></svg></span>
            </button>
            <div class="faq-answer">
              <p>You can book in by messaging us on Instagram (<a href="https://instagram.com/quietinkstudio" target="_blank" rel="noopener">@quietinkstudio</a>), or visiting one of our studios in person. We recommend booking in advance as our artists are in high demand.</p>
            </div>
          </div>

          <div class="faq-item">
            <button class="faq-question">
              How much does a tattoo cost?
              <span class="faq-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="20" height="20"><polyline points="6 9 12 15 18 9"/></svg></span>
            </button>
            <div class="faq-answer">
              <p>Pricing depends on the size, style, complexity, and placement of your tattoo. We offer competitive rates with no compromise on quality. Please contact our team for a personalised quote based on your design idea.</p>
            </div>
          </div>

          <div class="faq-item">
            <button class="faq-question">
              Is it safe to get a tattoo in Bali?
              <span class="faq-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="20" height="20"><polyline points="6 9 12 15 18 9"/></svg></span>
            </button>
            <div class="faq-answer">
              <p>Absolutely — at Quiet Ink Studio. We maintain the strictest international hygiene standards, using single-use sterile needles, hospital-grade autoclave sterilisation, and certified tattoo inks. Your safety is our top priority.</p>
            </div>
          </div>

          <div class="faq-item">
            <button class="faq-question">
              How should I prepare for my tattoo session?
              <span class="faq-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="20" height="20"><polyline points="6 9 12 15 18 9"/></svg></span>
            </button>
            <div class="faq-answer">
              <p>Eat a good meal before your session, stay well hydrated, wear comfortable clothing that gives easy access to the area being tattooed, and avoid alcohol for 24 hours beforehand. Arrive with any reference images or ideas you have in mind.</p>
            </div>
          </div>

          <div class="faq-item">
            <button class="faq-question">
              What tattoo styles do you offer?
              <span class="faq-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="20" height="20"><polyline points="6 9 12 15 18 9"/></svg></span>
            </button>
            <div class="faq-answer">
              <p>We specialise in Fine Line, Custom Tattoos, Black &amp; Grey Realism, Blackwork, Geometric &amp; Mandala, and Cover-Ups &amp; Reworks. Our 35+ artists collectively cover an even wider range — just ask about your specific style.</p>
            </div>
          </div>

          <div class="faq-item">
            <button class="faq-question">
              Where are your studios located?
              <span class="faq-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="20" height="20"><polyline points="6 9 12 15 18 9"/></svg></span>
            </button>
            <div class="faq-answer">
              <p>We have four studios across Bali: Uluwatu, Seminyak, Ubud, and Canggu. All studios are open daily from 10AM–10PM. Walk-ins are welcome at all locations.</p>
            </div>
          </div>
      <?php endif; ?>
    </div>

    <div class="text-center text-center flex-btn-row" style="margin-top:3rem;align-items: center;">
      <a href="<?php echo esc_attr($faq_cta_link); ?>" target="_blank" class="btn btn-outline"><?php echo esc_html($faq_cta_label); ?></a>
	<a href="<?php echo esc_attr($faq_cta_link_two); ?>" target="_blank" class="btn-primary"><?php echo esc_html($faq_cta_label_two); ?></a>
    </div>
  </div>
</section>

<?php
// CTA SECTION FIELDS
$cta_star = get_field('cta_star') ?: '✦';
$cta_heading = get_field('cta_heading') ?: "Ready to get started on\nyour next tattoo?";
$cta_sub = get_field('cta_sub') ?: 'Featuring the best Indonesian male & female artists.';
$cta_label = get_field('cta_button_label') ?: 'Talk to Our Team';
$cta_link = get_field('cta_button_link') ?: 'https://instagram.com/quietinkstudio';
$cta_label_two = get_field('cta_button_label_two') ?: 'Talk To Us on Whatsapp  →';
$cta_link_two = get_field('cta_button_link_two') ?: 'https://wa.me/message/IN66UKRMLTTMO1';
$cta_tagline = get_field('cta_tagline') ?: "LET'S MAKE IT HAPPEN!";
?>
<!-- ========== CTA ========== -->
<section class="cta-section" id="contact">
  <div class="cta-svg-bg" aria-hidden="true">
    <svg viewBox="0 0 1800 500" xmlns="http://www.w3.org/2000/svg">
      <g opacity="0.06">
        <circle cx="900" cy="250" r="400" stroke="#111" stroke-width="0.6" fill="none" stroke-dasharray="4 8"/>
        <circle cx="900" cy="250" r="300" stroke="#111" stroke-width="0.4" fill="none"/>
        <circle cx="900" cy="250" r="200" stroke="#111" stroke-width="0.6" fill="none" stroke-dasharray="2 5"/>
        <path d="M100,500 Q200,350 180,200 Q170,100 220,40" stroke="#111" stroke-width="0.8" fill="none"/>
        <path d="M180,200 Q230,170 270,130" stroke="#111" stroke-width="0.6" fill="none"/>
        <ellipse cx="272" cy="127" rx="15" ry="22" transform="rotate(-25,272,127)" stroke="#111" stroke-width="0.5" fill="none"/>
        <path d="M1700,500 Q1600,350 1620,200 Q1630,100 1580,40" stroke="#111" stroke-width="0.8" fill="none"/>
        <path d="M1620,200 Q1570,170 1530,130" stroke="#111" stroke-width="0.6" fill="none"/>
        <ellipse cx="1528" cy="127" rx="15" ry="22" transform="rotate(25,1528,127)" stroke="#111" stroke-width="0.5" fill="none"/>
      </g>
    </svg>
  </div>
  <div class="container">
    <div class="cta-card reveal-up">
      <div class="cta-star"><?php echo esc_html($cta_star); ?></div>
      <h2 class="cta-heading"><?php echo nl2br(esc_html($cta_heading)); ?></h2>
      <p class="cta-sub"><?php echo esc_html($cta_sub); ?></p>
		<div class="text-center text-center flex-btn-row" style="align-items: center;">
       <a href="<?php echo esc_url($cta_link); ?>" target="_blank" rel="noopener" class="btn-primary"><?php echo esc_html($cta_label); ?></a>
	   <a href="<?php echo esc_url($cta_link_two); ?>" target="_blank" rel="noopener" class="btn-primary"><?php echo esc_html($cta_label_two); ?></a>
       <p class="cta-tagline"><?php echo esc_html($cta_tagline); ?></p>
    </div>
  </div>
</section>

<?php get_footer(); ?>
