<footer class="site-footer">
    <div class="container footer-inner">
        <a class="brand footer-brand" href="index.php"><span class="brand-mark">php<span>.</span></span><span class="brand-name"><?= htmlspecialchars($t['brand']) ?></span></a>
        <p><?= htmlspecialchars($t['footer_text']) ?></p>
        <small>© <?= date('Y') ?> PHP Learning Hub. <?= htmlspecialchars($t['footer_note']) ?></small>
    </div>
</footer>
<script src="assets/js/app.js" defer></script>
</body>
</html>
