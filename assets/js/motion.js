(function () {
  'use strict';

  var root = document.documentElement;
  var preference = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;
  var observer = null;
  var progress = null;
  var progressFrame = 0;
  var revealTimers = [];
  var revealNodes = [];

  var groups = [
    { selector: '.journey-top-left, .about-section-head, .about-today-heading, .about-studies-closing, .testimonials-header, .stay-connected-heading, .stay-connected-content, .sanskrit-card, .closing-quote, .gatherings-quote, .mentorship-cta, .reiki-training-header, .reiki-circles-heading, .reiki-circles-copy, .reiki-disclaimer-heading, .reiki-disclaimer-copy, .vedic-temple-heading, .vedic-temple-copy, .vedic-preserving-heading, .vedic-preserving-copy, .podcast-about > div, .podcast-episodes-heading, .podcast-teachings-intro, .podcast-player, .ara-related h2, .ara-article-body > h2, .ara-article-body > blockquote, .ara-article-body > figure, .ara-article-comments, .simple-content .content-wrap > *, .podcast-page-copy > *' },
    { selector: '.journey-card, .testimonial-card, .ara-card, .reiki-option, .reiki-testimonial, .cta-card, .mentorship-duration', stagger: 75 },
    { selector: '.about-teaser-left, .vedic-what-media, .vedic-what-figure, .reiki-about-heading, .pilgrimage-since', direction: 'left' },
    { selector: '.reiki-about-copy, .pilgrimage-story-copy', direction: 'right' },
    { selector: '.about-teaser-right, .about-today-copy, .podcast-right, .vedic-why-image, .vedic-split-content, .vedic-what-copy' },
    { selector: '.podcast-left, .healing-info, .healing-testimonial-card, .gatherings-practices .col, .gatherings-special .col, .reiki-level, .reiki-options > .section-heading, .reiki-testimonials > .section-heading, .reiki-dedication, .vedic-training-intro, .mentorship-invitation-grid > *, .mentorship-rebirth-grid > *, .mentorship-rebirth-note, .mentorship-why > *, .mentorship-works > *, .pilgrimage-quotes-grid > *, .pilgrimage-note, .content-section > .two-col, .content-section > .practice-item, .legal-inner > section, .podcast-listen-links' },
    { selector: '.about-early-feature, .about-studies-feature', direction: 'left' },
    { selector: '.about-early-copy, .about-studies-copy', direction: 'right' },
    { selector: '.about-story-photo, .podcast-page-art', stagger: 90 }
  ];

  function isReduced() {
    return preference && preference.matches;
  }

  function reveal(element) {
    if (element) element.classList.add('ara-revealed');
  }

  function clearReveals() {
    if (observer) observer.disconnect();
    observer = null;
    revealTimers.forEach(function (timer) { window.clearTimeout(timer); });
    revealTimers = [];
    revealNodes.forEach(reveal);
    root.classList.remove('ara-motion-ready');
  }

  function setupReveals() {
    if (isReduced() || !('IntersectionObserver' in window) || observer) return;

    var selected = new Set();
    var candidates = [];
    groups.forEach(function (group) {
      var elements = document.querySelectorAll('main ' + group.selector.split(',').map(function (selector) { return selector.trim(); }).join(', main '));
      elements.forEach(function (element, index) {
        if (selected.has(element) || element.closest('[data-ara-motion="off"]')) return;
        selected.add(element);
        var delay = group.stagger ? (index % 3) * group.stagger : 0;
        candidates.push({ element: element, direction: group.direction || 'up', delay: delay });
      });
    });

    if (!candidates.length) return;
    try {
      var currentObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          var element = entry.target;
          var delay = Number(element.getAttribute('data-ara-delay')) || 0;
          currentObserver.unobserve(element);
          if (delay) revealTimers.push(window.setTimeout(function () { reveal(element); }, delay));
          else reveal(element);
        });
      }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
      observer = currentObserver;
    } catch (error) {
      observer = null;
      return;
    }

    candidates.forEach(function (item) {
      var element = item.element;
      element.setAttribute('data-ara-reveal', item.direction);
      element.setAttribute('data-ara-delay', String(item.delay));
      if (revealNodes.indexOf(element) === -1) revealNodes.push(element);
      var rect = element.getBoundingClientRect();
      if (rect.height > 0 && rect.top < window.innerHeight * 0.9 && rect.bottom > 0) reveal(element);
      else observer.observe(element);
    });
    root.classList.add('ara-motion-ready');
  }

  function scrollProgress() {
    progressFrame = 0;
    if (!progress) return;
    var range = Math.max(0, root.scrollHeight - window.innerHeight);
    if (range < 200 || isReduced()) {
      progress.classList.remove('is-scrolling');
      progress.hidden = true;
      return;
    }
    progress.hidden = false;
    var ratio = Math.min(1, Math.max(0, window.scrollY / range));
    progress.style.setProperty('--ara-scroll-progress', String(ratio));
    progress.classList.toggle('is-scrolling', window.scrollY > 24);
  }

  function scheduleProgress() {
    if (progressFrame || !progress) return;
    progressFrame = window.requestAnimationFrame(scrollProgress);
  }

  function setupProgress() {
    if (progress || !window.requestAnimationFrame) return;
    progress = document.createElement('div');
    progress.className = 'ara-scroll-progress';
    progress.setAttribute('aria-hidden', 'true');
    progress.hidden = true;
    var bar = document.createElement('span');
    progress.appendChild(bar);
    document.body.appendChild(progress);
    window.addEventListener('scroll', scheduleProgress, { passive: true });
    window.addEventListener('resize', scheduleProgress, { passive: true });
    window.addEventListener('load', scheduleProgress, { once: true });
    scheduleProgress();
  }

  function onPreferenceChange() {
    if (isReduced()) clearReveals();
    else setupReveals();
    scheduleProgress();
  }

  function setupBackToTop() {
    var button = document.querySelector('.back-to-top');
    if (!button) return;
    var hideTimer = 0;
    var update = function () {
      if (window.scrollY > 600) {
        if (button.hidden) {
          button.hidden = false;
          window.requestAnimationFrame(function () { button.classList.add('is-visible'); });
        }
      } else if (!button.hidden) {
        button.classList.remove('is-visible');
        window.clearTimeout(hideTimer);
        hideTimer = window.setTimeout(function () {
          if (!button.classList.contains('is-visible')) button.hidden = true;
        }, 260);
      }
    };
    button.addEventListener('click', function () {
      window.scrollTo(0, 0);
      button.blur();
    });
    window.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update, { passive: true });
    update();
  }

  function setupParallax() {
    if (isReduced()) return;
    var targets = [];
    function add(selector, depth) {
      document.querySelectorAll(selector).forEach(function (element) {
        targets.push({ element: element, depth: depth });
      });
    }
    add('.home-hero-right img', 30);
    add('.hero-orbit', 55);
    add('.page-hero-image > img', 16);
    if (!targets.length) return;

    var queued = false;
    function update() {
      queued = false;
      var viewport = window.innerHeight || document.documentElement.clientHeight || 1;
      targets.forEach(function (target) {
        var rect = target.element.getBoundingClientRect();
        if (rect.bottom < -80 || rect.top > viewport + 80) return;
        var progress = (rect.top + rect.height / 2 - viewport / 2) / viewport;
        var shift = -progress * target.depth;
        if (shift > target.depth) shift = target.depth;
        if (shift < -target.depth) shift = -target.depth;
        target.element.style.setProperty('--ara-px', shift.toFixed(1) + 'px');
      });
    }
    function onScroll() {
      if (!queued) {
        queued = true;
        window.requestAnimationFrame(update);
      }
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
    onScroll();
  }

  function setupCountUps() {
    var nodes = document.querySelectorAll('.stat-num');
    if (!nodes.length) return;

    function animate(node) {
      var match = (node.textContent || '').trim().match(/^(\d+)(\D*)$/);
      if (!match) return;
      var target = parseInt(match[1], 10);
      var suffix = match[2];
      if (isReduced() || !target) {
        node.textContent = target + suffix;
        return;
      }
      var start = 0;
      var duration = 1100;
      function step(timestamp) {
        if (!start) start = timestamp;
        var progress = Math.min(1, (timestamp - start) / duration);
        var eased = 1 - Math.pow(1 - progress, 3);
        node.textContent = Math.round(target * eased) + suffix;
        if (progress < 1) window.requestAnimationFrame(step);
      }
      node.textContent = '0' + suffix;
      window.requestAnimationFrame(step);
    }

    if (!('IntersectionObserver' in window)) {
      nodes.forEach(animate);
      return;
    }
    var countObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        countObserver.unobserve(entry.target);
        animate(entry.target);
      });
    }, { threshold: 0.6 });
    nodes.forEach(function (node) { countObserver.observe(node); });
  }

  function init() {
    if (!document.querySelector('main')) return;
    setupReveals();
    setupProgress();
    setupBackToTop();
    setupParallax();
    setupCountUps();
    document.addEventListener('focusin', function (event) {
      var element = event.target && event.target.closest ? event.target.closest('[data-ara-reveal]') : null;
      if (element) {
        if (observer) observer.unobserve(element);
        reveal(element);
      }
    });
    if (preference) {
      if (preference.addEventListener) preference.addEventListener('change', onPreferenceChange);
      else if (preference.addListener) preference.addListener(onPreferenceChange);
    }
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, { once: true });
  else init();
}());
