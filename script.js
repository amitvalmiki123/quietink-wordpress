/**
 * Quiet Ink Studio — script.js
 * Interactions, Animations & UI Behaviour
 */

'use strict';

/* ============================================================
   1. UTILITY
   ============================================================ */
const $ = (sel, ctx = document) => ctx.querySelector(sel);
const $$ = (sel, ctx = document) => [...ctx.querySelectorAll(sel)];

/* ============================================================
   2. NAVBAR — scroll state + mobile toggle
   ============================================================ */
(function initNavbar() {
  const header = $('#header');
  const hamburger = $('#hamburger');
  const mobileNav = $('#mobileNav');
  const closeBtn = $('#mobileNavClose');
  const overlay = $('#mobileNavOverlay');

  if (header) {
    // Check initial state
    if (window.scrollY > 50) {
      header.classList.add('scrolled');
    }
    // Scroll event listener
    window.addEventListener('scroll', () => {
      header.classList.toggle('scrolled', window.scrollY > 50);
    }, { passive: true });
  }

  if (hamburger && mobileNav) {
    const toggleMenu = (open) => {
      hamburger.classList.toggle('active', open);
      mobileNav.classList.toggle('active', open);
      if (overlay) overlay.classList.toggle('active', open);
      document.body.style.overflow = open ? 'hidden' : '';
    };

    hamburger.addEventListener('click', () => {
      const isOpen = mobileNav.classList.contains('active');
      toggleMenu(!isOpen);
    });

    if (closeBtn) {
      closeBtn.addEventListener('click', () => toggleMenu(false));
    }

    if (overlay) {
      overlay.addEventListener('click', () => toggleMenu(false));
    }

    // Close mobile nav when clicking on menu links
    mobileNav.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => toggleMenu(false));
    });
  }
})();

/* ============================================================
   3. HERO IMAGE — subtle load animation
   ============================================================ */
(function initHeroImg() {
  const img = $('.hero-img');
  if (!img) return;
  if (img.complete) {
    img.classList.add('loaded');
  } else {
    img.addEventListener('load', () => img.classList.add('loaded'));
  }
})();

/* ============================================================
   4. SCROLL REVEAL — IntersectionObserver for .reveal-* classes
   ============================================================ */
(function initReveal() {
  const selectors = '.reveal-up, .reveal-left, .reveal-right';
  const els = $$(selectors);
  if (!els.length) return;

  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          io.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.12, rootMargin: '0px 0px -60px 0px' }
  );

  els.forEach(el => io.observe(el));
})();

/* ============================================================
   4b. FADE-UP REVEAL — IntersectionObserver for .fade-up class
   ============================================================ */
(function initFadeUp() {
  const fadeEls = $$('.fade-up');
  if (!fadeEls.length) return;

  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          io.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.1, rootMargin: '0px 0px -50px 0px' }
  );

  fadeEls.forEach(el => {
    // If element is already in viewport on page load (e.g. hero),
    // reveal immediately with a small delay for a nice entrance effect
    const rect = el.getBoundingClientRect();
    if (rect.top < window.innerHeight && rect.bottom > 0) {
      setTimeout(() => el.classList.add('visible'), 100);
    } else {
      io.observe(el);
    }
  });
})();

/* ============================================================
   5. COUNTER ANIMATION
   ============================================================ */
(function initCounters() {
  const counters = $$('[data-target]');
  if (!counters.length) return;

  const easeOut = t => 1 - Math.pow(1 - t, 3);
  const DURATION = 1800;

  const animate = (el) => {
    const target = +el.dataset.target;
    const start = performance.now();

    const step = (now) => {
      const elapsed = now - start;
      const progress = Math.min(elapsed / DURATION, 1);
      const value = Math.round(easeOut(progress) * target);
      el.textContent = value.toLocaleString();
      if (progress < 1) requestAnimationFrame(step);
      else el.textContent = target.toLocaleString();
    };

    requestAnimationFrame(step);
  };

  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          animate(entry.target);
          io.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.5 }
  );

  counters.forEach(el => io.observe(el));
})();

/* ============================================================
   6. TESTIMONIAL TABS
   ============================================================ */
(function initTabs() {
  const buttons = $$('.tab-btn');
  const panels  = $$('.testimonial-panel');
  if (!buttons.length) return;

  buttons.forEach(btn => {
    btn.addEventListener('click', () => {
      const tab = btn.dataset.tab;

      buttons.forEach(b => b.classList.remove('active'));
      panels.forEach(p => p.classList.remove('active'));

      btn.classList.add('active');
      const panel = $(`[data-panel="${tab}"]`);
      if (panel) panel.classList.add('active');
    });
  });
})();

/* ============================================================
   7. FAQ ACCORDION
   ============================================================ */
(function initFaq() {
  const items = $$('.faq-item');
  if (!items.length) return;

  items.forEach(item => {
    const question = $('.faq-question', item);
    if (!question) return;

    question.addEventListener('click', () => {
      const isActive = item.classList.contains('active');

      // Close all
      items.forEach(i => i.classList.remove('active'));

      // Open clicked (unless it was already open)
      if (!isActive) item.classList.add('active');
    });
  });
})();

/* ============================================================
   8. PARALLAX — Hero background subtle shift
   ============================================================ */
(function initParallax() {
  const hero = $('.hero');
  const img  = $('.hero-img');
  if (!hero || !img) return;

  let ticking = false;
  window.addEventListener('scroll', () => {
    if (!ticking) {
      requestAnimationFrame(() => {
        const scrolled = window.scrollY;
        const limit    = hero.offsetHeight;
        if (scrolled <= limit) {
          const shift = scrolled * 0.22;
          img.style.transform = `scale(1.06) translateY(${shift}px)`;
        }
        ticking = false;
      });
      ticking = true;
    }
  }, { passive: true });
})();

/* ============================================================
   9. SMOOTH ANCHOR SCROLL (offset for fixed nav)
   ============================================================ */
(function initSmoothScroll() {
  $$('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const id = a.getAttribute('href');
      if (id === '#') return;
      const target = $(id);
      if (!target) return;
      e.preventDefault();
      const offset = 80;
      const top = target.getBoundingClientRect().top + window.scrollY - offset;
      window.scrollTo({ top, behavior: 'smooth' });
    });
  });
})();

/* ============================================================
   10. SERVICE CARDS — staggered entrance
   ============================================================ */
(function initServiceCards() {
  const cards = $$('.service-card');
  if (!cards.length) return;

  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const idx = +entry.target.dataset.index || 0;
          setTimeout(() => {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
          }, idx % 3 * 120);
          io.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.1 }
  );

  cards.forEach((card, i) => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(30px)';
    card.style.transition = 'opacity .6s ease, transform .6s ease';
    io.observe(card);
  });
})();

/* ============================================================
   11. PORTFOLIO ITEMS — hover tilt effect
   ============================================================ */
(function initPortfolioTilt() {
  const items = $$('.portfolio-item');
  items.forEach(item => {
    item.addEventListener('mousemove', e => {
      const rect = item.getBoundingClientRect();
      const x = (e.clientX - rect.left) / rect.width  - 0.5;
      const y = (e.clientY - rect.top)  / rect.height - 0.5;
      item.style.transform = `perspective(600px) rotateY(${x * 4}deg) rotateX(${-y * 4}deg) scale(1.02)`;
    });
    item.addEventListener('mouseleave', () => {
      item.style.transform = '';
    });
  });
})();

/* ============================================================
   11b. GALLERY / PORTFOLIO FILTER TABS
   Works on both Gallery Page (.gallery-item) and Home portfolio
   Buttons:  .portfolio-filter-btn[data-filter]
   Items:    .gallery-item[data-category]
   ============================================================ */
(function initGalleryFilter() {
  const filterBtns = $$('.portfolio-filter-btn');
  const galleryItems = $$('.gallery-item');

  if (!filterBtns.length || !galleryItems.length) return;

  // Helper: show / hide an item with a smooth transition
  function setItemVisible(item, show) {
    if (show) {
      item.style.display = '';
      // Slight delay so display:'' is applied before opacity transition
      requestAnimationFrame(() => {
        item.style.opacity = '1';
        item.style.transform = 'scale(1)';
      });
    } else {
      item.style.opacity = '0';
      item.style.transform = 'scale(0.95)';
      // Hide after the CSS transition (300ms)
      setTimeout(() => {
        if (item.style.opacity === '0') item.style.display = 'none';
      }, 300);
    }
  }

  // Set initial transition style on all items
  galleryItems.forEach(item => {
    item.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
  });

  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const filter = btn.getAttribute('data-filter') || 'all';

      // Update active state on buttons
      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      // Filter gallery items
      galleryItems.forEach(item => {
        const category = item.getAttribute('data-category') || '';
        const show = filter === 'all' || category === filter;
        setItemVisible(item, show);
      });
    });
  });
})();

/* ============================================================
   11c. SLIDER LIGHTBOX — gallery page & portfolio image viewer
   ============================================================ */
(function initLightbox() {
  const modal     = document.getElementById('lightboxModal');
  const img       = document.getElementById('lightboxImg');
  const closeBtn  = document.getElementById('lightboxClose');
  const prevBtn   = document.getElementById('lightboxPrev');
  const nextBtn   = document.getElementById('lightboxNext');
  const counter   = document.getElementById('lightboxCounter');

  if (!modal || !img) return;

  let currentIndex = 0;

  /* Get only visible gallery items (respects active filter) */
  const getVisible = () =>
    Array.from($$('.gallery-item')).filter(el => el.style.display !== 'none');

  function updateCounter(idx, total) {
    if (counter) counter.textContent = `${idx + 1} / ${total}`;
  }

  function slideTo(newIdx, dir) {
    const items = getVisible();
    if (!items.length) return;
    newIdx = (newIdx + items.length) % items.length;

    const outClass = dir === 'next' ? 'slide-out-left' : 'slide-out-right';
    const inClass  = dir === 'next' ? 'slide-in-left'  : 'slide-in-right';

    img.classList.add(outClass);
    setTimeout(() => {
      img.classList.remove(outClass);
      const thumb = items[newIdx].querySelector('img');
      img.src = thumb ? thumb.src : '';
      img.alt = thumb ? thumb.alt : '';
      currentIndex = newIdx;
      updateCounter(currentIndex, items.length);
      img.classList.add(inClass);
      setTimeout(() => img.classList.remove(inClass), 280);
    }, 220);
  }

  function openLightbox(idx) {
    const items = getVisible();
    if (!items.length) return;
    currentIndex = idx;
    const thumb = items[currentIndex].querySelector('img');
    img.src = thumb ? thumb.src : '';
    img.alt = thumb ? thumb.alt : '';
    updateCounter(currentIndex, items.length);
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeLightbox() {
    modal.classList.remove('active');
    document.body.style.overflow = '';
    setTimeout(() => { img.src = ''; }, 300);
  }

  /* Attach click handler to each gallery item */
  $$('.gallery-item').forEach(item => {
    item.style.cursor = 'zoom-in';
    item.addEventListener('click', () => {
      const visible = getVisible();
      const idx = visible.indexOf(item);
      if (idx !== -1) openLightbox(idx);
    });
  });

  if (prevBtn) prevBtn.addEventListener('click', e => { e.stopPropagation(); slideTo(currentIndex - 1, 'prev'); });
  if (nextBtn) nextBtn.addEventListener('click', e => { e.stopPropagation(); slideTo(currentIndex + 1, 'next'); });
  if (closeBtn) closeBtn.addEventListener('click', closeLightbox);

  modal.addEventListener('click', e => { if (e.target === modal) closeLightbox(); });

  document.addEventListener('keydown', e => {
    if (!modal.classList.contains('active')) return;
    if (e.key === 'Escape')     closeLightbox();
    if (e.key === 'ArrowLeft')  slideTo(currentIndex - 1, 'prev');
    if (e.key === 'ArrowRight') slideTo(currentIndex + 1, 'next');
  });

  /* Touch / swipe */
  let touchX = 0;
  modal.addEventListener('touchstart', e => { touchX = e.changedTouches[0].clientX; }, { passive: true });
  modal.addEventListener('touchend',   e => {
    const diff = touchX - e.changedTouches[0].clientX;
    if (Math.abs(diff) > 50) slideTo(diff > 0 ? currentIndex + 1 : currentIndex - 1, diff > 0 ? 'next' : 'prev');
  }, { passive: true });
})();

/* ============================================================
   12. CURSOR TRAIL — subtle dot that follows cursor (desktop only)
   ============================================================ */
(function initCursorTrail() {
  if (window.matchMedia('(pointer: coarse)').matches) return;

  const cursor = document.createElement('div');
  cursor.style.cssText = `
    position: fixed;
    width: 8px;
    height: 8px;
    background: rgba(17,17,17,0.3);
    border-radius: 50%;
    pointer-events: none;
    z-index: 9999;
    transform: translate(-50%,-50%);
    transition: opacity .3s ease, transform .15s ease;
    will-change: left, top;
  `;
  document.body.appendChild(cursor);

  const ring = document.createElement('div');
  ring.style.cssText = `
    position: fixed;
    width: 36px;
    height: 36px;
    border: 1px solid rgba(17,17,17,0.15);
    border-radius: 50%;
    pointer-events: none;
    z-index: 9998;
    transform: translate(-50%,-50%);
    transition: left .18s ease, top .18s ease, opacity .3s ease, transform .3s ease;
    will-change: left, top;
  `;
  document.body.appendChild(ring);

  let mouseX = 0, mouseY = 0;

  document.addEventListener('mousemove', e => {
    mouseX = e.clientX;
    mouseY = e.clientY;
    cursor.style.left = mouseX + 'px';
    cursor.style.top  = mouseY + 'px';
    ring.style.left   = mouseX + 'px';
    ring.style.top    = mouseY + 'px';
  });

  // Scale up on interactive elements
  const interactiveEls = 'a, button, .service-card, .portfolio-item, .tab-btn';
  document.querySelectorAll(interactiveEls).forEach(el => {
    el.addEventListener('mouseenter', () => {
      ring.style.transform = 'translate(-50%,-50%) scale(1.8)';
      ring.style.borderColor = 'rgba(17,17,17,0.3)';
    });
    el.addEventListener('mouseleave', () => {
      ring.style.transform = 'translate(-50%,-50%) scale(1)';
      ring.style.borderColor = 'rgba(17,17,17,0.15)';
    });
  });

  // Hide on hero (dark bg)
  document.addEventListener('mouseleave', () => {
    cursor.style.opacity = '0';
    ring.style.opacity   = '0';
  });
  document.addEventListener('mouseenter', () => {
    cursor.style.opacity = '1';
    ring.style.opacity   = '1';
  });
})();

/* ============================================================
   13. SVG BOTANICAL — subtle float animation
   ============================================================ */
(function initSvgFloat() {
  const floaters = $$('.svg-flora, .svg-flora-r');
  floaters.forEach((el, i) => {
    el.style.animation = `svg-float ${6 + i * 2}s ease-in-out ${i * 1.2}s infinite alternate`;
  });

  const style = document.createElement('style');
  style.textContent = `
    @keyframes svg-float {
      from { transform: translateY(0px); }
      to   { transform: translateY(-18px); }
    }
  `;
  document.head.appendChild(style);
})();

/* ============================================================
   14. NUMBER SECTION — separator line animation
   ============================================================ */
(function initNumberHover() {
  $$('.number-card').forEach(card => {
    card.addEventListener('mouseenter', () => {
      card.style.background = 'var(--pure-white)';
    });
    card.addEventListener('mouseleave', () => {
      card.style.background = '';
    });
  });
})();

/* ============================================================
   15. STEP CARD — connector line on desktop
   ============================================================ */
(function initStepConnectors() {
  const grid = $('.steps-grid');
  if (!grid) return;
  // Visual only — handled in CSS via :after pseudo on hover
})();

/* ============================================================
   16. FOOTER — active year
   ============================================================ */
(function initFooterYear() {
  const year = new Date().getFullYear();
  $$('.footer-bottom-inner span').forEach(el => {
    el.textContent = el.textContent.replace('2025', year);
  });
})();

/* ============================================================
   17. PAGE ENTRY — stagger hero text
   ============================================================ */
(function initHeroEntry() {
  const els = $$('.hero .reveal-up');
  els.forEach((el, i) => {
    el.style.transitionDelay = `${i * 0.14 + 0.2}s`;
    el.classList.add('visible');
  });
})();

/* ============================================================
   18. SCROLL PROGRESS LINE (top of viewport)
   ============================================================ */
(function initScrollProgress() {
  const bar = document.createElement('div');
  bar.style.cssText = `
    position: fixed;
    top: 0;
    left: 0;
    height: 2px;
    background: var(--black, #111);
    z-index: 10000;
    transition: width .1s linear;
    pointer-events: none;
  `;
  document.body.appendChild(bar);

  window.addEventListener('scroll', () => {
    const scrolled = window.scrollY;
    const total    = document.documentElement.scrollHeight - window.innerHeight;
    const pct      = total > 0 ? (scrolled / total) * 100 : 0;
    bar.style.width = pct + '%';
  }, { passive: true });
})();

