<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <span class="logo-icon">🚀</span>
                <span class="logo-text"><?= __('app_name'); ?></span>
                <p><?= __('welcome'); ?></p>
            </div>
            <div class="footer-links">
                <h4><?= __('home'); ?></h4>
                <ul>
                    <li><a href="index.php">🏠 <?= __('home'); ?></a></li>
                    <?php if (isLoggedIn()): ?>
                    <li><a href="dashboard.php">📊 <?= __('dashboard'); ?></a></li>
                    <li><a href="logout.php">🚪 <?= __('logout'); ?></a></li>
                    <?php else: ?>
                    <li><a href="login.php">🔐 <?= __('login'); ?></a></li>
                    <li><a href="register.php">📝 <?= __('register'); ?></a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="footer-contact">
                <h4>📞 <?= __('contact'); ?></h4>
                <p>📧 info@innovate.et</p>
                <p>📞 +251-111-223-344</p>
                <p>📍 Addis Ababa, Ethiopia</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© <?= date('Y'); ?> <?= __('app_name'); ?>. All Rights Reserved.</p>
        </div>
    </div>
</footer>
<script src="js/main.js"></script>
</body>

</html>