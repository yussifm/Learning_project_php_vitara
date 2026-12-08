</main>
<footer class="site-footer">
    <div class="container footer-inner">
        <span>Shelfmark — Built with vanilla PHP, PDO, and a custom micro-framework.</span>
        <span class="meta-muted">PHP <?= e(PHP_VERSION) ?></span>
    </div>
</footer>
<script>
    (function () {
        var nodes = document.querySelectorAll('.reveal');
        if (!('IntersectionObserver' in window)) {
            nodes.forEach(function (el) { el.classList.add('is-visible'); });
            return;
        }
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
