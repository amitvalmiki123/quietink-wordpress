<?php
/**
 * Template Name: Our Work Page
 *
 * Dedicated portfolio gallery for "Our Work" — same layout as the
 * Shop Gallery template but with its own ACF repeater and filter tabs.
 *
 * Tab categories (matching the image):
 *   ALL | REALISM | BLACK AND GREY | JAPANESE | FINE LINE
 *
 * @package siteorigin-corp-child
 */

get_header();
?>
</div><!-- .corp-container -->
</div><!-- #content -->

<!-- ========== OUR WORK PORTFOLIO SECTION ========== -->
<section class="gallery section-pad light-section">
  <div class="container">

    <!-- Style Filter Tab Controls — tabs match the image exactly -->
    <div class="portfolio-filters ourwork-filters fade-up visible">
      <button class="ourwork-filter-btn portfolio-filter-btn active" data-filter="all">ALL</button>
      <button class="ourwork-filter-btn portfolio-filter-btn" data-filter="realism">REALISM</button>
      <button class="ourwork-filter-btn portfolio-filter-btn" data-filter="blackandgrey">BLACK AND GREY</button>
      <button class="ourwork-filter-btn portfolio-filter-btn" data-filter="japanese">JAPANESE</button>
      <button class="ourwork-filter-btn portfolio-filter-btn" data-filter="fineline">FINE LINE</button>
    </div>

    <!-- Our Work Gallery Grid -->
    <div class="gallery-grid ourwork-grid fade-up visible" id="ourworkGrid"
         style="grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px;">

      <?php if ( have_rows('ourwork_repeater') ) : ?>
        <?php while ( have_rows('ourwork_repeater') ) : the_row();
          $ow_img      = get_sub_field('image');
          $ow_category = get_sub_field('category');   // checkbox returns array
          $ow_alt      = get_sub_field('alt');
          $img_url     = is_array($ow_img) ? $ow_img['url'] : $ow_img;
          $img_alt     = $ow_alt ?: ( is_array($ow_img) && isset($ow_img['alt']) ? $ow_img['alt'] : '' );
          // Handle checkbox (array) vs single value categories by imploding array elements with spaces
          $cat_slugs   = '';
          if ( is_array( $ow_category ) ) {
              $cat_slugs = implode( ' ', $ow_category );
          } elseif ( ! empty( $ow_category ) ) {
              $cat_slugs = (string) $ow_category;
          }
        ?>
        <div class="gallery-item ourwork-item" data-category="<?php echo esc_attr( $cat_slugs ); ?>">
          <img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $img_alt ); ?>">
          <div class="overlay">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
              <line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/>
            </svg>
          </div>
        </div>
        <?php endwhile; ?>
      <?php else : ?>
        <!-- Fallback static items to demonstrate the layout -->
        <?php
        $fallback = [
          ['gallery-682x1024.jpg',  'realism',     'Realism Portrait Tattoo'],
          ['gallery2-682x1024.jpg', 'blackandgrey', 'Black and Grey Sleeve'],
          ['gallery3-682x1024.jpg', 'fineline',     'Fine Line Floral'],
          ['gallery4-682x1024.jpg', 'japanese',     'Japanese Dragon Tattoo'],
          ['gallery5-682x1024.jpg', 'fineline',     'Delicate Fine Line Design'],
          ['gallery8-682x1024.jpg', 'realism',      'Realism Cover-Up'],
          ['form-img.jpg',          'blackandgrey', 'Black and Grey Wolf'],
          ['established.jpg',       'japanese',     'Japanese Full Back'],
        ];
        foreach ( $fallback as $item ) : ?>
        <div class="gallery-item ourwork-item" data-category="<?php echo esc_attr( $item[1] ); ?>">
          <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/images/' . $item[0] ); ?>"
               alt="<?php echo esc_attr( $item[2] ); ?>">
          <div class="overlay">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
              <line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/>
            </svg>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>

    </div><!-- .ourwork-grid -->
  </div>
</section>

<!-- Slider Lightbox Modal -->
<div class="lightbox-modal" id="ourworkLightboxModal" role="dialog" aria-modal="true" aria-label="Our Work image viewer">
  <button class="lightbox-close" id="ourworkLightboxClose" aria-label="Close">&#x2715;</button>
  <button class="lightbox-arrow lightbox-prev" id="ourworkLightboxPrev" aria-label="Previous image">
    <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
  </button>
  <div class="lightbox-slide-wrapper">
    <img class="lightbox-content" id="ourworkLightboxImg" src="" alt="Our Work Full View">
  </div>
  <button class="lightbox-arrow lightbox-next" id="ourworkLightboxNext" aria-label="Next image">
    <svg viewBox="0 0 24 24"><polyline points="9 6 15 12 9 18"/></svg>
  </button>
  <div class="lightbox-counter" id="ourworkLightboxCounter"></div>
</div>

<!-- ========== OUR WORK FILTER + SLIDER LIGHTBOX JS ========== -->
<script>
(function() {
  'use strict';

  /* ---------- Filter tabs ---------- */
  var filterBtns = document.querySelectorAll('.ourwork-filter-btn');
  var workItems  = document.querySelectorAll('.ourwork-item');

  workItems.forEach(function(item) {
    item.style.transition = 'opacity 0.4s cubic-bezier(0.4,0,0.2,1), transform 0.4s cubic-bezier(0.4,0,0.2,1)';
    item.style.opacity = '1';
    item.style.transform = 'scale(1) translateY(0)';
  });

  filterBtns.forEach(function(btn) {
    btn.addEventListener('click', function() {
      var filter = btn.getAttribute('data-filter') || 'all';
      filterBtns.forEach(function(b) { b.classList.remove('active'); });
      btn.classList.add('active');
      var visibleIndex = 0;
      workItems.forEach(function(item) {
        var cat  = (item.getAttribute('data-category') || '').split(' ');
        var show = filter === 'all' || cat.indexOf(filter) !== -1;
        if (show) {
          if (item.hideTimeout) { clearTimeout(item.hideTimeout); item.hideTimeout = null; }
          item.style.display = '';
          var delay = visibleIndex * 50;
          visibleIndex++;
          setTimeout(function() {
            item.style.opacity = '1';
            item.style.transform = 'scale(1) translateY(0)';
          }, delay + 20);
        } else {
          item.style.opacity = '0';
          item.style.transform = 'scale(0.8) translateY(15px)';
          if (item.hideTimeout) clearTimeout(item.hideTimeout);
          item.hideTimeout = setTimeout(function() {
            if (item.style.opacity === '0') item.style.display = 'none';
          }, 400);
        }
      });
    });
  });

  /* ---------- Slider Lightbox ---------- */
  var modal     = document.getElementById('ourworkLightboxModal');
  var lbImg     = document.getElementById('ourworkLightboxImg');
  var lbClose   = document.getElementById('ourworkLightboxClose');
  var lbPrev    = document.getElementById('ourworkLightboxPrev');
  var lbNext    = document.getElementById('ourworkLightboxNext');
  var lbCounter = document.getElementById('ourworkLightboxCounter');

  if (!modal || !lbImg) return;

  var currentIndex = 0;

  /* Returns only the currently VISIBLE items (respects filter) */
  function getVisibleItems() {
    return Array.prototype.filter.call(workItems, function(item) {
      return item.style.display !== 'none';
    });
  }

  function updateCounter(idx, total) {
    if (lbCounter) lbCounter.textContent = (idx + 1) + ' / ' + total;
  }

  function slideTo(newIndex, direction) {
    var items = getVisibleItems();
    if (!items.length) return;
    newIndex = (newIndex + items.length) % items.length;

    var outClass = direction === 'next' ? 'slide-out-left' : 'slide-out-right';
    var inClass  = direction === 'next' ? 'slide-in-left'  : 'slide-in-right';

    lbImg.classList.add(outClass);
    setTimeout(function() {
      lbImg.classList.remove(outClass);
      var thumb = items[newIndex].querySelector('img');
      lbImg.src = thumb ? thumb.src : '';
      lbImg.alt = thumb ? thumb.alt : '';
      currentIndex = newIndex;
      updateCounter(currentIndex, items.length);
      lbImg.classList.add(inClass);
      setTimeout(function() { lbImg.classList.remove(inClass); }, 280);
    }, 220);
  }

  function openLightbox(index) {
    var items = getVisibleItems();
    if (!items.length) return;
    currentIndex = index;
    var thumb = items[currentIndex].querySelector('img');
    lbImg.src = thumb ? thumb.src : '';
    lbImg.alt = thumb ? thumb.alt : '';
    updateCounter(currentIndex, items.length);
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeLightbox() {
    modal.classList.remove('active');
    document.body.style.overflow = '';
    setTimeout(function() { lbImg.src = ''; }, 300);
  }

  /* Attach click handlers to each item */
  workItems.forEach(function(item, i) {
    item.style.cursor = 'zoom-in';
    item.addEventListener('click', function() {
      var visible = getVisibleItems();
      var visIdx  = visible.indexOf(item);
      if (visIdx === -1) return;
      openLightbox(visIdx);
    });
  });

  if (lbPrev) lbPrev.addEventListener('click', function(e) {
    e.stopPropagation();
    slideTo(currentIndex - 1, 'prev');
  });
  if (lbNext) lbNext.addEventListener('click', function(e) {
    e.stopPropagation();
    slideTo(currentIndex + 1, 'next');
  });
  if (lbClose) lbClose.addEventListener('click', closeLightbox);

  modal.addEventListener('click', function(e) {
    if (e.target === modal) closeLightbox();
  });

  document.addEventListener('keydown', function(e) {
    if (!modal.classList.contains('active')) return;
    if (e.key === 'Escape')      closeLightbox();
    if (e.key === 'ArrowLeft')   slideTo(currentIndex - 1, 'prev');
    if (e.key === 'ArrowRight')  slideTo(currentIndex + 1, 'next');
  });

  /* Touch/swipe support */
  var touchStartX = 0;
  modal.addEventListener('touchstart', function(e) { touchStartX = e.changedTouches[0].clientX; }, {passive:true});
  modal.addEventListener('touchend', function(e) {
    var diff = touchStartX - e.changedTouches[0].clientX;
    if (Math.abs(diff) > 50) slideTo(diff > 0 ? currentIndex + 1 : currentIndex - 1, diff > 0 ? 'next' : 'prev');
  }, {passive:true});

})();
</script>

<?php get_footer(); ?>
