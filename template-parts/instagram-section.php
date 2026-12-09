<?php
/**
 * Template Part: Global Instagram Section
 * All fields come from Admin → Theme Global Settings → Global Instagram (ACF Options)
 * Manage once — appears on every page.
 */

// ── Read all Instagram fields from global options ──────────────────────────
$ig_eyebrow   = get_field( 'instagram_eyebrow',   'option' ) ?: 'FOLLOW US';
$ig_title     = get_field( 'instagram_title',     'option' ) ?: "Bali's Most Popular Tattoo Studio";
$ig_sub       = get_field( 'instagram_sub',       'option' ) ?: 'Daily inspiration, fresh ink, and studio life. ';
$ig_handle    = get_field( 'instagram_handle',    'option' ) ?: '@quietinkstudio';
$ig_link      = get_field( 'instagram_link',      'option' ) ?: 'https://instagram.com/quietinkstudio';
$ig_shortcode = get_field( 'instagram_shortcode', 'option' );

// If no shortcode AND no text content — don't render at all
if ( empty( $ig_shortcode ) && empty( $ig_title ) ) return;
?>

<!-- ========== INSTAGRAM FEED ========== -->
<section class="instagram-section section-pad">
  <div class="container">
    <?php if ( $ig_eyebrow ) : ?>
      <p class="section-eyebrow text-center reveal-up"><?php echo esc_html( $ig_eyebrow ); ?></p>
    <?php endif; ?>
    <?php if ( $ig_title ) : ?>
      <h2 class="section-title text-center reveal-up delay-1"><?php echo esc_html( $ig_title ); ?></h2>
    <?php endif; ?>
    <?php if ( $ig_sub || $ig_handle ) : ?>
      <p class="section-sub text-center reveal-up delay-2">
        <?php echo esc_html( $ig_sub ); ?>
        <?php if ( $ig_handle ) : ?>
          <a href="<?php echo esc_url( $ig_link ); ?>" target="_blank" rel="noopener" class="insta-handle">
            <?php echo esc_html( $ig_handle ); ?>
          </a>
        <?php endif; ?>
      </p>
    <?php endif; ?>

    <?php if ( ! empty( $ig_shortcode ) ) : ?>
      <div class="insta-grid">
        <?php echo do_shortcode( $ig_shortcode ); ?>
      </div>
    <?php endif; ?>
  </div>
</section>
