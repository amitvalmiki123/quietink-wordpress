<?php
/**
 * Template Name: Gallery Page
 *
 * @package siteorigin-corp-child
 */

get_header();
?>
</div><!-- .corp-container -->
</div><!-- #content -->

<!-- ========== INNER HERO ========== -->
<?php
$banner_img = get_quietink_image( 'gallery_banner_image', 'shop-gallery-main-banner.png' );
$cta_link_1  = get_field( 'banner_cta_link_1' ) ?: 'https://www.instagram.com/quietinkstudio/';
$cta_label_1 = get_field( 'banner_cta_label_1' ) ?: 'Talk To Us on Instagram →';
$cta_link_2  = get_field( 'banner_cta_link_2' ) ?: 'https://wa.me/message/IN66UKRMLTTMO1';
$cta_label_2 = get_field( 'banner_cta_label_2' ) ?: 'Talk To Us on Whatsapp →';
?>
<section class="inner-hero" style="background-image: url('<?php echo esc_url( $banner_img ); ?>');">
  <div class="container">
    <div class="fade-up visible">
      <h1><?php echo wp_kses_post( get_field('gallery_hero_heading') ?: 'Shop <span>Gallery</span>' ); ?></h1>
      <div class="breadcrumbs">
        <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a>
        <span>/</span>
        <span><?php echo esc_html( get_field('gallery_breadcrumb_label') ?: 'Portfolio Gallery' ); ?></span>
      </div>
      <div class="hero-cta-row">
		  <a href="<?php echo esc_url( $cta_link_1 ); ?>" target="_blank" class="btn btn-outline"><?php echo esc_html( $cta_label_1 ); ?></a>
		  <a href="<?php echo esc_url( $cta_link_2 ); ?>" target="_blank" class="btn btn-outline"><?php echo esc_html( $cta_label_2 ); ?></a>
		</div>
    </div>
  </div>
</section>

<?php
get_footer();
