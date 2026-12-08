<?php
require_once __DIR__ . '/config.php';
$conn = getDBConnection();

$s          = $conn->query("SELECT * FROM settings LIMIT 1")->fetch_assoc();
$categories = $conn->query("SELECT DISTINCT category FROM gallery WHERE is_active = 1 ORDER BY category");

include __DIR__ . '/header.php';
?>

<section class="gallery-section">
    <div class="page-banner heritage">
    <span class="label"><?php echo htmlspecialchars($s['gallery_label']); ?></span>
    <h1><?php echo htmlspecialchars($s['gallery_title']); ?></h1>
    </div>

    <?php while ($cat = $categories->fetch_assoc()): ?>
    <?php
        $category = $conn->real_escape_string($cat['category']);
        $images   = $conn->query("SELECT * FROM gallery WHERE category = '$category' AND is_active = 1 ORDER BY display_order");
    ?>
    <div class="gallery-category shell section-space" data-reveal>
        <h2><?php echo htmlspecialchars($cat['category']); ?></h2>
        <div class="gallery-grid">
            <?php while ($img = $images->fetch_assoc()): ?>
            <div class="gallery-photo photo-frame">
                <img src="/Hotel/images/<?php echo htmlspecialchars($img['image']); ?>" alt="<?php echo htmlspecialchars($img['alt_text']); ?>" loading="lazy" data-photo>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    <?php endwhile; ?>
</section>

<?php
$conn->close();
include __DIR__ . '/footer.php';
?>
