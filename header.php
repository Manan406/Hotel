<?php
if (!isset($conn)) {
    require_once __DIR__ . '/config.php';
    $conn = getDBConnection();
}
if (!isset($s)) {
    $s = $conn->query("SELECT * FROM settings LIMIT 1")->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($s['site_name']); ?> — <?php echo htmlspecialchars($s['tagline']); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Jost:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/Hotel/style.css">
</head>
<body>
<?php
$navLinks = ['index.php' => 'Home', 'menu.php' => 'Menu', 'gallery.php' => 'Gallery', 'contact.php' => 'Contact'];
$currentPage = basename($_SERVER['SCRIPT_NAME']);
?>
<a class="skip-link" href="#main-content">Skip to content</a>
<header class="site-header glass-light">
    <a class="logo" href="/Hotel/index.php"><?php echo htmlspecialchars($s['site_name']); ?></a>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" hidden>
        <span class="hamburger" aria-hidden="true"></span> Menu
    </button>
    <nav class="site-nav" id="site-nav" aria-label="Main navigation">
        <ul class="nav-links">
            <?php foreach ($navLinks as $route => $label): ?>
            <li><a href="/Hotel/<?php echo $route; ?>"<?php echo $route === $currentPage ? ' aria-current="page"' : ''; ?>><?php echo $label; ?></a></li>
            <?php endforeach; ?>
        </ul>
        <a href="https://wa.me/<?php echo htmlspecialchars($s['whatsapp']); ?>" class="nav-cta" target="_blank" rel="noopener">Reserve a Table</a>
    </nav>
</header>
<script src="/Hotel/site.js" defer></script>
<main id="main-content">
