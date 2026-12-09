<?php
/**
 * Template Name: Single Service Page
 *
 * @package siteorigin-corp-child
 */

get_header();
?>
</div><!-- .corp-container -->
</div><!-- #content -->

<?php
$banner_img = get_quietink_image( 'services_banner_image', 'homepage-main-banner.jpg' );
$cta_link_1  = get_field( 'banner_cta_link_1' ) ?: 'https://www.instagram.com/quietinkstudio/';
$cta_label_1 = get_field( 'banner_cta_label_1' ) ?: 'Talk To Us on Instagram →';
$cta_link_2  = get_field( 'banner_cta_link_2' ) ?: 'https://wa.me/message/IN66UKRMLTTMO1';
$cta_label_2 = get_field( 'banner_cta_label_2' ) ?: 'Talk To Us on Whatsapp →';
?>
<section class="inner-hero" style="background-image: url('<?php echo esc_url( $banner_img ); ?>');">
  <div class="container">
    <div class="fade-up visible">
      <h1><?php echo wp_kses_post( get_field('services_hero_heading') ?: 'Our <span>Services</span>' ); ?></h1>
      <div class="breadcrumbs">
        <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a>
        <span>/</span>
        <span><?php echo esc_html( get_field('services_breadcrumb_label') ?: 'Services & Specialties' ); ?></span>
      </div>
      <div class="hero-cta-row">
		  <a href="<?php echo esc_url( $cta_link_1 ); ?>" target="_blank" class="btn btn-outline"><?php echo esc_html( $cta_label_1 ); ?></a>
		  <a href="<?php echo esc_url( $cta_link_2 ); ?>" target="_blank" class="btn btn-outline"><?php echo esc_html( $cta_label_2 ); ?></a>
		</div>
    </div>
  </div>
</section>

<!-- ========== PROCESS SECTIONS (Alternating Left / Right) ========== -->
<?php
$ps_rows = get_field('process_sections');
if ( $ps_rows && is_array($ps_rows) ):
    $ps_idx = 0;
    foreach( $ps_rows as $ps ):
        $ps_eyebrow   = !empty($ps['ps_eyebrow'])   ? $ps['ps_eyebrow']   : '';
        $ps_title     = !empty($ps['ps_title'])     ? $ps['ps_title']     : '';
        $ps_content   = !empty($ps['ps_content'])   ? $ps['ps_content']   : '';
        $ps_cta_label = !empty($ps['ps_cta_label']) ? $ps['ps_cta_label'] : '';
        $ps_cta_link  = !empty($ps['ps_cta_link'])  ? $ps['ps_cta_link']  : '';
        $ps_img       = !empty($ps['ps_image'])     ? $ps['ps_image']     : null;

        $ps_img_url   = is_array($ps_img) ? $ps_img['url'] : $ps_img;
        $ps_img_alt   = is_array($ps_img) && !empty($ps_img['alt']) ? $ps_img['alt'] : esc_attr($ps_title);

        // Even indexes: Content Left, Image Right (like default services.html structure)
        // Odd indexes: Image Left, Content Right
        $show_left_image = ($ps_idx % 2 !== 0);
?>
<section class="creativity section-pad our-process<?php if($show_left_image) echo ' our-process-single-service'; ?> our-process-single-service">
<div class="container">
  <?php if ( $show_left_image ) : ?>
    <!-- Image Left, Content Right -->
    <div class="creativity-image fade-up visible">
      <img src="<?php echo esc_url($ps_img_url); ?>" alt="<?php echo esc_attr($ps_img_alt); ?>" loading="lazy">
    </div>
  <?php endif; ?>

  <div class="creativity-content fade-up visible">
    <?php if ( $ps_eyebrow ) : ?>
      <div class="section-label"><?php echo esc_html($ps_eyebrow); ?></div>
    <?php endif; ?>
    <h2 class="section-title" style="color: var(--pure-white);"><?php echo esc_html($ps_title); ?></h2>
    <?php if ( $ps_content ) : ?>
      <div class="section-text" style="color: var(--silver); margin-bottom: 20px;">
        <?php echo wp_kses_post( $ps_content ); ?>
      </div>
    <?php endif; ?>
    <?php if ( $ps_cta_label ) : ?>
      <div style="margin-top:32px">
        <a href="<?php echo esc_url($ps_cta_link); ?>" class="btn btn-primary"><?php echo esc_html($ps_cta_label); ?></a>
      </div>
    <?php endif; ?>
  </div>

  <?php if ( ! $show_left_image ) : ?>
    <!-- Content Left, Image Right -->
    <div class="creativity-image fade-up visible">
      <img src="<?php echo esc_url($ps_img_url); ?>" alt="<?php echo esc_attr($ps_img_alt); ?>" loading="lazy">
    </div>
  <?php endif; ?>
</div>
</section>
<?php
        $ps_idx++;
    endforeach;
endif;
?>

<!-- ========== PRIVATE GROUP SERVICES ========== -->
<?php
$group_label = get_field('group_label');
$group_title = get_field('group_title');
$group_para1 = get_field('group_para1');
$group_para2 = get_field('group_para2');

// Only render if we have at least a title or first paragraph
if ( !empty($group_title) || !empty($group_para1) ) :
?>
<section class="about section-pad light-section ">
<div class="container" style="display: flex; flex-direction: column; align-items: center; text-align: center;">
  <div class="about-content fade-up visible" style="max-width: 900px; background: none; padding: 0;">
    <?php if ( !empty($group_label) ) : ?>
      <div class="section-label"><?php echo esc_html($group_label); ?></div>
    <?php endif; ?>
    <?php if ( !empty($group_title) ) : ?>
      <h2 class="section-title"><?php echo esc_html($group_title); ?></h2>
    <?php endif; ?>
    <?php if ( !empty($group_para1) ) : ?>
      <p class="section-text" style="max-width: 100%; margin-bottom: 24px;"><?php echo esc_html($group_para1); ?></p>
    <?php endif; ?>
    <?php if ( !empty($group_para2) ) : ?>
      <p class="section-text" style="max-width: 100%;"><?php echo esc_html($group_para2); ?></p>
    <?php endif; ?>
    <div style="margin-top:32px;">
      <a href="<?php echo esc_url( home_url('/contact') ); ?>" class="btn btn-primary">Enquire for Private Bookings →</a>
    </div>
  </div>
</div>
</section>
<?php endif; ?>

<?php get_footer(); ?>

