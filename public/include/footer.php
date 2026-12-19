<footer class="site">
    <div class="wrap foot-grid">
        <div class="foot-brand">
            <span class="footer-brand">The Empty Place</span>
            <p class="foot-tagline">The Empty Place · A Participatory Memory Archive</p>
            <p class="foot-note">A place to remember the objects that vanished, the people who left, and the words left unsaid.</p>
        </div>
        <nav class="foot-col" aria-label="Footer: Browse">
            <h3>Browse</h3>
            <a href="<?= $base ?>index.php">Home</a>
            <a href="<?= $base ?>page/themes.php">Exhibition</a>
            <a href="<?= $base ?>page/explore.php">Explore</a>
        </nav>
        <nav class="foot-col" aria-label="Footer: Participate">
            <h3>Participate</h3>
            <a href="<?= $base ?>page/write.php">Record a memory</a>
            <a href="<?= $base ?>page/before-share.php">Before You Share</a>
        </nav>
        <nav class="foot-col" aria-label="Footer: About">
            <h3>About</h3>
            <a href="<?= $base ?>page/before-share.php#privacy">Privacy &amp; Boundaries</a>
            <a href="<?= $base ?>page/before-share.php#feedback">Contact &amp; Feedback</a>
            <a href="#main">Back to top ↑</a>
        </nav>
    </div>
    <div class="wrap foot-legal"><span>&copy; <?= date('Y') ?> The Empty Place</span></div>
</footer>


<?php if ($page === 'index'): ?><script src="assets/js/index.js"></script><?php endif ?>
</body>
</html>
