<?php
/**
 * Template Name: About Page
 *
 * @package siteorigin-corp-child
 */
get_header();
?>
</div><!-- .corp-container -->
</div><!-- #content -->

<!-- ========== INNER HERO ========== -->
<?php
$banner_img = get_quietink_image( 'about_banner_image', 'about-banner.jpg' );
$cta_link_1  = get_field( 'banner_cta_link_1' ) ?: 'https://www.instagram.com/quietinkstudio/';
$cta_label_1 = get_field( 'banner_cta_label_1' ) ?: 'Talk To Us on Instagram →';
$cta_link_2  = get_field( 'banner_cta_link_2' ) ?: 'https://wa.me/message/IN66UKRMLTTMO1';
$cta_label_2 = get_field( 'banner_cta_label_2' ) ?: 'Talk To Us on Whatsapp →';
?>
<section class="inner-hero" style="background-image: url('<?php echo esc_url( $banner_img ); ?>');">
  <div class="container">
    <div class="fade-up visible">
      <h1><?php echo wp_kses_post( get_field('about_hero_heading') ?: 'About <span>Quiet Ink</span>' ); ?></h1>
      <div class="breadcrumbs">
        <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a>
        <span>/</span>
        <span><?php echo esc_html( get_field('about_breadcrumb_label') ?: 'About Us' ); ?></span>
      </div>
      <div class="hero-cta-row">
		  <a href="<?php echo esc_url( $cta_link_1 ); ?>" target="_blank" class="btn btn-outline"><?php echo esc_html( $cta_label_1 ); ?></a>
		  <a href="<?php echo esc_url( $cta_link_2 ); ?>" target="_blank" class="btn btn-outline"><?php echo esc_html( $cta_label_2 ); ?></a>
		</div>
    </div>
  </div>
</section>

<!-- ========== STORY SECTION ========== -->
<section class="about section-pad light-section">
  <div class="container">

    <div class="about-image fade-up visible">
      <img src="<?php echo esc_url( get_quietink_image('about_story_image', 'established.jpg') ); ?>"
           alt="<?php echo esc_attr( get_field('about_story_image_alt') ?: 'Quiet Ink Studio Heritage' ); ?>">

    </div>

    <div class="about-content fade-up visible">
      <div class="section-label"><?php echo esc_html( get_field('about_story_label') ?: 'Our Journey' ); ?></div>
      <h2 class="section-title"><?php echo esc_html( get_field('about_story_title') ?: 'The Story Behind the Masterpieces' ); ?></h2>
      <div class="section-text"><?php
        echo wp_kses_post(
          get_field('about_story_para1') ?:
          'Our vision for <a href="/best-tattoo-studio-bali/">Quiet Ink Studio</a> is to be a veritable sanctuary for travellers and residents in Bali looking to get a tattoo as well as <a href="/tattoos-bali/">international and local artists</a> wanting to showcase their skills. Nestled along the Canggu Cut Through, we have created a retreat for you to chill and unwind while expert tattooists from here and around the world turn what your mind\'s eye sees into reality. Our in-house team specialises in realism, black and grey, Japanese, and fine-line tattoos. But with the masters from across the globe visiting us and the skilled locals we can call on a moment\'s notice, we can pretty much do anything you can imagine. With us, you will get the safest, cleanest, and most stress-free tattoo experience. Let us be your <a href="/best-tattoo-parlour-bali/">ultimate stopover in Bali</a>. Get in touch with us.'
        );
      ?></div>
		<div class="flex-btn-row">
      <a class="custom_btn_2 btn-outline"
         href="<?php echo esc_url( get_field('about_story_cta_url') ?: 'https://www.instagram.com/quietinkstudio/' ); ?>"
         target="_blank"
         rel="noopener">
        <?php echo esc_html( get_field('about_story_cta_label') ?: 'Get In Touch' ); ?>
      </a>
      <a class="custom_btn_2 btn-primary"
         href="<?php echo esc_url( get_field('about_story_cta_url_two') ?: 'https://www.instagram.com/quietinkstudio/' ); ?>"
         target="_blank"
         rel="noopener">
        <?php echo esc_html( get_field('about_story_cta_label_two') ?: 'Get In Touch' ); ?>
      </a>
		</div>
    </div>

  </div>
</section>

<?php get_footer(); ?>