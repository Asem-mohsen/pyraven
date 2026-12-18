/* Pyraven site — progressive enhancement only; every page works without JS. */
(function () {
  'use strict';

  var header = document.querySelector('.site-header');
  var toggle = document.querySelector('.nav-toggle');
  var menu = document.getElementById('nav-menu');

  // Sticky header background once the page scrolls
  function onScroll() {
    if (header) header.classList.toggle('is-scrolled', window.scrollY > 8);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Mobile menu: aria-expanded, Escape to close, focus returns to the toggle
  function setMenu(open) {
    if (!toggle || !menu) return;
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? toggle.dataset.labelClose : toggle.dataset.labelOpen);
    menu.classList.toggle('is-open', open);
    header.classList.toggle('is-open', open);
    if (open) {
      var first = menu.querySelector('a');
      if (first) first.focus();
    }
  }
  if (toggle && menu) {
    toggle.addEventListener('click', function () {
      setMenu(toggle.getAttribute('aria-expanded') !== 'true');
    });
    menu.addEventListener('click', function (e) {
      if (e.target.closest('a')) setMenu(false);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
        setMenu(false);
        toggle.focus();
      }
    });
    window.matchMedia('(min-width: 900px)').addEventListener('change', function (mq) {
      if (mq.matches) setMenu(false);
    });
  }

  // Staggered entrance on scroll
  var items = document.querySelectorAll('[data-reveal]');
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!('IntersectionObserver' in window) || reduce) {
    items.forEach(function (el) { el.classList.add('is-visible'); });
  } else {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { rootMargin: '0px 0px -8% 0px' });
    items.forEach(function (el) { io.observe(el); });
  }

  // Cookie consent (only rendered when analytics is on; see partials/analytics)
  var consent = document.getElementById('consent');
  if (consent && window.pyConsent) {
    if (!window.pyConsent.get()) consent.hidden = false;
    consent.addEventListener('click', function (e) {
      var btn = e.target.closest('[data-consent]');
      if (!btn) return;
      window.pyConsent.set(btn.dataset.consent);
      consent.hidden = true;
    });
    document.querySelectorAll('[data-consent-open]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        consent.hidden = false;
        var first = consent.querySelector('[data-consent]');
        if (first) first.focus();
      });
    });
  }

  // Analytics: contact clicks (email, phone, "Let's talk" style links to the contact page)
  if (window.pyTrack) {
    var contactPath = /\/(ar\/)?contact\/?$/;
    document.addEventListener('click', function (e) {
      var a = e.target.closest('a[href]');
      if (!a) return;
      var href = a.getAttribute('href');
      var where = a.closest('.site-header') ? 'header' : a.closest('.site-footer') ? 'footer' : 'page';
      var params = { link_location: where, page_language: document.documentElement.lang };
      if (href.indexOf('mailto:') === 0) window.pyTrack('click_email', params);
      else if (href.indexOf('tel:') === 0) window.pyTrack('click_phone', params);
      else if (a.pathname && a.host === location.host && contactPath.test(a.pathname) && !contactPath.test(location.pathname)) {
        params.link_text = (a.textContent || '').trim().slice(0, 100);
        window.pyTrack('contact_cta_click', params);
      }
    });
  }

  // Contact form: prevent double submits
  document.querySelectorAll('form[data-once]').forEach(function (form) {
    form.addEventListener('submit', function () {
      var btn = form.querySelector('[type="submit"]');
      if (btn) {
        btn.disabled = true;
        btn.setAttribute('aria-busy', 'true');
      }
    });
  });
})();
