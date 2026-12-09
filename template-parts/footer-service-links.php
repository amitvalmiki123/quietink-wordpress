<?php
/**
 * Footer service + location link directory.
 *
 * Rendered once, site-wide, immediately before the footer in footer.php.
 * Every link is output as plain server-side HTML so crawlers can discover it.
 *
 * @package quietink-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Filter the root URL used for the generated links (useful for staging).
 *
 * @var string $quietink_footer_links_base_url
 */
$quietink_footer_links_base_url = trailingslashit(
	apply_filters( 'quietink_footer_links_base_url', 'https://www.quietinkstudio.com/' )
);

$quietink_footer_locations = array(
	'Bali',
	'Canggu',
	'Denpasar',
	'Jakarta',
	'Kuta',
	'Legian',
	'Nusa Dua',
	'Pererenan',
	'Sanur',
	'Seminyak',
	'Ubud',
	'Uluwatu',
);

$quietink_footer_groups = array(
	'Aesthetic Tattoos',
	'Arm Sleeve',
	'Arm Tattoos',
	'Armband Tattoo',
	'Back Tattoo',
	'Balinese Tattoo',
	'Best Rated Tattoo Parlour',
	'Best Rated Tattoo Shop',
	'Best Rated Tattoo Studio',
	'Best Tattoo Artist',
	'Best Tattoo In',
	'Best Tattoo Parlour',
	'Best Tattoo Shop',
	'Best Tattoo Studio',
	'Chest Tattoo',
	'Experienced Tattoo Artist',
	'Fine Line Tattoo',
	'Geometric Tattoo',
	'Leg Sleeve',
	'Neck Tattoos',
	'Sleeve Tattoo',
	'Small Tattoo Ideas',
	'Stomach Tattoo',
	'Studio Tattoo',
	'Tattoo Artist',
	'Tattoo Cover Up',
	'Tattoo Designs',
	'Tattoo Ideas',
	'Tattoo Near',
	'Tattoo Parlour',
	'Tattoo Shop',
	'Tattoo Studio',
	'Tattoos',
	'Traditional Bali Tattoo In',
	'Where To Get A Tattoo In',
);

// Extra links shown alongside the 12 locations for these services.
$quietink_footer_extra_links = array(
	'tattoo-parlour' => array(
		array( 'label' => 'Near Me', 'slug' => 'tattoo-parlour-near-me' ),
	),
	'tattoo-shop'    => array(
		array( 'label' => 'Near Me', 'slug' => 'tattoo-shop-near-me' ),
	),
	'tattoo-studio'  => array(
		array( 'label' => 'Near Me', 'slug' => 'tattoo-studio-near-me' ),
	),
);

// Matches the supplied code: no Denpasar page under "Best Tattoo Shop".
$quietink_footer_skipped_links = array(
	'best-tattoo-shop' => array( 'Denpasar' ),
);
?>
<div class="footer-dropdown-widget" role="navigation" aria-label="Our Service Locations &amp; Services">
	<details class="main-parent-dropdown">
		<summary>Our Service Locations &amp; Services</summary>

		<?php foreach ( $quietink_footer_groups as $quietink_footer_group ) : ?>
			<?php
			$quietink_footer_group_slug = sanitize_title( $quietink_footer_group );
			$quietink_footer_skipped    = isset( $quietink_footer_skipped_links[ $quietink_footer_group_slug ] )
				? $quietink_footer_skipped_links[ $quietink_footer_group_slug ]
				: array();
			?>
			<details class="sub-category-dropdown">
				<summary><?php echo esc_html( $quietink_footer_group ); ?></summary>
				<div class="services-nested-container">
					<?php foreach ( $quietink_footer_locations as $quietink_footer_location ) : ?>
						<?php if ( in_array( $quietink_footer_location, $quietink_footer_skipped, true ) ) : ?>
							<?php continue; ?>
						<?php endif; ?>
						<a href="<?php echo esc_url( $quietink_footer_links_base_url . sanitize_title( $quietink_footer_group_slug . '-' . $quietink_footer_location ) . '/' ); ?>"><?php echo esc_html( $quietink_footer_location ); ?></a>
					<?php endforeach; ?>

					<?php if ( ! empty( $quietink_footer_extra_links[ $quietink_footer_group_slug ] ) ) : ?>
						<?php foreach ( $quietink_footer_extra_links[ $quietink_footer_group_slug ] as $quietink_footer_extra ) : ?>
							<a href="<?php echo esc_url( $quietink_footer_links_base_url . $quietink_footer_extra['slug'] . '/' ); ?>"><?php echo esc_html( $quietink_footer_extra['label'] ); ?></a>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
			</details>
		<?php endforeach; ?>
	</details>
</div>
