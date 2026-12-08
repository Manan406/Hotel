<?php
require_once 'auth.php';
require_once '../config.php';
$conn = getDBConnection();

// Get counts
$menu_count = $conn->query("SELECT COUNT(*) as count FROM menu_items WHERE is_active = 1")->fetch_assoc()['count'];
$review_count = $conn->query("SELECT COUNT(*) as count FROM reviews WHERE is_active = 1")->fetch_assoc()['count'];
$gallery_count = $conn->query("SELECT COUNT(*) as count FROM gallery WHERE is_active = 1")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Jost:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <div class="admin-container">
        <aside class="sidebar">
            <h2>Admin Panel</h2>
            <nav>
                <a href="dashboard.php" class="active" aria-current="page">Dashboard</a>
                <a href="settings.php">Site Settings</a>
                <a href="menu.php">Menu Items</a>
                <a href="reviews.php">Reviews</a>
                <a href="gallery.php">Gallery</a>
                <a href="../index.php" target="_blank">View Site</a>
                <a href="logout.php">Logout</a>
            </nav>
        </aside>

        <main class="content">
            <h1>Dashboard</h1>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Menu Items</h3>
                    <p class="stat-number"><?php echo $menu_count; ?></p>
                    <a href="menu.php">Manage →</a>
                </div>

                <div class="stat-card">
                    <h3>Reviews</h3>
                    <p class="stat-number"><?php echo $review_count; ?></p>
                    <a href="reviews.php">Manage →</a>
                </div>

                <div class="stat-card">
                    <h3>Gallery Images</h3>
                    <p class="stat-number"><?php echo $gallery_count; ?></p>
                    <a href="gallery.php">Manage →</a>
                </div>
            </div>

            <div class="quick-links">
                <h2>Quick Actions</h2>
                <div class="action-buttons">
                    <a href="settings.php" class="btn">Edit Site Settings</a>
                    <a href="menu.php?action=add" class="btn">Add Menu Item</a>
                    <a href="reviews.php?action=add" class="btn">Add Review</a>
                    <a href="gallery.php?action=add" class="btn">Add Gallery Image</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
<?php $conn->close(); ?>
