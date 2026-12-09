/* Quiet Ink Studio — Consultation Landing Page behaviour.
   Loaded only by page-templates/template-consultation-lp.php. */
(function () {
  'use strict';

  var root = document.getElementById('qi-lp');
  if (!root) return;

  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---- 1. Before/after compare sliders ---- */
  var ranges = root.querySelectorAll('.qi-lp-compare-range');
  Array.prototype.forEach.call(ranges, function (range) {
    var figure = range.closest('.qi-lp-compare');
    if (!figure) return;
    var update = function () {
      figure.style.setProperty('--pos', range.value + '%');
    };
    range.addEventListener('input', update);
    range.addEventListener('change', update);
    update();
  });

  /* ---- 2. Silent looping videos: play only while on screen ---- */
  var loops = root.querySelectorAll('video.qi-lp-autoplay');
  if (loops.length) {
    if (reduceMotion || !('IntersectionObserver' in window)) {
      Array.prototype.forEach.call(loops, function (video) {
        video.controls = true;
        video.preload = 'metadata';
      });
    } else {
      var loopObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          var video = entry.target;
          if (entry.isIntersecting) {
            video.muted = true;
            var playing = video.play();
            if (playing && typeof playing.catch === 'function') {
              playing.catch(function () { video.controls = true; });
            }
          } else {
            video.pause();
          }
        });
      }, { threshold: 0.35 });
      Array.prototype.forEach.call(loops, function (video) {
        video.muted = true;
        loopObserver.observe(video);
      });
    }
  }

  /* ---- 3. UGC clips: tap to play with sound, one at a time ---- */
  var cards = root.querySelectorAll('.qi-lp-ugc-card');
  var pauseOthers = function (current) {
    Array.prototype.forEach.call(cards, function (card) {
      var video = card.querySelector('video');
      if (video && video !== current && !video.paused) video.pause();
    });
  };
  Array.prototype.forEach.call(cards, function (card) {
    var video = card.querySelector('video');
    var button = card.querySelector('.qi-lp-ugc-play');
    if (!video || !button) return;

    var start = function () {
      pauseOthers(video);
      video.controls = true;
      var playing = video.play();
      if (playing && typeof playing.catch === 'function') {
        playing.catch(function () { /* the browser's own controls remain available */ });
      }
    };
    button.addEventListener('click', start);
    video.addEventListener('click', function (event) {
      if (!video.controls) {
        event.preventDefault();
        start();
      }
    });
    video.addEventListener('play', function () {
      pauseOthers(video);
      card.classList.add('is-playing');
    });
    video.addEventListener('pause', function () { card.classList.remove('is-playing'); });
    video.addEventListener('ended', function () {
      card.classList.remove('is-playing');
      video.controls = false;
      video.load();
    });
  });

  if ('IntersectionObserver' in window && cards.length) {
    var ugcObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        var video = entry.target.querySelector('video');
        if (video && !entry.isIntersecting && !video.paused) video.pause();
      });
    }, { threshold: 0.1 });
    Array.prototype.forEach.call(cards, function (card) { ugcObserver.observe(card); });
  }

  /* ---- 4. Photo reviews: follow the location tabs, arrows, read more ---- */
  var pr = root.querySelector('.qi-lp-pr');
  if (pr) {
    var rail = pr.querySelector('.qi-lp-pr-rail');
    var head = pr.querySelector('.qi-lp-pr-head');
    var scope = pr.querySelector('.qi-lp-pr-scope');
    var arrows = pr.querySelectorAll('.qi-lp-pr-arrow');
    var prCards = pr.querySelectorAll('.qi-lp-pr-card');
    var each = function (list, fn) { Array.prototype.forEach.call(list, fn); };

    /* Line the first card up with the page container. */
    var setGutter = function () {
      if (head) pr.style.setProperty('--qi-pr-gutter', Math.max(15, Math.round(head.getBoundingClientRect().left)) + 'px');
    };

    var updateArrows = function () {
      var max = rail.scrollWidth - rail.clientWidth - 2;
      each(arrows, function (arrow) {
        arrow.disabled = arrow.getAttribute('data-dir') === '-1' ? rail.scrollLeft <= 2 : rail.scrollLeft >= max;
      });
    };

    /* "Read more" is offered only where the text is actually cut off. */
    var updateMore = function () {
      each(prCards, function (card) {
        var text = card.querySelector('.qi-lp-pr-text');
        var more = card.querySelector('.qi-lp-pr-more');
        if (!text || !more || card.hidden || card.classList.contains('is-open')) return;
        more.hidden = text.scrollHeight <= text.clientHeight + 2;
      });
    };

    var closeCard = function (card) {
      var more = card.querySelector('.qi-lp-pr-more');
      card.classList.remove('is-open');
      if (more) {
        more.textContent = 'Read more';
        more.setAttribute('aria-expanded', 'false');
      }
    };

    /* studio = slug of a location tab; anything without its own photo reviews shows the mix. */
    var showStudio = function (studio) {
      var label = '';
      each(prCards, function (card) {
        if (card.getAttribute('data-studio') === studio) label = card.getAttribute('data-label') || '';
      });
      each(prCards, function (card) {
        closeCard(card);
        card.hidden = label ? card.getAttribute('data-studio') !== studio : !card.hasAttribute('data-mix');
      });
      if (scope) scope.textContent = label ? 'from ' + label : 'from all studios';
      rail.scrollLeft = 0;
      updateMore();
      updateArrows();
    };

    var slugOf = function (tab) {
      var match = /qiSwitchLocation\(\s*'([^']+)'/.exec(tab.getAttribute('onclick') || '');
      return (match ? match[1] : tab.textContent).trim().toLowerCase();
    };

    each(arrows, function (arrow) {
      arrow.addEventListener('click', function () {
        var first = rail.querySelector('.qi-lp-pr-card:not([hidden])');
        var step = first ? first.getBoundingClientRect().width + parseFloat(getComputedStyle(rail).columnGap || 0) : rail.clientWidth;
        var count = Math.max(1, Math.floor((rail.clientWidth - 2 * parseFloat(getComputedStyle(rail).paddingLeft || 0)) / step));
        rail.scrollBy({ left: Number(arrow.getAttribute('data-dir')) * step * count, behavior: reduceMotion ? 'auto' : 'smooth' });
      });
    });

    pr.addEventListener('click', function (event) {
      var more = event.target.closest ? event.target.closest('.qi-lp-pr-more') : null;
      if (!more) return;
      var card = more.closest('.qi-lp-pr-card');
      if (card.classList.contains('is-open')) {
        closeCard(card);
        card.querySelector('.qi-lp-pr-body').scrollTop = 0;
      } else {
        card.classList.add('is-open');
        more.textContent = 'Close';
        more.setAttribute('aria-expanded', 'true');
      }
    });

    var tabs = root.querySelectorAll('.qi-lp-reviews .review-tabs .tab-btn');
    each(tabs, function (tab) {
      tab.addEventListener('click', function () { showStudio(slugOf(tab)); });
    });

    var ticking = false;
    rail.addEventListener('scroll', function () {
      if (ticking) return;
      ticking = true;
      window.requestAnimationFrame(function () { ticking = false; updateArrows(); });
    }, { passive: true });
    window.addEventListener('resize', function () { setGutter(); updateMore(); updateArrows(); });
    window.addEventListener('load', function () { setGutter(); updateMore(); updateArrows(); });

    setGutter();
    var activeTab = root.querySelector('.qi-lp-reviews .review-tabs .tab-btn.active');
    showStudio(activeTab ? slugOf(activeTab) : '');
  }

  /* ---- 5. In-page links (Book Now, header button): land just below the header ----
     The site header sits in the page flow at the top and becomes fixed after 50px,
     which shortens the page by its own height. The theme's anchor scroll does not
     allow for that, so a click made from the top overshoots and hides the top of
     the form. This takes over those clicks for targets inside this page. */
  var siteHeader = document.getElementById('header');
  var settleTimer = null;
  var stopSettle = function () {
    if (settleTimer) { window.clearInterval(settleTimer); settleTimer = null; }
  };
  /* Where the top of the target should sit: under the header, minus most of the
     section's own top padding so its content (the form) starts high on the screen. */
  var restingTop = function (target) {
    var pad = parseFloat(window.getComputedStyle(target).paddingTop) || 0;
    return (siteHeader ? siteHeader.offsetHeight : 80) + 16 - Math.max(0, pad - 40);
  };
  var scrollToTarget = function (target) {
    var behavior = reduceMotion ? 'auto' : 'smooth';
    var delta = target.getBoundingClientRect().top - restingTop(target);
    var headerInFlow = siteHeader && window.getComputedStyle(siteHeader).position !== 'fixed';
    if (headerInFlow && delta > 0) delta -= siteHeader.offsetHeight;
    window.scrollBy({ top: delta, behavior: behavior });

    /* For the next few seconds, whenever the scroll has come to rest, correct for anything
       that changed height on the way (lazy images, review widgets). Stops if the visitor scrolls. */
    stopSettle();
    var last = -1, still = 0, ticks = 0, fixes = 0;
    settleTimer = window.setInterval(function () {
      ticks++;
      still = Math.abs(window.scrollY - last) < 1 ? still + 1 : 0;
      last = window.scrollY;
      if (ticks > 45 || fixes >= 4) { stopSettle(); return; }
      if (still < 3) return;
      var rest = target.getBoundingClientRect().top - restingTop(target);
      var atEnd = rest > 0 && window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 2;
      if (Math.abs(rest) > 6 && !atEnd) {
        fixes++;
        still = 0;
        window.scrollBy({ top: rest, behavior: behavior });
      }
    }, 100);
  };
  ['wheel', 'touchstart', 'keydown'].forEach(function (type) {
    window.addEventListener(type, stopSettle, { passive: true });
  });

  document.addEventListener('click', function (event) {
    if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    var link = event.target.closest ? event.target.closest('a[href^="#"]') : null;
    if (!link) return;
    var id = link.getAttribute('href');
    if (!id || id.length < 2) return;
    var target = null;
    try { target = root.querySelector(id); } catch (err) { return; }
    if (!target) return;

    event.preventDefault();
    event.stopPropagation();
    var drawer = document.getElementById('mobileNav');
    var closeDrawer = document.getElementById('mobileNavClose');
    if (drawer && closeDrawer && drawer.classList.contains('active')) closeDrawer.click();
    scrollToTarget(target);
  }, true);
})();
