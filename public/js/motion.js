/* ==========================================================================
   Aman – calm motion: content settles softly into place as it appears.
   Loaded in <head> so elements are hidden *before* the first paint (no flash),
   then revealed once when they scroll into view.
   Skipped entirely for "reduce motion" users and old browsers: the page then
   simply shows everything, as before.
   ========================================================================== */
(function () {
    'use strict';

    if (!('IntersectionObserver' in window)) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    // Everything that eases in. One list for the whole public site.
    var REVEAL = [
        // Home
        '.home-hero__inner > *', '.home-why__intro > *', '.home-why__cards li',
        '.home-steps h2', '.home-steps__item',
        '.home-carousel__wrapper > h2', '.home-carousel__wrapper > p', '.home-carousel__stage',
        '.home-closing .am-container > *',
        // Therapists
        '.tp-head > *', '.tp-search', '.tp-filters', '.tp-status', '.tp-card', '.tp-empty',
        // Expert profile and booking
        '.ex-back', '.ex-head', '.ex-section', '.ex-book',
        // FAQs
        '.faq-side > *', '.faq-item', '.faq-help',
        // About
        '.ab-story__text > *', '.ab-story__photo', '.ab-why__text > *', '.ab-why__cards li',
        '.ab-join', '.ab-contact__intro > *', '.ab-form'
    ].join(',');

    var root = document.documentElement;
    root.classList.add('motion-ready');

    // Hidden start state, written here so the list above is the only source.
    var style = document.createElement('style');
    style.textContent =
        'html.motion-ready :is(' + REVEAL + '):not(.is-in){opacity:0;transform:translateY(18px)}' +
        'html.motion-ready :is(' + REVEAL + ').is-in{animation:aman-settle .8s cubic-bezier(.16,1,.3,1) both;animation-delay:calc(var(--reveal-i,0) * 70ms)}' +
        '@keyframes aman-settle{from{opacity:0;transform:translateY(18px)}to{opacity:1;transform:none}}' +
        '@media print{html.motion-ready :is(' + REVEAL + '){opacity:1!important;transform:none!important}}';
    document.head.appendChild(style);

    function start() {
        var io = new IntersectionObserver(function (entries) {
            // Items arriving together appear one after another (max 6 steps).
            var arriving = entries.filter(function (e) { return e.isIntersecting; })
                .map(function (e) { return e.target; })
                .sort(function (a, b) {
                    return a.compareDocumentPosition(b) & Node.DOCUMENT_POSITION_FOLLOWING ? -1 : 1;
                });
            arriving.forEach(function (el, i) {
                el.style.setProperty('--reveal-i', Math.min(i, 6));
                el.classList.add('is-in');
                io.unobserve(el);
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });

        document.querySelectorAll(REVEAL).forEach(function (el) { io.observe(el); });

        // Safety net: if something never gets observed (hidden then shown,
        // zero size...), show it anyway once the page has settled.
        window.addEventListener('load', function () {
            setTimeout(function () {
                document.querySelectorAll(REVEAL).forEach(function (el) {
                    var r = el.getBoundingClientRect();
                    if (!el.classList.contains('is-in') && r.top < window.innerHeight && r.bottom > 0) {
                        el.classList.add('is-in');
                    }
                });
            }, 1200);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else {
        start();
    }
})();
