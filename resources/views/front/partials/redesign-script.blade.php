<script>
(function () {
    if (!('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    document.querySelectorAll('.ab').forEach(function (el) { el.classList.add('ab-on'); });
    function count(el) {
        var end = +el.dataset.count, start = null;
        requestAnimationFrame(function step(t) {
            start = start || t;
            var p = Math.min((t - start) / 1600, 1);
            el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3)));
            if (p < 1) requestAnimationFrame(step);
        });
    }
    var seen = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
            if (!e.isIntersecting) return;
            e.target.classList.add('in');
            e.target.querySelectorAll('[data-count]').forEach(count);
            seen.unobserve(e.target);
        });
    }, { threshold: 0.15 });
    document.querySelectorAll('.ab [data-rv]').forEach(function (el) { seen.observe(el); });
})();
</script>
