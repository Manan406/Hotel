<?php
require_once __DIR__ . '/config.php';
$conn = getDBConnection();

$s  = $conn->query("SELECT * FROM settings LIMIT 1")->fetch_assoc();
$fi = $conn->query("SELECT * FROM menu_items WHERE is_featured = 1 AND is_active = 1 ORDER BY display_order LIMIT 3");

include __DIR__ . '/header.php';
?>

<section class="hero heritage<?php echo is_file(__DIR__ . '/images/hero.jpg') ? ' has-hero-photo' : ''; ?>">
    <div class="hero-overlay"></div>
    <div class="hero-content glass-light">
        <p class="hero-sub"><?php echo htmlspecialchars($s['hero_subtitle']); ?></p>
        <h1><?php echo nl2br(htmlspecialchars($s['hero_title'])); ?></h1>
        <p class="hero-desc"><?php echo htmlspecialchars($s['hero_description']); ?></p>
        <div class="hero-buttons">
            <a href="/Hotel/menu.php" class="btn btn-primary">Explore Menu</a>
            <a href="/Hotel/contact.php" class="btn btn-ghost">Find Us</a>
        </div>
    </div>
    <a class="hero-scroll" href="#opening-hours" aria-label="See opening hours">&darr;</a>
</section>

<section class="hours-strip shell" id="opening-hours" aria-label="Opening hours">
    <div class="hours-inner glass-light">
        <div class="hours-item">
            <span class="hours-label"><span class="line-icon sun-icon" aria-hidden="true"></span>Lunch</span>
            <span class="hours-time"><?php echo htmlspecialchars($s['lunch_hours']); ?></span>
        </div>
        <div class="hours-item">
            <span class="hours-label"><span class="line-icon moon-icon" aria-hidden="true"></span>Dinner</span>
            <span class="hours-time"><?php echo htmlspecialchars($s['dinner_hours']); ?></span>
        </div>
        <div class="hours-item">
            <span class="hours-label"><span class="line-icon calendar-icon" aria-hidden="true"></span>Weekly closure</span>
            <span class="hours-time"><?php echo htmlspecialchars($s['closed_day']); ?></span>
        </div>
    </div>
</section>

<section class="intro section-space" data-reveal>
    <div class="intro-layout shell">
        <div class="intro-visual">
            <div class="story-photo photo-frame">
                <img src="/Hotel/images/<?php echo htmlspecialchars($s['story_image']); ?>" alt="<?php echo htmlspecialchars($s['story_title']); ?>" loading="lazy" data-photo>
            </div>
        </div>
        <div class="intro-card">
            <span class="label"><?php echo htmlspecialchars($s['story_label']); ?></span>
            <h2><?php echo htmlspecialchars($s['story_title']); ?></h2>
            <p><?php echo htmlspecialchars($s['story_description']); ?></p>
        </div>
    </div>
</section>

<section class="featured section-space" data-reveal>
    <div class="section-header">
        <span class="label"><?php echo htmlspecialchars($s['featured_label']); ?></span>
        <h2><?php echo htmlspecialchars($s['featured_title']); ?></h2>
    </div>
    <div class="special-grid shell">
        <?php while ($item = $fi->fetch_assoc()): ?>
        <div class="special-item">
            <div class="special-img-wrap photo-frame">
                <img src="/Hotel/images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" loading="lazy" data-photo>
            </div>
            <div class="special-body">
                <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                <p><?php echo htmlspecialchars($item['description']); ?></p>
                <?php if ($item['featured_tag']): ?>
                <span class="tag"><?php echo htmlspecialchars($item['featured_tag']); ?></span>
                <?php endif; ?>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <a class="text-link" href="/Hotel/menu.php">Explore Full Menu <span aria-hidden="true">&rarr;</span></a>
</section>

<section class="reservation shell section-space">
    <div class="reservation-inner glass-dark heritage">
        <div><span class="label">Reservations</span><h2>Join us at the table</h2></div>
        <a href="https://wa.me/<?php echo htmlspecialchars($s['whatsapp']); ?>" class="btn btn-champagne" target="_blank" rel="noopener">Reserve a Table</a>
    </div>
</section>

<?php
$conn->close();
include __DIR__ . '/footer.php';
?>
