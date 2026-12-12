(function () {
  'use strict';

  function initLegalToc() {
    var inner = document.querySelector('.legal-inner');
    var toc = document.querySelector('.legal-toc');
    if (!inner || !toc) return;

    var links = Array.prototype.slice.call(toc.querySelectorAll('.legal-toc-list a'));
    if (!links.length) return;

    var sections = [];
    links.forEach(function (link) {
      var href = link.getAttribute('href') || '';
      if (href.charAt(0) !== '#' || href.length < 2) return;
      var section = document.getElementById(href.slice(1));
      if (section) sections.push({ link: link, section: section });
    });
    if (!sections.length) return;

    var current = null;
    function setActive(entry) {
      if (entry === current) return;
      if (current) {
        current.link.classList.remove('is-active');
        current.link.removeAttribute('aria-current');
      }
      current = entry;
      if (current) {
        current.link.classList.add('is-active');
        current.link.setAttribute('aria-current', 'true');
      }
    }

    function update() {
      var offset = 160;
      var active = sections[0];
      sections.forEach(function (entry) {
        if (entry.section.getBoundingClientRect().top - offset <= 0) active = entry;
      });
      var atBottom = window.innerHeight + window.pageYOffset >= document.documentElement.scrollHeight - 4;
      if (atBottom) active = sections[sections.length - 1];
      setActive(active);
    }

    var ticking = false;
    function onScroll() {
      if (ticking) return;
      ticking = true;
      window.requestAnimationFrame(function () {
        update();
        ticking = false;
      });
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);
    update();
  }

  function init() {
    initLegalToc();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
}());
