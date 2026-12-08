<?php
require_once __DIR__ . '/config.php';
$conn = getDBConnection();

$s       = $conn->query("SELECT * FROM settings LIMIT 1")->fetch_assoc();
$reviews = $conn->query("SELECT * FROM reviews WHERE is_active = 1 ORDER BY display_order LIMIT 6");

include __DIR__ . '/header.php';
?>

<section class="contact-section">
    <div class="page-banner heritage">
    <span class="label"><?php echo htmlspecialchars($s['contact_label']); ?></span>
    <h1><?php echo htmlspecialchars($s['contact_title']); ?></h1>
    </div>

    <div class="contact-grid shell section-space">
        <div class="contact-info">
            <h2>Get in Touch</h2>
            <p><strong class="info-label">Phone</strong><br><?php echo htmlspecialchars($s['phone']); ?></p>
            <p><strong class="info-label">Address</strong><br><?php echo nl2br(htmlspecialchars($s['address'])); ?></p>
            <p><strong class="info-label">Email</strong><br><?php echo htmlspecialchars($s['email']); ?></p>

            <a href="https://wa.me/<?php echo htmlspecialchars($s['whatsapp']); ?>" class="whatsapp-btn" target="_blank" rel="noopener">
                Order on WhatsApp
            </a>

            <h3>Opening Hours</h3>
            <p>Lunch &nbsp;·&nbsp; <?php echo htmlspecialchars($s['lunch_hours']); ?></p>
            <p>Dinner &nbsp;·&nbsp; <?php echo htmlspecialchars($s['dinner_hours']); ?></p>
            <p> <?php echo htmlspecialchars($s['closed_day']); ?></p>
        </div>

        <div class="map">
            <iframe src="<?php echo htmlspecialchars($s['map_embed_url']); ?>"
                width="100%" height="460" title="Restaurant location on Google Maps" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>

    <div class="reviews section-space" data-reveal>
        <h2><?php echo htmlspecialchars($s['reviews_title']); ?></h2>
        <div class="review-grid shell">
            <?php while ($review = $reviews->fetch_assoc()): ?>
            <div class="review">
                <p class="stars" aria-label="<?php echo (int)$review['rating']; ?> out of 5 stars">
                    <?php for ($i = 1; $i <= 5; $i++) echo $i <= $review['rating'] ? '★' : '☆'; ?>
                </p>
                <blockquote><?php echo htmlspecialchars($review['review_text']); ?></blockquote>
                <span class="reviewer">— <?php echo htmlspecialchars($review['customer_name']); ?></span>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php
$conn->close();
include __DIR__ . '/footer.php';
?>
