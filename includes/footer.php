<?php
/**
 * includes/footer.php
 * Penutup dokumen + script global.
 */
?>
<footer class="sstr-foot">
    <div class="sstr-foot__inner">
        <span class="sstr-foot__label">SSTR // INDUSTRIAL</span>
        <span class="sstr-foot__meta">SmartTone Vocal Studio — <?= date('Y') ?></span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    var burger = document.querySelector('.sstr-nav__burger');
    var links  = document.getElementById('sstrNavLinks');
    if (!burger || !links) return;
    function toggle(force) {
        var open = (typeof force === 'boolean') ? force : !links.classList.contains('is-open');
        links.classList.toggle('is-open', open);
        burger.classList.toggle('is-active', open);
        burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    burger.addEventListener('click', function () { toggle(); });
    links.querySelectorAll('a').forEach(function (a) {
        a.addEventListener('click', function () { toggle(false); });
    });
    document.addEventListener('click', function (e) {
        if (!links.classList.contains('is-open')) return;
        if (!links.contains(e.target) && !burger.contains(e.target)) toggle(false);
    });
    window.addEventListener('resize', function () {
        if (window.innerWidth > 768) toggle(false);
    });
})();
</script>
</body>
</html>
