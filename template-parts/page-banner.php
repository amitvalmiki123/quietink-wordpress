<?php
/**
 * Template part for displaying a dynamic page banner.
 *
 * @package siteorigin-corp-child
 */

$page_id = get_queried_object_id();
$featured_img_url = get_the_post_thumbnail_url( $page_id, 'full' );
if ( ! $featured_img_url ) {
    $featured_img_url = get_stylesheet_directory_uri() . '/images/homepage-main-banner.jpg';
}

$page_title = get_the_title( $page_id );

$cta_link_1  = get_field( 'banner_cta_link_1', $page_id ) ?: 'https://www.instagram.com/quietinkstudio/';
$cta_label_1 = get_field( 'banner_cta_label_1', $page_id ) ?: 'Talk To Us on Instagram →';
$cta_link_2  = get_field( 'banner_cta_link_2', $page_id ) ?: 'https://wa.me/message/IN66UKRMLTTMO1';
$cta_label_2 = get_field( 'banner_cta_label_2', $page_id ) ?: 'Talk To Us on Whatsapp →';
?>
<!-- ========== DYNAMIC PAGE BANNER ========== -->
<section class="inner-hero" style="background-image: url('<?php echo esc_url( $featured_img_url ); ?>');">
  <div class="container">
    <div class="fade-up visible">
      <h1><?php echo esc_html( $page_title ); ?></h1>
      <div class="breadcrumbs">
        <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a>
        <span>/</span>
        <span><?php echo esc_html( $page_title ); ?></span>
      </div>
      <div class="hero-cta-row">
		  <a href="<?php echo esc_url( $cta_link_1 ); ?>" target="_blank" class="btn btn-outline"><?php echo esc_html( $cta_label_1 ); ?></a>
		  <a href="<?php echo esc_url( $cta_link_2 ); ?>" target="_blank" class="btn btn-outline"><?php echo esc_html( $cta_label_2 ); ?></a>
		</div>
    </div>
  </div>
</section>
