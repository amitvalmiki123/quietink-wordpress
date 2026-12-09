<?php

/**

 * The theme header — Quiet Ink Studio Child Theme

 *

 * @see https://developer.wordpress.org/themes/basics/template-files/#template-partials

 * @license GPL 2.0

 */

?><!DOCTYPE html>

<html <?php language_attributes(); ?>>

<head>

	<meta name="google-site-verification" content="fjSHRSUiSb34p0nnMHxYqnvUQMGojNQ8NEE-pE9tJLc" />

	<meta name="google-site-verification" content="Uo4TbVWPtaXtGfXFxjXCXVBFRwfvRno-yXIiUHHvtQw" />

	<meta name="google-site-verification" content="xE5fbHApxLldJmrq9A6Vm_KVydKpv4vbcYnXEkZ4qmw" />

	<meta charset="<?php bloginfo( 'charset' ); ?>">

	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<link rel="profile" href="https://gmpg.org/xfn/11">

	<link rel="preconnect" href="https://fonts.googleapis.com">

	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

	<link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Oswald:wght@200..700&display=swap" rel="stylesheet">

	<?php wp_head(); ?>

</head>



<body <?php

	$extra_classes = array();

	if ( ! quietink_is_custom_template() ) {

		$extra_classes[] = 'qi-default-template';

	}

	body_class( $extra_classes );

?>>

<?php

if ( function_exists( 'wp_body_open' ) ) {

	wp_body_open();

}

do_action( 'siteorigin_corp_body_top' );

?>



<div id="page" class="site">



	<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'siteorigin-corp' ); ?></a>



	<?php do_action( 'siteorigin_corp_header_before' ); ?>



	<?php

	$enable_top_bar = function_exists('get_field') ? get_field('enable_top_bar', 'option') : false;

	$top_bar_text   = function_exists('get_field') ? get_field('top_bar_text', 'option') : '';

	$top_bar_link   = function_exists('get_field') ? get_field('top_bar_link', 'option') : '';



	if ( $enable_top_bar && !empty($top_bar_text) ) :

	?>

		<div class="top-announcement-bar">

			<div class="container">

				<?php if ( !empty($top_bar_link) ) : ?>

					<a href="<?php echo esc_url($top_bar_link); ?>" class="announcement-link">

						<?php echo esc_html($top_bar_text); ?>

					</a>

				<?php else : ?>

					<span class="announcement-text"><?php echo esc_html($top_bar_text); ?></span>

				<?php endif; ?>

			</div>

		</div>

	<?php

	endif;

	?>



	<!-- ========== HEADER ========== -->

	<header class="header" id="header">

		<div class="container">



			<!-- Site Logo — set via Appearance → Customize → Site Identity -->

			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">

				<?php

				if ( has_custom_logo() ) {

					$logo_id = get_theme_mod( 'custom_logo' );

					echo wp_get_attachment_image(

						$logo_id,

						'full',

						false,

						array( 'alt' => esc_attr( get_bloginfo( 'name' ) ) )

					);

				} else {

					echo '<span>' . esc_html( get_bloginfo( 'name' ) ) . '</span>';

				}

				?>

			</a>



			<!-- Desktop Navigation — manage via Appearance → Menus → Primary Navigation or Header Menu -->

			<nav class="nav-links" id="site-navigation">

				<?php

				$header_menu_location = '';

				if ( has_nav_menu( 'quietink-primary' ) ) {

					$header_menu_location = 'quietink-primary';

				} elseif ( has_nav_menu( 'menu-1' ) ) {

					$header_menu_location = 'menu-1';

				}



				if ( $header_menu_location ) {

					wp_nav_menu( array(

						'theme_location' => $header_menu_location,

						'container'      => false,

						'items_wrap'     => '%3$s',

						'walker'         => new Quietink_Flat_Nav_Walker(),

						'fallback_cb'    => false,

					) );

				}

				?>

			</nav>



			<!-- Mobile Call Icon (visible on mobile, before hamburger) -->

			<?php

			$header_phone = function_exists('get_field') ? get_field('header_phone_number', 'option') : '';

			if ( $header_phone ) :

				$tel_href = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $header_phone);

			?>

			<a href="<?php echo esc_attr($tel_href); ?>" class="mobile-call-btn" id="mobileCallBtn" target="_blank" rel="noopener" aria-label="<?php esc_attr_e('Chat on WhatsApp', 'siteorigin-corp'); ?>">

				<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="20" height="20" aria-hidden="true">

					<path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24 11.47 11.47 0 0 0 3.59.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.59a1 1 0 0 1-.25 1.01l-2.2 2.19z"/>

				</svg>

			</a>

			<?php endif; ?>



			<!-- Hamburger Toggle (mobile) -->

			<div class="hamburger" id="hamburger">

				<span></span>

				<span></span>

				<span></span>

			</div>



		</div>

	</header>

	<!-- /#header -->

<?php if ( is_front_page() || ( is_page() && has_post_thumbnail() ) ) : ?>
<?php
// Featured Image
$hero_bg = get_the_post_thumbnail_url( get_the_ID(), 'full' );
 
// Text fields
$eyebrow      = get_field('hero_eyebrow_text', get_the_ID());
$side_left    = get_field('hero_side_left_text', get_the_ID());
$side_right   = get_field('hero_side_right_text', get_the_ID());
$corner_label = get_field('hero_corner_label', get_the_ID());
$h_solid      = get_field('hero_heading_solid', get_the_ID());
$h_outline    = get_field('hero_heading_outline', get_the_ID());
$h_small      = get_field('hero_heading_small', get_the_ID());
$sub_text     = get_field('hero_sub_text', get_the_ID());
$btn1_text    = get_field('hero_btn1_text', get_the_ID());
$btn1_link    = get_field('hero_btn1_link', get_the_ID());
$btn2_text    = get_field('hero_btn2_text', get_the_ID());
$btn2_link    = get_field('hero_btn2_link', get_the_ID());
?>
 
<section class="hero" id="hero">
 
  <?php if ( $hero_bg ) : ?>
    <div class="hero-bg">
      <img src="<?php echo esc_url( $hero_bg ); ?>" alt="<?php the_title(); ?>" class="hero-img loaded">
    </div>
    <div class="hero-overlay"></div>
  <?php endif; ?>
 
  <div class="hero-top-rule"></div>
 
  <?php if ( $side_left ) : ?>
    <div class="hero-side-left"><?php echo esc_html( $side_left ); ?></div>
  <?php endif; ?>
 
  <?php if ( $side_right ) : ?>
    <div class="hero-side-right"><?php echo esc_html( $side_right ); ?></div>
  <?php endif; ?>
 
  <?php if ( $corner_label ) : ?>
    <div class="hero-corner-badge">
      <div class="cb-num">★</div>
      <div class="cb-label"><?php echo $corner_label; ?></div>
    </div>
  <?php endif; ?>
 
  <?php if ( $eyebrow || $h_solid || $h_outline || $h_small || $sub_text || $btn1_text || $btn2_text ) : ?>
    <div class="hero-center-content fade-up visible">
 
      <?php if ( $eyebrow ) : ?>
        <div class="hero-eyebrow-row">
          <span class="hero-eyebrow-text"><?php echo $eyebrow; ?></span>
        </div>
      <?php endif; ?>
 
      <?php if ( $h_solid || $h_outline || $h_small ) : ?>
        <h1 class="hero-mega-h1">
          <?php if ( $h_solid ) : ?>
            <span class="hm-solid"><?php echo esc_html( $h_solid ); ?> </span>
          <?php endif; ?>
          <?php if ( $h_outline ) : ?>
            <span class="hm-outline"><?php echo esc_html( $h_outline ); ?> </span>
          <?php endif; ?>
          <?php if ( $h_small ) : ?>
            <span class="hm-small"><?php echo esc_html( $h_small ); ?></span>
          <?php endif; ?>
        </h1>
 
        <div class="hero-center-rule">
          <span></span><i>✦</i><span></span>
        </div>
      <?php endif; ?>
 
      <?php if ( $sub_text ) : ?>
        <p class="hero-sub-text"><?php echo $sub_text; ?></p>
      <?php endif; ?>
 
      <?php if ( $btn1_text || $btn2_text ) : ?>
        <div class="hero-cta-row">
          <?php if ( $btn1_text ) : ?>
            <a href="<?php echo esc_url( $btn1_link ); ?>" target="_blank" class="btn btn-outline">
              <?php echo esc_html( $btn1_text ); ?> →
            </a>
          <?php endif; ?>
 
          <?php if ( $btn2_text ) : ?>
            <a href="<?php echo esc_url( $btn2_link ); ?>" target="_blank" class="btn btn-outline">
              <?php echo esc_html( $btn2_text ); ?> →
            </a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
 
    </div>
  <?php endif; ?>
 
  <!-- Bottom frosted stats bar (GLOBAL: Theme Global Settings se control hota hai) -->
  <?php
  // Global stats bar sirf us page par dikhao jahan header wala hero asal mein use ho raha hai
  if ( $h_solid || $h_outline || $h_small || $sub_text ) {
      quietink_render_hero_stats();
  }
  ?>

  <?php
  /* PURANA HERO STATS CODE (page ke apne ACF fields se, ab comment mein hai)

  $stats = array();
  for ( $i = 1; $i <= 4; $i++ ) {
      $num   = get_field("hero_stat_{$i}_num", get_the_ID());
      $label = get_field("hero_stat_{$i}_label", get_the_ID());
      if ( $num && $label ) {
          $stats[] = array( 'num' => $num, 'label' => $label );
      }
  }

  if ( ! empty( $stats ) ) {
      echo '<div class="hero-stats-bar">';
      foreach ( $stats as $stat ) {
          echo '<div class="hero-stats-bar-item">';
          echo '<div class="n">' . esc_html( $stat['num'] ) . '</div>';
          echo '<div class="l">' . esc_html( $stat['label'] ) . '</div>';
          echo '</div>';
      }
      echo '</div>';
  }

  */
  ?>
 
</section>
<?php endif; // is_front_page() OR page-with-featured-image — custom hero ?>


	<!-- Mobile Navigation Drawer -->

	<div class="mobile-nav" id="mobileNav">

		<button class="mobile-nav-close" id="mobileNavClose" aria-label="<?php esc_attr_e( 'Close menu', 'siteorigin-corp' ); ?>">

			<span></span><span></span>

		</button>

		<?php

		$mobile_menu_location = '';

		if ( has_nav_menu( 'quietink-primary' ) ) {

			$mobile_menu_location = 'quietink-primary';

		} elseif ( has_nav_menu( 'menu-1' ) ) {

			$mobile_menu_location = 'menu-1';

		}



		if ( $mobile_menu_location ) {

			wp_nav_menu( array(

				'theme_location' => $mobile_menu_location,

				'container'      => false,

				'items_wrap'     => '%3$s',

				'walker'         => new Quietink_Flat_Nav_Walker(),

				'fallback_cb'    => false,

			) );

		}

		?>

	</div>

	<div class="mobile-nav-overlay" id="mobileNavOverlay"></div>



	<?php do_action( 'siteorigin_corp_content_before' ); ?>



<?php if ( ! quietink_is_custom_template() ) : ?>

	<div id="content" class="site-content">

		<div class="corp-container">

			<?php do_action( 'siteorigin_corp_content_top' ); ?>

			<?php if ( is_page() && ! is_front_page() && ! has_post_thumbnail() ) : ?>

				</div><!-- .corp-container -->

			</div><!-- #content -->

			<?php get_template_part('template-parts/page-banner'); ?>

			<div id="content" class="site-content">

				<div class="corp-container">

			<?php endif; ?>

<?php endif; ?>