<?php
/**
 * Template Name: Why Us Page
 *
 * @package siteorigin-corp-child
 */

get_header();
?>
</div><!-- .corp-container -->
</div><!-- #content -->

<!-- ========== INNER HERO ========== -->
<?php
$banner_img = get_quietink_image( 'whyus_banner_image', 'gallery-682x1024.jpg' );
$cta_link_1  = get_field( 'banner_cta_link_1' ) ?: 'https://www.instagram.com/quietinkstudio/';
$cta_label_1 = get_field( 'banner_cta_label_1' ) ?: 'Talk To Us on Instagram →';
$cta_link_2  = get_field( 'banner_cta_link_2' ) ?: 'https://wa.me/message/IN66UKRMLTTMO1';
$cta_label_2 = get_field( 'banner_cta_label_2' ) ?: 'Talk To Us on Whatsapp →';
?>
<section class="inner-hero" style="background-image: url('<?php echo esc_url( $banner_img ); ?>');">
  <div class="container">
    <div class="fade-up visible">
      <h1><?php echo wp_kses_post( get_field('whyus_hero_heading') ?: 'Why <span>Choose Us</span>' ); ?></h1>
      <div class="breadcrumbs">
        <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a>
        <span>/</span>
        <span><?php echo esc_html( get_field('whyus_breadcrumb_label') ?: 'The Quiet Ink Difference' ); ?></span>
      </div>
      <div class="hero-cta-row">
		  <a href="<?php echo esc_url( $cta_link_1 ); ?>" target="_blank" class="btn btn-outline"><?php echo esc_html( $cta_label_1 ); ?></a>
		  <a href="<?php echo esc_url( $cta_link_2 ); ?>" target="_blank" class="btn btn-outline"><?php echo esc_html( $cta_label_2 ); ?></a>
		</div>
    </div>
  </div>
</section>

<!-- ========== COMPARISON SECTION ========== -->
<section class="about section-pad light-section custom-section two-grid">
<div class="container">
  <div class="about-content fade-up visible" style="grid-column: 1 / -1; background: none; text-align: center; margin-bottom: 50px;">
    <div class="section-label"><?php echo esc_html( get_field('comparison_label') ?: 'The Distinction' ); ?></div>
    <h2 class="section-title"><?php echo esc_html( get_field('comparison_title') ?: 'The Quiet Ink Experience vs. Standard Shops' ); ?></h2>
    <p class="section-text" style="margin: 0 auto;"><?php echo esc_html( get_field('comparison_subtitle') ?: "Getting tattooed shouldn't feel like a gamble. We have elevated our studio standards to provide a luxury experience that prioritizes your comfort, style, and absolute health safety." ); ?></p>
  </div>

  <!-- Quiet Ink Column -->
  <div style="grid-column: 1; background: #f5f6f8; border: 1px solid rgba(0,0,0,.06); padding: 40px; border-radius: 4px;" class="fade-up visible">
    <h3 style="font-family: var(--font-display); font-size: 1.8rem; color:var(--silver); margin-bottom: 24px; text-transform: uppercase; letter-spacing: 1px;">Quiet Ink Studio</h3>
    <ul style="display: flex; flex-direction: column; gap: 18px;">
      <?php if( have_rows('quiet_ink_advantages') ): ?>
        <?php while( have_rows('quiet_ink_advantages') ): the_row(); ?>
        <li style="display: flex; gap: 12px; align-items: flex-start; color: var(--gunmetal);">
          <span style="color:#b3932e; font-weight: bold;">✔</span>
          <span><strong><?php echo esc_html( get_sub_field('advantage_title') ); ?>:</strong> <?php echo esc_html( get_sub_field('advantage_description') ); ?></span>
        </li>
        <?php endwhile; ?>
      <?php else: ?>
        <?php
        $advantages = [
          ['Medical Class-B Sterilization', 'Hospital-grade autoclaving with continuous safety logs.'],
          ['100% Certified Organic Inks', 'Imported vegan pigments conforming to EU REACH safety regulations.'],
          ['Award-Winning Experts', 'Hand-picked international and Balinese masters with custom style portfolios.'],
          ['Luxurious Private Stations', 'Climate-controlled, clean, and spacious rooms designed for comfort.'],
          ['Interactive Blueprinting', 'In-depth consultations and digital mockup revisions before inking.'],
        ];
        foreach($advantages as $adv): ?>
        <li style="display: flex; gap: 12px; align-items: flex-start; color: var(--gunmetal);">
          <span style="color: var(--accent-dim); font-weight: bold;">✔</span>
          <span><strong><?php echo esc_html($adv[0]); ?>:</strong> <?php echo esc_html($adv[1]); ?></span>
        </li>
        <?php endforeach; ?>
      <?php endif; ?>
    </ul>
  </div>

  <!-- Standard Shops Column -->
  <div style="grid-column: 2; background: #fafafb; border: 1px solid rgba(0,0,0,.06); padding: 40px; border-radius: 4px;" class="fade-up visible">
    <h3 style="font-family: var(--font-display); font-size: 1.8rem; color:#3a3d45; margin-bottom: 24px; text-transform: uppercase; letter-spacing: 1px;">Standard Tattoo Shops</h3>
    <ul style="display: flex; flex-direction: column; gap: 18px;">
      <?php if( have_rows('standard_shop_disadvantages') ): ?>
        <?php while( have_rows('standard_shop_disadvantages') ): the_row(); ?>
        <li style="display: flex; gap: 12px; align-items: flex-start; color:#3a3d45;">
          <span style="color: red; font-weight: bold;">✘</span>
          <span><strong><?php echo esc_html( get_sub_field('disadvantage_title') ); ?>:</strong> <?php echo esc_html( get_sub_field('disadvantage_description') ); ?></span>
        </li>
        <?php endwhile; ?>
      <?php else: ?>
        <?php
        $disadvantages = [
          ['Basic Chemical Cleaning', 'Simple wipes and secondary sterilization without autoclave logs.'],
          ['General/Uncertified Pigments', 'Low-cost inks containing industrial solvents or heavy metals.'],
          ['Generalist Flash Artists', 'Copy-pasting generic internet designs without custom edits.'],
          ['Cramped Shared Workspaces', 'Exposed booths with poor ventilation, distracting noises, and lack of privacy.'],
          ['Rushed Application', 'Zero concept collaboration, applying templates immediately without revisions.'],
        ];
        foreach($disadvantages as $dis): ?>
        <li style="display: flex; gap: 12px; align-items: flex-start; color: var(--grey);">
          <span style="color: red; font-weight: bold;">✘</span>
          <span><strong><?php echo esc_html($dis[0]); ?>:</strong> <?php echo esc_html($dis[1]); ?></span>
        </li>
        <?php endforeach; ?>
      <?php endif; ?>
    </ul>
  </div>

</div>
</section>

<!-- ========== REVIEWS TAB SECTION ========== -->
<?php echo do_shortcode('[global_testimonials hide_cta="true"]'); ?>

<?php get_footer(); ?>
