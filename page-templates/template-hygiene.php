<?php
/**
 * Template Name: Hygiene Page
 *
 * @package siteorigin-corp-child
 */
get_header();
?>
</div><!-- .corp-container -->
</div><!-- #content -->

<!-- ========== INNER HERO ========== -->
<?php
$banner_img = get_quietink_image( 'hygiene_banner_image', 'hygiene-main-banner-v2.png' );
$cta_link_1  = get_field( 'banner_cta_link_1' ) ?: 'https://www.instagram.com/quietinkstudio/';
$cta_label_1 = get_field( 'banner_cta_label_1' ) ?: 'Talk To Us on Instagram →';
$cta_link_2  = get_field( 'banner_cta_link_2' ) ?: 'https://wa.me/message/IN66UKRMLTTMO1';
$cta_label_2 = get_field( 'banner_cta_label_2' ) ?: 'Talk To Us on Whatsapp →';
?>
<section class="inner-hero" style="background-image: url('<?php echo esc_url( $banner_img ); ?>');">
  <div class="container">
    <div class="fade-up visible">
      <h1><?php echo wp_kses_post( get_field('hygiene_hero_heading') ?: 'Hygiene <span>&amp; Safety</span>' ); ?></h1>
      <div class="breadcrumbs">
        <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a>
        <span>/</span>
        <span><?php echo esc_html( get_field('hygiene_breadcrumb_label') ?: 'Hygiene Protocols' ); ?></span>
      </div>
      <div class="hero-cta-row">
		  <a href="<?php echo esc_url( $cta_link_1 ); ?>" target="_blank" class="btn btn-outline"><?php echo esc_html( $cta_label_1 ); ?></a>
		  <a href="<?php echo esc_url( $cta_link_2 ); ?>" target="_blank" class="btn btn-outline"><?php echo esc_html( $cta_label_2 ); ?></a>
		</div>
    </div>
  </div>
</section>


<!-- ========== REVIEWS SECTION ========== -->
<?php
$reviews_heading    = get_field('reviews_heading');
$reviews_shortcodes = get_field('reviews_shortcodes');

if ( $reviews_heading || $reviews_shortcodes ) :
?>
<section class="reviews-section section-pad" id="hygiene-reviews">
  <div class="container">
    <?php if ( $reviews_heading ) : ?>
      <h2 class="section-title text-center fade-up visible">
        <?php echo esc_html( $reviews_heading ); ?>
      </h2>
    <?php endif; ?>

    <?php if ( $reviews_shortcodes ) : ?>
      <div class="reviews-widgets fade-up visible">
        <?php foreach ( $reviews_shortcodes as $row ) :
          $sc = isset( $row['review_shortcode'] ) ? trim( $row['review_shortcode'] ) : '';
          if ( $sc ) :
        ?>
          <div class="review-widget-wrap">
            <?php echo do_shortcode( wp_kses_post( $sc ) ); ?>
          </div>
        <?php
          endif;
        endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<!-- ========== MEDICAL INTRO ========== -->
<section class="about section-pad light-section" id="hygiene-section">
  <div class="container">
    <div class="hygiene-image fade-up visible">
      <img src="<?php echo esc_url( get_quietink_image('hygiene_intro_image', 'hygiene-content-image.png') ); ?>" alt="Sterile tattoo equipment at Quiet Ink Studio">
    </div>
    <div class="hygiene-content fade-up visible">
      <?php
        $intro_title = get_field('hygiene_intro_title') ?: 'Your Health is Our Sacred Duty';
        $intro_content = get_field('hygiene_intro_content');
      ?>
      <?php if ( $intro_label ) : ?>
        <span class="eyebrow-label"><?php echo esc_html( $intro_label ); ?></span>
      <?php endif; ?>
      <h2 class="section-title"><?php echo esc_html( $intro_title ); ?></h2>
<?php if ( $intro_content ) : ?>
    <div class="section-text wysiwyg-content">
        <?php
$allowed = array_merge( wp_kses_allowed_html('post'), array(
    'svg'      => array( 'xmlns' => true, 'viewbox' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'width' => true, 'height' => true, 'class' => true, 'aria-hidden' => true ),
    'path'     => array( 'd' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true ),
    'polyline' => array( 'points' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true ),
    'line'     => array( 'x1' => true, 'y1' => true, 'x2' => true, 'y2' => true, 'stroke' => true, 'stroke-width' => true ),
    'circle'   => array( 'cx' => true, 'cy' => true, 'r' => true, 'fill' => true, 'stroke' => true ),
    'rect'     => array( 'x' => true, 'y' => true, 'width' => true, 'height' => true, 'fill' => true, 'rx' => true ),
    'g'        => array( 'fill' => true, 'opacity' => true, 'stroke' => true, 'transform' => true ),
    'polygon'  => array( 'points' => true, 'fill' => true, 'stroke' => true ),
));
echo wp_kses( $intro_content, $allowed );
        ?>
    </div>
<?php endif; ?>
    </div>
  </div>
</section>

<?php get_footer(); ?>