<?php
// $conn and $s already available from parent page
?>
</main>
    <footer class="site-footer heritage">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Opening Hours</h3>
                <p>Lunch: <?php echo htmlspecialchars($s['lunch_hours']); ?></p>
                <p>Dinner: <?php echo htmlspecialchars($s['dinner_hours']); ?></p>
                <p><?php echo htmlspecialchars($s['closed_day']); ?></p>
            </div>
            <div class="footer-section">
                <h3><?php echo htmlspecialchars($s['site_name']); ?></h3>
                <p><?php echo htmlspecialchars($s['tagline']); ?></p>
            </div>
            <div class="footer-section">
                <h3>Contact</h3>
                <p><?php echo htmlspecialchars($s['phone']); ?></p>
                <p><?php echo htmlspecialchars($s['address']); ?></p>
            </div>
            <div class="footer-section">
                <h3>Explore</h3>
                <ul class="footer-links">
                    <?php foreach ($navLinks as $route => $label): ?>
                    <li><a href="/Hotel/<?php echo $route; ?>"><?php echo $label; ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <p class="copyright">&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($s['footer_copyright']); ?></p>
    </footer>
</body>
</html>
