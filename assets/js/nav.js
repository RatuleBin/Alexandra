(function () {
  'use strict';

  function initNavigation() {
    var header = document.querySelector('.site-header');
    if (!header) return;

    var toggle = header.querySelector('.mobile-nav-toggle');
    var drawer = header.querySelector('.mobile-nav-drawer');
    var dropdowns = [];
    var desktop = window.matchMedia ? window.matchMedia('(min-width: 1025px)') : null;
    var hover = window.matchMedia ? window.matchMedia('(hover: hover) and (pointer: fine)') : null;

    function setMobile(open, restoreFocus) {
      if (!toggle || !drawer) return;
      toggle.setAttribute('aria-expanded', String(open));
      toggle.setAttribute('aria-label', open ? toggle.dataset.closeLabel || 'Close menu' : toggle.dataset.openLabel || 'Open menu');
      toggle.classList.toggle('open', open);
      drawer.classList.toggle('open', open);
      drawer.hidden = !open;
      if (restoreFocus && !open) toggle.focus();
    }

    function setDropdown(dropdown, open) {
      dropdown.open = open;
      if (!open) dropdown.pinned = false;
      dropdown.button.setAttribute('aria-expanded', String(open));
      dropdown.parent.classList.toggle('is-open', open);
      dropdown.menu.hidden = !open;
    }

    function closeDropdowns(except) {
      dropdowns.forEach(function (dropdown) {
        if (dropdown !== except) setDropdown(dropdown, false);
      });
    }

    function addDropdown(parent, button, menu) {
      if (!parent || !button || !menu) return;
      if (!menu.id) menu.id = 'ara-submenu-' + (dropdowns.length + 1);
      button.setAttribute('aria-controls', menu.id);
      button.setAttribute('aria-expanded', 'false');
      var dropdown = { parent: parent, button: button, menu: menu, open: false, pinned: false };
      dropdowns.push(dropdown);
      menu.hidden = true;

      button.addEventListener('click', function (event) {
        if (button.getAttribute('href') === '#' || button.tagName === 'BUTTON') event.preventDefault();
        var open = !dropdown.pinned;
        closeDropdowns(dropdown);
        dropdown.pinned = open;
        setDropdown(dropdown, open);
      });
      button.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowDown') {
          event.preventDefault();
          closeDropdowns(dropdown);
          setDropdown(dropdown, true);
          var first = menu.querySelector('a');
          if (first) first.focus();
        }
      });
      parent.addEventListener('focusout', function (event) {
        if (event.relatedTarget && !parent.contains(event.relatedTarget)) setDropdown(dropdown, false);
      });
      parent.addEventListener('pointerenter', function () {
        if (desktop && desktop.matches && hover && hover.matches) {
          closeDropdowns(dropdown);
          setDropdown(dropdown, true);
        }
      });
      parent.addEventListener('pointerleave', function () {
        if (desktop && desktop.matches && hover && hover.matches && !dropdown.pinned && !parent.contains(document.activeElement)) setDropdown(dropdown, false);
      });
    }

    header.querySelectorAll('.main-nav .has-dropdown').forEach(function (parent) {
      addDropdown(parent, parent.querySelector('.nav-link'), parent.querySelector('.dropdown-menu'));
    });
    header.querySelectorAll('.main-nav .menu-item-has-children').forEach(function (parent) {
      addDropdown(parent, parent.querySelector(':scope > a'), parent.querySelector(':scope > .sub-menu'));
    });

    if (toggle && drawer) {
      setMobile(false, false);
      toggle.addEventListener('click', function () { setMobile(toggle.getAttribute('aria-expanded') !== 'true', false); });
      drawer.addEventListener('click', function (event) {
        if (event.target.closest('a') && event.target.closest('a').getAttribute('href') !== '#') setMobile(false, false);
      });
    }

    document.addEventListener('click', function (event) {
      dropdowns.forEach(function (dropdown) {
        if (!dropdown.parent.contains(event.target)) setDropdown(dropdown, false);
      });
      if (drawer && !header.contains(event.target)) setMobile(false, false);
    });
    document.addEventListener('keydown', function (event) {
      if (event.key !== 'Escape') return;
      var openDropdown = dropdowns.find(function (dropdown) { return dropdown.open; });
      if (openDropdown) {
        setDropdown(openDropdown, false);
        openDropdown.button.focus();
      } else if (toggle && toggle.getAttribute('aria-expanded') === 'true') {
        setMobile(false, true);
      }
    });

    if (desktop) {
      var onDesktopChange = function (event) {
        if (event.matches) setMobile(false, false);
        else closeDropdowns();
      };
      if (desktop.addEventListener) desktop.addEventListener('change', onDesktopChange);
      else if (desktop.addListener) desktop.addListener(onDesktopChange);
    }
  }

  function initNewsletter() {
    document.querySelectorAll('.newsletter-form').forEach(function (form) {
      form.addEventListener('submit', function (event) {
        if (!window.fetch || !window.FormData) return;
        event.preventDefault();
        var button = form.querySelector('button[type="submit"]');
        var input = form.querySelector('input[type="email"]');
        var status = form.nextElementSibling;
        if (!status || !status.matches('.newsletter-status')) status = document.getElementById('newsletter-status');
        if (!button || !input || !status || button.disabled) return;
        if (typeof form.reportValidity === 'function' && !form.reportValidity()) return;

        var label = button.textContent;
        var data = new FormData(form);
        data.append('ara_newsletter_ajax', '1');
        button.disabled = true;
        button.textContent = form.dataset.sending || 'Sending…';
        form.setAttribute('aria-busy', 'true');
        status.textContent = '';
        status.removeAttribute('data-state');

        fetch(form.getAttribute('action'), { method: 'POST', body: data, headers: { Accept: 'application/json' }, credentials: 'same-origin' })
          .then(function (response) {
            if (!response.ok) throw new Error('Newsletter request failed');
            return response.json();
          })
          .then(function (result) {
            var message = result.data && result.data.message;
            if (result.success) {
              status.dataset.state = 'success';
              status.textContent = message || 'Thank you! Your newsletter request has been sent.';
              form.reset();
            } else {
              status.dataset.state = result.data && result.data.state === 'invalid' ? 'invalid' : 'error';
              status.textContent = message || form.dataset.error || 'We could not send your request. Please try again or email us directly.';
            }
          })
          .catch(function () {
            status.dataset.state = 'error';
            status.textContent = form.dataset.error || 'We could not send your request. Please try again or email us directly.';
          })
          .finally(function () {
            button.disabled = false;
            button.textContent = label;
            form.removeAttribute('aria-busy');
          });
      });
    });
  }

  function initBlogFilters() {
    var root = document.querySelector('.ara-blog');
    if (!root) return;
    var links = root.querySelectorAll('[data-filter]');
    var cards = root.querySelectorAll('.ara-card');
    var empty = root.querySelector('.ara-blog-empty');
    if (!links.length || !cards.length) return;
    function apply(slug) {
      var visible = 0;
      links.forEach(function (link) {
        if (link.getAttribute('data-filter') === slug) link.setAttribute('aria-current', 'page');
        else link.removeAttribute('aria-current');
      });
      cards.forEach(function (card) {
        var match = slug === 'all' || slug === 'demo' || card.getAttribute('data-category') === slug || card.getAttribute('data-tag') === slug;
        card.hidden = !match;
        if (match) visible++;
      });
      if (empty) empty.hidden = visible > 0;
    }
    var params = new URLSearchParams(window.location.search);
    var active = root.getAttribute('data-active-filter') || params.get('ara_blog_category') || params.get('ara_blog_tag') || 'all';
    apply(active);
    if (root.getAttribute('data-archive') === '1') return;
    links.forEach(function (link) {
      link.addEventListener('click', function (event) {
        event.preventDefault();
        var slug = link.getAttribute('data-filter');
        apply(slug);
        var url = new URL(window.location.href);
        url.searchParams.delete('ara_blog_category');
        url.searchParams.delete('ara_blog_tag');
        if (slug !== 'all') url.searchParams.set('ara_blog_category', slug);
        history.replaceState(null, '', url.pathname + url.search + url.hash);
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () { initNavigation(); initNewsletter(); initBlogFilters(); });
  } else {
    initNavigation();
    initNewsletter();
    initBlogFilters();
  }
}());
