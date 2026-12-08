<?php
/*
|--------------------------------------------------------------------------
| Document Footer Partial (views/partials/footer.php)
|--------------------------------------------------------------------------
| Closes <main>, renders the footer bar, and runs a tiny IntersectionObserver
| script to gently reveal .reveal cards as they enter the viewport.
*/
?></main>
<footer class="site-footer">
    <div class="container footer-inner">
        <span>Shelfmark — Built with vanilla PHP, PDO, and a custom micro-framework.</span>
        <span class="meta-muted">PHP <?= e(PHP_VERSION) ?></span>
    </div>
</footer>
<script>
    (function () {
        var nodes = document.querySelectorAll('.reveal');
        // Fallback for older browsers without IntersectionObserver: show everything immediately.
        if (!('IntersectionObserver' in window)) {
            nodes.forEach(function (el) { el.classList.add('is-visible'); });
            return;
        }
        // Observe elements and add .is-visible once when they scroll into view.
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });
        nodes.forEach(function (el) { observer.observe(el); });
    })();
</script>
</body>
</html>
