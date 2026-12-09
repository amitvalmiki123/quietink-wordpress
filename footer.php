<?php

/**

 * The template for displaying the footer — Quiet Ink Studio Child Theme

 *

 * @see https://developer.wordpress.org/themes/basics/template-files/#template-partials

 * @license GPL 2.0

 */

?>



<?php if ( ! quietink_is_custom_template() ) : ?>

		</div><!-- .corp-container -->

	</div><!-- #content -->

<?php endif; ?>



	<?php

	/*

	 * Instagram + Contact sections logic:

	 * - Default template  → show (wrapped in site-content already, render here)

	 * - Home template     → HIDE

	 * - Contact template  → HIDE

	 * - ALL other custom templates (Services, Gallery, Location, Blog, etc.) → SHOW

	 *

	 * We check is_front_page() separately because Home page can be set

	 * as front page without using a named template sometimes.

	 */

	$is_home_page = is_front_page()
    || is_page_template( 'page-templates/template-home.php' )
    || is_page_template( 'page-templates/ankle-tattoos.php' )
    || is_page_template( 'page-templates/template-consultation-lp.php' );

	$is_contact_page = is_page_template( 'page-templates/template-contact.php' );



	if ( ! $is_home_page && ! $is_contact_page ) :

	?>

		<!-- ========== GLOBAL INSTAGRAM + CONTACT SECTION ========== -->

		<?php get_template_part( 'template-parts/instagram-section' ); ?>

		<?php get_template_part( 'template-parts/contact-section', null, array( 'form_id_prefix' => 'gal' ) ); ?>

	<?php endif; ?>



	<?php do_action( 'siteorigin_corp_footer_before' ); ?>


	<!-- ========== SERVICE + LOCATION LINK DIRECTORY ========== -->
		<div class="footer-dropdown-widget">
		  <details class="main-parent-dropdown">
		    <summary>Our Service Locations & Services</summary>
		    <details class="sub-category-dropdown">
		      <summary>Aesthetic Tattoos</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/aesthetic-tattoos-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/aesthetic-tattoos-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/aesthetic-tattoos-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/aesthetic-tattoos-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/aesthetic-tattoos-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/aesthetic-tattoos-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/aesthetic-tattoos-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/aesthetic-tattoos-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/aesthetic-tattoos-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/aesthetic-tattoos-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/aesthetic-tattoos-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/aesthetic-tattoos-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Arm Sleeve</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/arm-sleeve-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/arm-sleeve-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/arm-sleeve-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/arm-sleeve-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/arm-sleeve-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/arm-sleeve-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/arm-sleeve-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/arm-sleeve-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/arm-sleeve-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/arm-sleeve-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/arm-sleeve-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/arm-sleeve-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Arm Tattoos</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/arm-tattoos-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/arm-tattoos-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/arm-tattoos-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/arm-tattoos-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/arm-tattoos-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/arm-tattoos-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/arm-tattoos-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/arm-tattoos-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/arm-tattoos-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/arm-tattoos-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/arm-tattoos-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/arm-tattoos-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Armband Tattoo</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/armband-tattoo-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/armband-tattoo-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/armband-tattoo-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/armband-tattoo-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/armband-tattoo-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/armband-tattoo-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/armband-tattoo-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/armband-tattoo-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/armband-tattoo-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/armband-tattoo-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/armband-tattoo-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/armband-tattoo-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Back Tattoo</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/back-tattoo-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/back-tattoo-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/back-tattoo-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/back-tattoo-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/back-tattoo-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/back-tattoo-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/back-tattoo-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/back-tattoo-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/back-tattoo-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/back-tattoo-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/back-tattoo-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/back-tattoo-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Balinese Tattoo</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/balinese-tattoo-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/balinese-tattoo-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/balinese-tattoo-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/balinese-tattoo-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/balinese-tattoo-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/balinese-tattoo-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/balinese-tattoo-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/balinese-tattoo-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/balinese-tattoo-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/balinese-tattoo-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/balinese-tattoo-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/balinese-tattoo-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Best Rated Tattoo Parlour</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-parlour-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-parlour-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-parlour-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-parlour-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-parlour-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-parlour-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-parlour-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-parlour-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-parlour-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-parlour-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-parlour-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-parlour-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Best Rated Tattoo Shop</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-shop-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-shop-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-shop-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-shop-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-shop-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-shop-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-shop-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-shop-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-shop-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-shop-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-shop-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-shop-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Best Rated Tattoo Studio</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-studio-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-studio-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-studio-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-studio-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-studio-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-studio-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-studio-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-studio-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-studio-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-studio-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-studio-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/best-rated-tattoo-studio-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Best Tattoo Artist</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/best-tattoo-artist-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-artist-canggu/">Canggu</a>
		<a href="https://www.quietinkstudio.com/best-tattoo-artist-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-artist-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-artist-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-artist-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-artist-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-artist-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-artist-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-artist-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-artist-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-artist-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Best Tattoo In</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/best-tattoo-in-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-in-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-in-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-in-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-in-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-in-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-in-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-in-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-in-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-in-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-in-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-in-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Best Tattoo Parlour</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/best-tattoo-parlour-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-parlour-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-parlour-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-parlour-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-parlour-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-parlour-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-parlour-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-parlour-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-parlour-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-parlour-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-parlour-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-parlour-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Best Tattoo Shop</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/best-tattoo-shop-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-shop-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-shop-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-shop-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-shop-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-shop-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-shop-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-shop-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-shop-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-shop-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-shop-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Best Tattoo Studio</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/best-tattoo-studio-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-studio-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-studio-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-studio-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-studio-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-studio-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-studio-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-studio-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-studio-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-studio-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-studio-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/best-tattoo-studio-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Chest Tattoo</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/chest-tattoo-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/chest-tattoo-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/chest-tattoo-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/chest-tattoo-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/chest-tattoo-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/chest-tattoo-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/chest-tattoo-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/chest-tattoo-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/chest-tattoo-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/chest-tattoo-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/chest-tattoo-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/chest-tattoo-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Experienced Tattoo Artist</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/experienced-tattoo-artist-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/experienced-tattoo-artist-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/experienced-tattoo-artist-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/experienced-tattoo-artist-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/experienced-tattoo-artist-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/experienced-tattoo-artist-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/experienced-tattoo-artist-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/experienced-tattoo-artist-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/experienced-tattoo-artist-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/experienced-tattoo-artist-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/experienced-tattoo-artist-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/experienced-tattoo-artist-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Fine Line Tattoo</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/fine-line-tattoo-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/fine-line-tattoo-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/fine-line-tattoo-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/fine-line-tattoo-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/fine-line-tattoo-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/fine-line-tattoo-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/fine-line-tattoo-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/fine-line-tattoo-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/fine-line-tattoo-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/fine-line-tattoo-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/fine-line-tattoo-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/fine-line-tattoo-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Geometric Tattoo</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/geometric-tattoo-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/geometric-tattoo-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/geometric-tattoo-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/geometric-tattoo-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/geometric-tattoo-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/geometric-tattoo-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/geometric-tattoo-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/geometric-tattoo-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/geometric-tattoo-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/geometric-tattoo-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/geometric-tattoo-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/geometric-tattoo-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Leg Sleeve</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/leg-sleeve-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/leg-sleeve-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/leg-sleeve-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/leg-sleeve-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/leg-sleeve-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/leg-sleeve-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/leg-sleeve-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/leg-sleeve-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/leg-sleeve-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/leg-sleeve-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/leg-sleeve-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/leg-sleeve-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Neck Tattoos</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/neck-tattoos-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/neck-tattoos-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/neck-tattoos-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/neck-tattoos-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/neck-tattoos-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/neck-tattoos-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/neck-tattoos-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/neck-tattoos-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/neck-tattoos-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/neck-tattoos-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/neck-tattoos-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/neck-tattoos-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Sleeve Tattoo</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/sleeve-tattoo-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/sleeve-tattoo-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/sleeve-tattoo-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/sleeve-tattoo-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/sleeve-tattoo-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/sleeve-tattoo-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/sleeve-tattoo-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/sleeve-tattoo-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/sleeve-tattoo-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/sleeve-tattoo-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/sleeve-tattoo-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/sleeve-tattoo-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Small Tattoo Ideas</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/small-tattoo-ideas-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/small-tattoo-ideas-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/small-tattoo-ideas-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/small-tattoo-ideas-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/small-tattoo-ideas-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/small-tattoo-ideas-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/small-tattoo-ideas-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/small-tattoo-ideas-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/small-tattoo-ideas-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/small-tattoo-ideas-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/small-tattoo-ideas-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/small-tattoo-ideas-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Stomach Tattoo</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/stomach-tattoo-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/stomach-tattoo-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/stomach-tattoo-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/stomach-tattoo-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/stomach-tattoo-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/stomach-tattoo-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/stomach-tattoo-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/stomach-tattoo-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/stomach-tattoo-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/stomach-tattoo-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/stomach-tattoo-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/stomach-tattoo-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Studio Tattoo</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/studio-tattoo-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/studio-tattoo-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/studio-tattoo-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/studio-tattoo-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/studio-tattoo-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/studio-tattoo-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/studio-tattoo-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/studio-tattoo-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/studio-tattoo-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/studio-tattoo-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/studio-tattoo-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/studio-tattoo-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Tattoo Artist</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/tattoo-artist-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/tattoo-artist-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/tattoo-artist-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/tattoo-artist-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/tattoo-artist-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/tattoo-artist-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/tattoo-artist-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/tattoo-artist-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/tattoo-artist-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/tattoo-artist-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/tattoo-artist-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/tattoo-artist-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Tattoo Cover Up</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/tattoo-cover-up-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/tattoo-cover-up-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/tattoo-cover-up-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/tattoo-cover-up-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/tattoo-cover-up-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/tattoo-cover-up-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/tattoo-cover-up-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/tattoo-cover-up-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/tattoo-cover-up-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/tattoo-cover-up-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/tattoo-cover-up-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/tattoo-cover-up-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Tattoo Designs</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/tattoo-designs-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/tattoo-designs-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/tattoo-designs-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/tattoo-designs-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/tattoo-designs-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/tattoo-designs-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/tattoo-designs-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/tattoo-designs-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/tattoo-designs-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/tattoo-designs-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/tattoo-designs-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/tattoo-designs-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Tattoo Ideas</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/tattoo-ideas-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/tattoo-ideas-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/tattoo-ideas-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/tattoo-ideas-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/tattoo-ideas-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/tattoo-ideas-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/tattoo-ideas-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/tattoo-ideas-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/tattoo-ideas-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/tattoo-ideas-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/tattoo-ideas-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/tattoo-ideas-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Tattoo Near</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/tattoo-near-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/tattoo-near-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/tattoo-near-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/tattoo-near-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/tattoo-near-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/tattoo-near-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/tattoo-near-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/tattoo-near-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/tattoo-near-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/tattoo-near-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/tattoo-near-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/tattoo-near-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Tattoo Parlour</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/tattoo-parlour-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/tattoo-parlour-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/tattoo-parlour-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/tattoo-parlour-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/tattoo-parlour-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/tattoo-parlour-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/tattoo-parlour-near-me/">Near Me</a>
		        <a href="https://www.quietinkstudio.com/tattoo-parlour-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/tattoo-parlour-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/tattoo-parlour-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/tattoo-parlour-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/tattoo-parlour-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/tattoo-parlour-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Tattoo Shop</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/tattoo-shop-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/tattoo-shop-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/tattoo-shop-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/tattoo-shop-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/tattoo-shop-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/tattoo-shop-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/tattoo-shop-near-me/">Near Me</a>
		        <a href="https://www.quietinkstudio.com/tattoo-shop-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/tattoo-shop-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/tattoo-shop-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/tattoo-shop-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/tattoo-shop-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/tattoo-shop-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Tattoo Studio</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/tattoo-studio-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/tattoo-studio-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/tattoo-studio-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/tattoo-studio-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/tattoo-studio-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/tattoo-studio-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/tattoo-studio-near-me/">Near Me</a>
		        <a href="https://www.quietinkstudio.com/tattoo-studio-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/tattoo-studio-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/tattoo-studio-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/tattoo-studio-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/tattoo-studio-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/tattoo-studio-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Tattoos</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/tattoos-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/tattoos-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/tattoos-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/tattoos-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/tattoos-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/tattoos-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/tattoos-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/tattoos-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/tattoos-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/tattoos-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/tattoos-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/tattoos-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Traditional Bali Tattoo In</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/traditional-bali-tattoo-in-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/traditional-bali-tattoo-in-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/traditional-bali-tattoo-in-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/traditional-bali-tattoo-in-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/traditional-bali-tattoo-in-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/traditional-bali-tattoo-in-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/traditional-bali-tattoo-in-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/traditional-bali-tattoo-in-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/traditional-bali-tattoo-in-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/traditional-bali-tattoo-in-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/traditional-bali-tattoo-in-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/traditional-bali-tattoo-in-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		    <details class="sub-category-dropdown">
		      <summary>Where To Get A Tattoo In</summary>
		      <div class="services-nested-container">
		        <a href="https://www.quietinkstudio.com/where-to-get-a-tattoo-in-bali/">Bali</a>
		        <a href="https://www.quietinkstudio.com/where-to-get-a-tattoo-in-canggu/">Canggu</a>
		        <a href="https://www.quietinkstudio.com/where-to-get-a-tattoo-in-denpasar/">Denpasar</a>
		        <a href="https://www.quietinkstudio.com/where-to-get-a-tattoo-in-jakarta/">Jakarta</a>
		        <a href="https://www.quietinkstudio.com/where-to-get-a-tattoo-in-kuta/">Kuta</a>
		        <a href="https://www.quietinkstudio.com/where-to-get-a-tattoo-in-legian/">Legian</a>
		        <a href="https://www.quietinkstudio.com/where-to-get-a-tattoo-in-nusa-dua/">Nusa Dua</a>
		        <a href="https://www.quietinkstudio.com/where-to-get-a-tattoo-in-pererenan/">Pererenan</a>
		        <a href="https://www.quietinkstudio.com/where-to-get-a-tattoo-in-sanur/">Sanur</a>
		        <a href="https://www.quietinkstudio.com/where-to-get-a-tattoo-in-seminyak/">Seminyak</a>
		        <a href="https://www.quietinkstudio.com/where-to-get-a-tattoo-in-ubud/">Ubud</a>
		        <a href="https://www.quietinkstudio.com/where-to-get-a-tattoo-in-uluwatu/">Uluwatu</a>
		      </div>
		    </details>
		  </details>
		</div>



	<!-- ========== FOOTER ========== -->

	<?php

	if ( is_active_sidebar( 'quietink-footer-sidebar' ) ) {

		dynamic_sidebar( 'quietink-footer-sidebar' );

	} else {

		$footer_desc      = get_field( 'footer_brand_description', 'option' )

		                    ?: "Bali's most popular tattoo studio. Premium custom tattoos by world-class artists with thousands of 5-star reviews.";

		$footer_ig        = get_field( 'footer_instagram_url', 'option' )     ?: 'https://instagram.com/quietinkstudio';

		$footer_ig_handle = get_field( 'footer_instagram_handle', 'option' )  ?: 'quietinkstudio';

		$footer_tt        = get_field( 'footer_tiktok_url', 'option' )        ?: 'https://tiktok.com/@quietinkstudio';

		$footer_tt_handle = get_field( 'footer_tiktok_handle', 'option' )     ?: 'quietinkstudio';

		$footer_email     = get_field( 'footer_contact_email', 'option' )     ?: 'info@quietinkstudio.com';

		$footer_website   = get_field( 'footer_contact_website', 'option' )   ?: 'https://quietinkstudio.com';

		$footer_locations = get_field( 'footer_contact_locations', 'option' ) ?: 'Canggu · Uluwatu · Ubud · Seminyak · Lombok · Nusa Dua';
			if ( stripos( $footer_locations, 'Nusa Dua' ) === false ) {
				$footer_locations .= ' · Nusa Dua';
			}

		$footer_hours     = get_field( 'footer_contact_hours', 'option' )     ?: 'Open Daily: 10AM – 10PM';

		$footer_copyright = get_field( 'footer_copyright_text', 'option' )

                    ?: '&copy; ' . date( 'Y' ) . ' Quiet Ink Studio. All rights reserved. Designed by <a href="https://www.digitalmovement.com.au/" target="_blank" rel="noopener">Digital Movement</a>';

		// Decode HTML entities (e.g. &lt;a href=...&gt;) in case ACF or user settings saved it escaped

		$footer_copyright = html_entity_decode( $footer_copyright, ENT_QUOTES, 'UTF-8' );

		// Strip any auto-added <p>/<br> tags that ACF textarea may inject; keep inline HTML like <a>

		$footer_copyright = trim( preg_replace( '#^<p>(.*)</p>$#s', '$1', trim( $footer_copyright ) ) );

		$footer_copyright = str_replace( array( '{year}', '[year]' ), date( 'Y' ), $footer_copyright );

		$footer_copyright = preg_replace( '/\b20\d{2}\b/', date( 'Y' ), $footer_copyright );

		$footer_tagline   = get_field( 'footer_tagline', 'option' )           ?: "Bali's #1 Rated Tattoo Studio";

		?>



		<footer id="colophon" class="site-footer">



			<div class="footer-svg" aria-hidden="true">

				<svg viewBox="0 0 1800 300" xmlns="http://www.w3.org/2000/svg">

					<g opacity="0.04">

						<path d="M0,150 Q200,80 400,150 Q600,220 800,150 Q1000,80 1200,150 Q1400,220 1600,150 Q1700,120 1800,150" stroke="#f0f0f0" stroke-width="0.6" fill="none"/>

						<path d="M0,180 Q200,110 400,180 Q600,250 800,180 Q1000,110 1200,180 Q1400,250 1600,180 Q1700,150 1800,180" stroke="#f0f0f0" stroke-width="0.4" fill="none"/>

					</g>

				</svg>

			</div>



			<div class="container footer-inner">



				<!-- Brand Column -->

				<div class="footer-brand">

					<?php

					if ( has_custom_logo() ) {

						$logo_id = get_theme_mod( 'custom_logo' );

						echo '<a href="' . esc_url( home_url( '/' ) ) . '">' .

						     wp_get_attachment_image(

						     	$logo_id,

						     	'full',

						     	false,

						     	array( 'alt' => esc_attr( get_bloginfo( 'name' ) ), 'class' => 'footer-logo' )

						     ) .

						     '</a>';

					} else {

						echo '<a href="' . esc_url( home_url( '/' ) ) . '" class="footer-logo">' . esc_html( get_bloginfo( 'name' ) ) . '</a>';

					}

					?>

					<p><?php echo esc_html( $footer_desc ); ?></p>

						<div class="footer-social">

							<?php if ( $footer_ig ) : ?>

							<a href="<?php echo esc_url( $footer_ig ); ?>" target="_blank" rel="noopener" aria-label="Instagram">

								<svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>

								<?php echo esc_html( $footer_ig_handle ); ?>

							</a>

							<?php endif; ?>



							<?php if ( $footer_tt ) : ?>

							<a href="<?php echo esc_url( $footer_tt ); ?>" target="_blank" rel="noopener" aria-label="TikTok">

								<svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.27 6.27 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.19 8.19 0 004.79 1.54V6.79a4.85 4.85 0 01-1.02-.1z"/></svg>

								<?php echo esc_html( $footer_tt_handle ); ?>

							</a>

							<?php endif; ?>



							<?php

							/*

							$footer_wa = get_field( 'footer_whatsapp_url', 'option' ) ?: 'https://wa.me/message/IN66UKRMLTTMO1';

							if ( $footer_wa ) : ?>

							<a href="<?php echo esc_url( $footer_wa ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp">

								<svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>

								WhatsApp

							</a> 

							<?php endif; ?>

							*/ ?>

						</div>

				</div>



				<!-- Quick Links Column -->

				<div class="footer-col">

					<h4>Quick Links</h4>

					<?php

					if ( has_nav_menu( 'quietink-footer-quick' ) ) {

						wp_nav_menu( array(

							'theme_location' => 'quietink-footer-quick',

							'container'      => false,

							'items_wrap'     => '<ul>%3$s</ul>',

							'depth'          => 1,

							'fallback_cb'    => false,

						) );

					} else {

						echo '<ul>

							<li><a href="' . esc_url( home_url( '/about' ) ) . '">About Us</a></li>

							<li><a href="' . esc_url( home_url( '/hygiene' ) ) . '">Hygiene</a></li>

							<li><a href="' . esc_url( home_url( '/gallery' ) ) . '">Gallery</a></li>

							<li><a href="' . esc_url( home_url( '/services' ) ) . '">Services</a></li>

							<li><a href="' . esc_url( home_url( '/faq' ) ) . '">FAQ</a></li>

							<li><a href="' . esc_url( home_url( '/contact' ) ) . '">Contact</a></li>

						</ul>';

					}

					?>

				</div>



				<!-- Contact Column -->

				<div class="footer-col">

					<h4>Contact</h4>

							<ul>

					<!--<?php if ( $footer_email ) : ?>-->

					<!--<li>-->

					<!--	<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="15" height="15" style="vertical-align:middle;margin-right:6px;flex-shrink:0;margin-top:-2px"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m2 7 10 7 10-7"/></svg><a href="mailto:<?php echo esc_attr( antispambot( $footer_email ) ); ?>"><?php echo esc_html( $footer_email ); ?></a>-->

					<!--</li>-->

					<!--<?php endif; ?>-->



						<?php

						// Locations — ACF se ya fallback hardcoded

						$loc_canggu   = get_field( 'footer_location_canggu_url', 'option' )   ?: 'https://goo.gl/maps/qYUhPyT88WZbN7Qf9';

						$loc_uluwatu  = get_field( 'footer_location_uluwatu_url', 'option' )  ?: 'https://maps.app.goo.gl/okiUVYD8txJvMtfc6';

						$loc_seminyak = get_field( 'footer_location_seminyak_url', 'option' ) ?: 'https://maps.app.goo.gl/vHzT6quady1L9Frr5';

						$loc_ubud     = get_field( 'footer_location_ubud_url', 'option' )     ?: 'https://maps.app.goo.gl/pZsrkqVFd1jwQYXz7';

						$loc_lombok   = get_field( 'footer_location_lombok_url', 'option' )   ?: 'https://maps.app.goo.gl/vdWam5Z2fNRwpXjQ9';
							$loc_nusa_dua = get_field( 'footer_location_nusa_dua_url', 'option' ) ?: 'https://www.google.com/maps/search/?api=1&query=Jl.%20Nusa%20Dua%2C%20Benoa%2C%20Kec.%20Kuta%20Sel.%2C%20Kabupaten%20Badung%2C%20Bali%2080362';

						?>

						<li style="display:grid;align-items:flex-start;gap:6px;grid-template-columns: auto 1fr;"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 24 24" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><g fill="#000"><path d="M11.5 24a.5.5 0 0 1-.399-.198C10.771 23.364 3 13.033 3 8.5 3 3.813 6.813 0 11.5 0S20 3.813 20 8.5c0 4.533-7.771 14.864-8.101 15.302A.5.5 0 0 1 11.5 24zm0-23C7.364 1 4 4.364 4 8.5c0 3.648 5.895 11.963 7.5 14.159C13.105 20.462 19 12.146 19 8.5 19 4.364 15.636 1 11.5 1z" fill="#000000" opacity="1" data-original="#000000" class=""></path><path d="M11.5 13C9.019 13 7 10.981 7 8.5S9.019 4 11.5 4 16 6.019 16 8.5 13.981 13 11.5 13zm0-8C9.57 5 8 6.57 8 8.5S9.57 12 11.5 12 15 10.43 15 8.5 13.43 5 11.5 5z" fill="#000000" opacity="1" data-original="#000000" class=""></path></g></g></svg><a href="<?php echo esc_url( $loc_canggu ); ?>" target="_blank" rel="noopener">QUIET INK STUDIO CANGGU, 11 Jalan Anggrek Tibubeneng, Canggu, shortcut, Kabupaten Badung, Bali 80361, Indonesia</a></li>

						<li style="display:grid;align-items:flex-start;gap:6px;grid-template-columns: auto 1fr;"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 24 24" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><g fill="#000"><path d="M11.5 24a.5.5 0 0 1-.399-.198C10.771 23.364 3 13.033 3 8.5 3 3.813 6.813 0 11.5 0S20 3.813 20 8.5c0 4.533-7.771 14.864-8.101 15.302A.5.5 0 0 1 11.5 24zm0-23C7.364 1 4 4.364 4 8.5c0 3.648 5.895 11.963 7.5 14.159C13.105 20.462 19 12.146 19 8.5 19 4.364 15.636 1 11.5 1z" fill="#000000" opacity="1" data-original="#000000" class=""></path><path d="M11.5 13C9.019 13 7 10.981 7 8.5S9.019 4 11.5 4 16 6.019 16 8.5 13.981 13 11.5 13zm0-8C9.57 5 8 6.57 8 8.5S9.57 12 11.5 12 15 10.43 15 8.5 13.43 5 11.5 5z" fill="#000000" opacity="1" data-original="#000000" class=""></path></g></g></svg><a href="<?php echo esc_url( $loc_uluwatu ); ?>" target="_blank" rel="noopener"> QUIET INK STUDIO ULUWATU, Jl. Labuansait No.250, Pecatu, Kec. Kuta Sel, Pecatu, Uluwatu, Kabupaten Badung, Bali 80361, Indonesia</a></li>

						<li style="display:grid;align-items:flex-start;gap:6px;grid-template-columns: auto 1fr;"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 24 24" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><g fill="#000"><path d="M11.5 24a.5.5 0 0 1-.399-.198C10.771 23.364 3 13.033 3 8.5 3 3.813 6.813 0 11.5 0S20 3.813 20 8.5c0 4.533-7.771 14.864-8.101 15.302A.5.5 0 0 1 11.5 24zm0-23C7.364 1 4 4.364 4 8.5c0 3.648 5.895 11.963 7.5 14.159C13.105 20.462 19 12.146 19 8.5 19 4.364 15.636 1 11.5 1z" fill="#000000" opacity="1" data-original="#000000" class=""></path><path d="M11.5 13C9.019 13 7 10.981 7 8.5S9.019 4 11.5 4 16 6.019 16 8.5 13.981 13 11.5 13zm0-8C9.57 5 8 6.57 8 8.5S9.57 12 11.5 12 15 10.43 15 8.5 13.43 5 11.5 5z" fill="#000000" opacity="1" data-original="#000000" class=""></path></g></g></svg><a href="<?php echo esc_url( $loc_seminyak ); ?>" target="_blank" rel="noopener"> QUIET INK STUDIO SEMINYAK, Jl. Raya Seminyak No.51, Seminyak, Kec. Kuta, Kabupaten Badung, Bali 80351, Indonesia</a></li>

						<li style="display:grid;align-items:flex-start;gap:6px;grid-template-columns: auto 1fr;"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 24 24" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><g fill="#000"><path d="M11.5 24a.5.5 0 0 1-.399-.198C10.771 23.364 3 13.033 3 8.5 3 3.813 6.813 0 11.5 0S20 3.813 20 8.5c0 4.533-7.771 14.864-8.101 15.302A.5.5 0 0 1 11.5 24zm0-23C7.364 1 4 4.364 4 8.5c0 3.648 5.895 11.963 7.5 14.159C13.105 20.462 19 12.146 19 8.5 19 4.364 15.636 1 11.5 1z" fill="#000000" opacity="1" data-original="#000000" class=""></path><path d="M11.5 13C9.019 13 7 10.981 7 8.5S9.019 4 11.5 4 16 6.019 16 8.5 13.981 13 11.5 13zm0-8C9.57 5 8 6.57 8 8.5S9.57 12 11.5 12 15 10.43 15 8.5 13.43 5 11.5 5z" fill="#000000" opacity="1" data-original="#000000" class=""></path></g></g></svg><a href="<?php echo esc_url( $loc_ubud ); ?>" target="_blank" rel="noopener">QUIET INK STUDIO UBUD, Jl. Monkey Forest No.14, Ubud, Kelod, Kabupaten Gianyar, Bali 80571, Indonesia</a></li>

						<li style="display:grid;align-items:flex-start;gap:6px;grid-template-columns: auto 1fr;"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 24 24" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><g fill="#000"><path d="M11.5 24a.5.5 0 0 1-.399-.198C10.771 23.364 3 13.033 3 8.5 3 3.813 6.813 0 11.5 0S20 3.813 20 8.5c0 4.533-7.771 14.864-8.101 15.302A.5.5 0 0 1 11.5 24zm0-23C7.364 1 4 4.364 4 8.5c0 3.648 5.895 11.963 7.5 14.159C13.105 20.462 19 12.146 19 8.5 19 4.364 15.636 1 11.5 1z" fill="#000000" opacity="1" data-original="#000000" class=""></path><path d="M11.5 13C9.019 13 7 10.981 7 8.5S9.019 4 11.5 4 16 6.019 16 8.5 13.981 13 11.5 13zm0-8C9.57 5 8 6.57 8 8.5S9.57 12 11.5 12 15 10.43 15 8.5 13.43 5 11.5 5z" fill="#000000" opacity="1" data-original="#000000" class=""></path></g></g></svg><a href="<?php echo esc_url( $loc_lombok ); ?>" target="_blank" rel="noopener">Jl. Raya Kuta, Dusa Baturtii, Kuta, Kec. Pujut, Kabupaten Lombok Tengah, Nusa Tenggara Bar. 83573, Indonesia</a></li>

					<li style="display:grid;align-items:flex-start;gap:6px;grid-template-columns: auto 1fr;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><a href="<?php echo esc_url( $loc_nusa_dua ); ?>" target="_blank" rel="noopener">QUIET INK STUDIO NUSA DUA, Jl. Nusa Dua, Benoa, Kec. Kuta Sel., Kabupaten Badung, Bali 80362</a></li>
							</ul>

					<div class="footer-locations">

						<?php if ( $footer_hours ) : ?>

						<p><?php echo esc_html( $footer_hours ); ?></p>

						<?php endif; ?>

						<?php if ( $footer_locations ) : ?>

						<p><?php echo esc_html( $footer_locations ); ?></p>

						<?php endif; ?>

					</div>

				</div>



			</div><!-- .container.footer-inner -->



			<div class="footer-bottom">

				<div class="container footer-bottom-inner">

					<p>&copy; <?php echo date( 'Y' ); ?> Quiet Ink Studio. All rights reserved. Designed by <a href="https://www.digitalmovement.com.au/" target="_blank" rel="noopener">Digital Movement</a></p>

					<span><?php echo wp_kses_post( $footer_tagline ); ?></span>

				</div>

			</div>

	

		</footer><!-- #colophon -->

	<?php

	}

	?>



</div><!-- #page -->



<?php if ( function_exists( 'siteorigin_setting' ) && siteorigin_setting( 'navigation_scroll_to_top' ) ) : ?>

<div id="scroll-to-top">

	<span class="screen-reader-text"><?php esc_html_e( 'Scroll to top', 'siteorigin-corp' ); ?></span>

	<?php siteorigin_corp_display_icon( 'up-arrow' ); ?>

</div>

<?php endif; ?>



<?php

/*

$wa_url = get_field( 'floating_whatsapp_url', 'option' ) ?: 'https://web.whatsapp.com/send?phone=6285190554335&text=';

?>

<a href="<?php echo esc_url( $wa_url ); ?>" 

   target="_blank" 

   rel="noopener noreferrer" 

   class="floating-wa-btn" 

   aria-label="Chat on WhatsApp">

<svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 152 152" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><g data-name="Layer 2"><g data-name="08.whatsapp"><circle cx="76" cy="76" r="76" fill="#2aa81a" opacity="1" data-original="#2aa81a" class=""></circle><g fill="#fff"><path d="M102.81 49.19a37.7 37.7 0 0 0-60.4 43.62l-4 19.42a1.42 1.42 0 0 0 .23 1.13 1.45 1.45 0 0 0 1.54.6l19-4.51a37.7 37.7 0 0 0 43.6-60.26zm-5.94 47.37a29.56 29.56 0 0 1-34 5.57l-2.66-1.32-11.67 2.76v-.15L51 91.65l-1.3-2.56a29.5 29.5 0 0 1 5.43-34.27 29.53 29.53 0 0 1 41.74 0L97 55a29.52 29.52 0 0 1-.15 41.58z" fill="#ffffff" opacity="1" data-original="#ffffff" class=""></path><path d="M95.84 88c-1.43 2.25-3.7 5-6.53 5.69-5 1.2-12.61 0-22.14-8.81l-.12-.11c-8.29-7.74-10.49-14.19-10-19.3.29-2.91 2.71-5.53 4.75-7.25a2.72 2.72 0 0 1 4.25 1l3.07 6.94a2.7 2.7 0 0 1-.33 2.76l-1.56 2a2.65 2.65 0 0 0-.21 2.95 29 29 0 0 0 5.27 5.86 31.17 31.17 0 0 0 7.3 5.23 2.65 2.65 0 0 0 2.89-.61l1.79-1.82a2.71 2.71 0 0 1 2.73-.76l7.3 2.09A2.74 2.74 0 0 1 95.84 88z" fill="#ffffff" opacity="1" data-original="#ffffff" class=""></path></g></g></g></g></svg>

</a> 

*/ ?>



<style id="qi-footer-dropdown-footer-colors">
#colophon .footer-brand .footer-dropdown-widget { display:block !important; margin:1rem 0 0 !important; font-family:var(--font-primary) !important; }
#colophon .footer-brand .footer-dropdown-widget details.main-parent-dropdown { padding:.75rem 0 !important; border-bottom:1px solid rgba(255,255,255,.08) !important; }
#colophon .footer-brand .footer-dropdown-widget details.sub-category-dropdown { padding:.5rem 0 !important; margin-left:.5rem !important; border-top:1px solid rgba(255,255,255,.06) !important; }
#colophon .footer-brand .footer-dropdown-widget summary { display:flex !important; justify-content:space-between !important; align-items:center !important; cursor:pointer !important; list-style:none !important; }
#colophon .footer-brand .footer-dropdown-widget details.main-parent-dropdown > summary { font-size:.8rem !important; font-weight:700 !important; letter-spacing:.14em !important; text-transform:uppercase !important; color:rgba(255,255,255,.55) !important; -webkit-text-fill-color:rgba(255,255,255,.55) !important; }
#colophon .footer-brand .footer-dropdown-widget details.sub-category-dropdown > summary { font-size:.75rem !important; font-weight:600 !important; letter-spacing:.08em !important; color:rgba(255,255,255,.55) !important; -webkit-text-fill-color:rgba(255,255,255,.55) !important; }
#colophon .footer-brand .footer-dropdown-widget summary:hover { color:rgba(255,255,255,.85) !important; -webkit-text-fill-color:rgba(255,255,255,.85) !important; }
#colophon .footer-brand .footer-dropdown-widget details.main-parent-dropdown > summary *,
#colophon .footer-brand .footer-dropdown-widget details.sub-category-dropdown > summary * { color:inherit !important; -webkit-text-fill-color:inherit !important; }
#colophon .footer-brand .footer-dropdown-widget summary::-webkit-details-marker,
#colophon .footer-brand .footer-dropdown-widget summary::marker { display:none !important; }
#colophon .footer-brand .footer-dropdown-widget div.services-nested-container { display:grid !important; grid-template-columns:repeat(auto-fill,minmax(110px,1fr)) !important; gap:.4rem .6rem !important; margin-top:.6rem !important; padding-left:.5rem !important; }
#colophon .footer-brand .footer-dropdown-widget div.services-nested-container a,
#colophon .footer-brand .footer-dropdown-widget div.services-nested-container a:link,
#colophon .footer-brand .footer-dropdown-widget div.services-nested-container a:visited { font-size:.75rem !important; line-height:1.5 !important; color:rgba(255,255,255,.55) !important; -webkit-text-fill-color:rgba(255,255,255,.55) !important; text-decoration:none !important; }
#colophon .footer-brand .footer-dropdown-widget div.services-nested-container a:hover,
#colophon .footer-brand .footer-dropdown-widget div.services-nested-container a:focus { color:rgba(255,255,255,.85) !important; -webkit-text-fill-color:rgba(255,255,255,.85) !important; }
</style>
<script>
(function () {
  function placeDropdown() {
    var widget = document.querySelector('.footer-dropdown-widget');
    var social = document.querySelector('#colophon .footer-brand .footer-social');
    if (widget && social && social.parentNode) {
      social.parentNode.insertBefore(widget, social.nextSibling);
    }
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', placeDropdown);
  } else {
    placeDropdown();
  }
})();
</script>

<?php wp_footer(); ?>

<?php do_action( 'siteorigin_corp_footer_after' ); ?>



<script>

jQuery(document).ready(function() {

	window.dispatchEvent(new Event('resize'));

});

</script>



</body>

</html>