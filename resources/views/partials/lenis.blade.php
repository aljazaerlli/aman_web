{{-- Lenis smooth scrolling. Include once, just before </body>. --}}
<link rel="stylesheet" href="https://unpkg.com/lenis@1/dist/lenis.css">
<style>
    /* Lenis drives the scroll itself; native smooth scrolling would fight it. */
    html.lenis, html.lenis body { scroll-behavior: auto !important; }
</style>
<script src="https://unpkg.com/lenis@1/dist/lenis.min.js"></script>
<script>
(function () {
    if (typeof Lenis === 'undefined') return;                                  // CDN failed: keep native scroll
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return; // respect OS setting

    var lenis = new Lenis({
        lerp: 0.1,          // smoothness (lower = smoother/slower)
        wheelMultiplier: 1,
        anchors: true       // smooth-scroll for href="#section" links
    });
    window.lenis = lenis;

    function raf(time) {
        lenis.raf(time);
        requestAnimationFrame(raf);
    }
    requestAnimationFrame(raf);

    // Pause page scrolling while a Bootstrap modal is open, resume after.
    document.addEventListener('show.bs.modal', function () { lenis.stop(); });
    document.addEventListener('hidden.bs.modal', function () { lenis.start(); });
})();
</script>
