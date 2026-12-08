<?php
require_once 'auth.php';
require_once '../config.php';
$conn = getDBConnection();

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = [
        'site_name','tagline',
        'hero_subtitle','hero_title','hero_description',
        'story_label','story_title','story_image','story_description',
        'featured_label','featured_title',
        'menu_label','menu_title',
        'gallery_label','gallery_title',
        'contact_label','contact_title','reviews_title',
        'footer_copyright',
        'phone','email','address','whatsapp','map_embed_url',
        'lunch_hours','dinner_hours','closed_day'
    ];

    $sets   = [];
    $params = [];
    $types  = '';
    foreach ($fields as $f) {
        $sets[]   = "$f = ?";
        $params[] = $_POST[$f] ?? '';
        $types   .= 's';
    }
    $params[] = 1;
    $types   .= 'i';

    $stmt = $conn->prepare("UPDATE settings SET " . implode(', ', $sets) . " WHERE id = ?");
    $stmt->bind_param($types, ...$params);
    $success = $stmt->execute() ? 'Settings saved!' : 'Error: ' . $conn->error;
}

$s = $conn->query("SELECT * FROM settings LIMIT 1")->fetch_assoc();

function field($label, $name, $s, $type = 'input') {
    $val = htmlspecialchars($s[$name] ?? '');
    echo "<div class='form-group'><label for='field-$name'>$label</label>";
    if ($type === 'textarea') {
        echo "<textarea id='field-$name' name='$name'>$val</textarea>";
    } else {
        echo "<input id='field-$name' type='text' name='$name' value='$val'>";
    }
    echo "</div>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Settings</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Jost:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
<div class="admin-container">
    <aside class="sidebar">
        <h2>Admin Panel</h2>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="settings.php" class="active" aria-current="page">Site Settings</a>
            <a href="menu.php">Menu Items</a>
            <a href="reviews.php">Reviews</a>
            <a href="gallery.php">Gallery</a>
            <a href="../index.php" target="_blank">View Site</a>
            <a href="logout.php">Logout</a>
        </nav>
    </aside>

    <main class="content">
        <h1>Site Settings</h1>

        <?php if ($success): ?><div class="success"><?php echo $success; ?></div><?php endif; ?>
        <?php if ($error):   ?><div class="error"><?php echo $error; ?></div><?php endif; ?>

        <form method="POST">

            <h2 class="form-section">General</h2>
            <?php field('Site Name', 'site_name', $s); ?>
            <?php field('Tagline', 'tagline', $s); ?>
            <?php field('Footer Copyright Text', 'footer_copyright', $s); ?>

            <h2 class="form-section">Hero Section</h2>
            <?php field('Hero Subtitle (e.g. Est. 2010 · Saurashtra)', 'hero_subtitle', $s); ?>
            <?php field('Hero Title', 'hero_title', $s); ?>
            <?php field('Hero Description', 'hero_description', $s, 'textarea'); ?>

            <h2 class="form-section">Our Story Section</h2>
            <?php field('Story Label (small text above title)', 'story_label', $s); ?>
            <?php field('Story Title', 'story_title', $s); ?>
            <?php field('Story Image Filename (place in images/ folder)', 'story_image', $s); ?>
            <?php field('Story Description', 'story_description', $s, 'textarea'); ?>

            <h2 class="form-section">Featured / Specials Section</h2>
            <?php field('Featured Label', 'featured_label', $s); ?>
            <?php field('Featured Title', 'featured_title', $s); ?>

            <h2 class="form-section">Menu Page</h2>
            <?php field('Menu Label', 'menu_label', $s); ?>
            <?php field('Menu Title', 'menu_title', $s); ?>

            <h2 class="form-section">Gallery Page</h2>
            <?php field('Gallery Label', 'gallery_label', $s); ?>
            <?php field('Gallery Title', 'gallery_title', $s); ?>

            <h2 class="form-section">Contact Page</h2>
            <?php field('Contact Label', 'contact_label', $s); ?>
            <?php field('Contact Title', 'contact_title', $s); ?>
            <?php field('Reviews Section Title', 'reviews_title', $s); ?>

            <h2 class="form-section">Contact Information</h2>
            <?php field('Phone', 'phone', $s); ?>
            <?php field('Email', 'email', $s); ?>
            <?php field('Address', 'address', $s, 'textarea'); ?>
            <?php field('WhatsApp Number (with country code, no +)', 'whatsapp', $s); ?>
            <?php field('Google Maps Embed URL', 'map_embed_url', $s, 'textarea'); ?>

            <h2 class="form-section">Opening Hours</h2>
            <?php field('Lunch Hours', 'lunch_hours', $s); ?>
            <?php field('Dinner Hours', 'dinner_hours', $s); ?>
            <?php field('Closed Day', 'closed_day', $s); ?>

            <button type="submit" class="btn">Save All Settings</button>
        </form>
    </main>
</div>
</body>
</html>
<?php $conn->close(); ?>
