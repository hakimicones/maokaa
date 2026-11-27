/* ============================================
   FATT Theme — Animations & Interactions
   ============================================ */

(function () {
    'use strict';

    /* --- Scroll Reveal --- */
    function initScrollReveal() {
        var els = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale');
        if (!els.length) return;

        if (!('IntersectionObserver' in window)) {
            els.forEach(function (el) { el.classList.add('revealed'); });
            return;
        }

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

        els.forEach(function (el) { observer.observe(el); });
    }

    /* --- Compteurs animés --- */
    function initCounters() {
        var counters = document.querySelectorAll('[data-count]');
        if (!counters.length) return;

        function animate(el) {
            var target = parseInt(el.getAttribute('data-count').replace(/\D/g, ''), 10) || 0;
            var suffix = el.getAttribute('data-suffix') || '';
            var duration = 1800;
            var start = null;

            function step(ts) {
                if (!start) start = ts;
                var progress = Math.min((ts - start) / duration, 1);
                var eased = 1 - Math.pow(1 - progress, 3);
                var value = Math.floor(eased * target);
                el.textContent = value.toLocaleString('fr-FR') + suffix;
                if (progress < 1) requestAnimationFrame(step);
            }
            requestAnimationFrame(step);
        }

        if (!('IntersectionObserver' in window)) {
            counters.forEach(animate);
            return;
        }

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animate(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.4 });

        counters.forEach(function (el) { observer.observe(el); });
    }

    /* --- Ombre du header au défilement --- */
    function initNavbarScroll() {
        var header = document.querySelector('.fatt-header-top');
        if (!header) return;
        window.addEventListener('scroll', function () {
            header.style.boxShadow = window.pageYOffset > 10
                ? '0 6px 22px rgba(15, 31, 48, 0.18)'
                : '0 2px 10px rgba(15, 31, 48, 0.08)';
        });
    }

    function init() {
        initScrollReveal();
        initCounters();
        initNavbarScroll();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
/* ============================================================
   FATT — Pagination des actualités (côté client)
   ============================================================ */
(function () {
  'use strict';

  var PER_PAGE = 3; // nombre de cartes par page

  var list = document.querySelector('.news-list');
  if (!list) return; // on ne fait rien si on n'est pas sur la page news

  var cards = Array.prototype.slice.call(list.querySelectorAll('.news-card'));
  var pagination = list.querySelector('.pagination');
  if (cards.length === 0 || !pagination) return;

  var totalPages = Math.ceil(cards.length / PER_PAGE);
  var current = 1;

  function render() {
    cards.forEach(function (card, i) {
      var page = Math.floor(i / PER_PAGE) + 1;
      card.style.display = (page === current) ? '' : 'none';
    });
    buildPagination();
  }

  function buildPagination() {
    pagination.innerHTML = '';

    // Précédent
    var prevLi = document.createElement('li');
    prevLi.className = 'page-item' + (current === 1 ? ' disabled' : '');
    var prev = document.createElement('a');
    prev.className = 'page-link';
    prev.href = '#';
    prev.textContent = 'Précédent';
    prev.addEventListener('click', function (e) {
      e.preventDefault();
      if (current > 1) { current--; render(); }
    });
    prevLi.appendChild(prev);
    pagination.appendChild(prevLi);

    // Numéros
    for (var p = 1; p <= totalPages; p++) {
      (function (page) {
        var li = document.createElement('li');
        li.className = 'page-item' + (page === current ? ' active' : '');
        var a = document.createElement('a');
        a.className = 'page-link';
        a.href = '#';
        a.textContent = page;
        a.addEventListener('click', function (e) {
          e.preventDefault();
          current = page;
          render();
        });
        li.appendChild(a);
        pagination.appendChild(li);
      })(p);
    }

    // Suivant
    var nextLi = document.createElement('li');
    nextLi.className = 'page-item' + (current === totalPages ? ' disabled' : '');
    var next = document.createElement('a');
    next.className = 'page-link';
    next.href = '#';
    next.textContent = 'Suivant';
    next.addEventListener('click', function (e) {
      e.preventDefault();
      if (current < totalPages) { current++; render(); }
    });
    nextLi.appendChild(next);
    pagination.appendChild(nextLi);
  }

  render();
})();

/* ============================================================
   FATT — Pagination des actualités
   ============================================================ */
(function () {
  'use strict';
  var PER_PAGE = 3;
  var list = document.querySelector('.news-list');
  if (!list) return;
  var cards = [].slice.call(list.querySelectorAll('.news-item'));
  var pagination = list.querySelector('.pagination');
  if (!cards.length || !pagination) return;

  var totalPages = Math.ceil(cards.length / PER_PAGE);
  var current = 1;

  function render() {
    cards.forEach(function (c, i) {
      c.style.display = (Math.floor(i / PER_PAGE) + 1 === current) ? '' : 'none';
    });
    build();
  }
  function mk(html, active, disabled, fn) {
    var li = document.createElement('li');
    li.className = 'page-item' + (active ? ' active' : '') + (disabled ? ' disabled' : '');
    var a = document.createElement('a');
    a.className = 'page-link'; a.href = '#'; a.innerHTML = html;
    if (!disabled) a.addEventListener('click', function (e) { e.preventDefault(); fn(); });
    li.appendChild(a);
    return li;
  }
  function go(p) {
    current = Math.min(Math.max(p, 1), totalPages);
    render();
    window.scrollTo({ top: list.getBoundingClientRect().top + window.pageYOffset - 120, behavior: 'smooth' });
  }
  function build() {
    pagination.innerHTML = '';
    pagination.appendChild(mk('&laquo;', false, current === 1, function () { go(current - 1); }));
    pagination.appendChild(mk('&lsaquo;', false, current === 1, function () { go(current - 1); }));
    for (var p = 1; p <= totalPages; p++) {
      (function (pg) {
        pagination.appendChild(mk(pg, pg === current, false, function () { go(pg); }));
      })(p);
    }
    pagination.appendChild(mk('&rsaquo;', false, current === totalPages, function () { go(current + 1); }));
    pagination.appendChild(mk('&raquo;', false, current === totalPages, function () { go(current + 1); }));
  }
  render();
})();