<?php
require_once 'auth.php';
require_once '../config.php';
$conn = getDBConnection();

$success = '';
$error = '';
$action = $_GET['action'] ?? 'list';
$edit_item = null;

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = $_POST['category'];
    $image = $_POST['image'];
    $alt_text = $_POST['alt_text'];
    $display_order = (int)$_POST['display_order'];

    if(isset($_POST['add'])) {
        $stmt = $conn->prepare("INSERT INTO gallery (category, image, alt_text, display_order) VALUES (?,?,?,?)");
        $stmt->bind_param("sssi", $category, $image, $alt_text, $display_order);
        if($stmt->execute()) { $success = 'Image added!'; $action = 'list'; }
        else { $error = 'Error adding image.'; }
    }

    if(isset($_POST['edit'])) {
        $id = (int)$_POST['id'];
        $stmt = $conn->prepare("UPDATE gallery SET category=?, image=?, alt_text=?, display_order=? WHERE id=?");
        $stmt->bind_param("sssii", $category, $image, $alt_text, $display_order, $id);
        if($stmt->execute()) { $success = 'Image updated!'; $action = 'list'; }
        else { $error = 'Error updating image.'; }
    }
}

if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM gallery WHERE id=$id");
    $success = 'Image deleted.';
}

if($action === 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $edit_item = $conn->query("SELECT * FROM gallery WHERE id=$id")->fetch_assoc();
}

$images = $conn->query("SELECT * FROM gallery ORDER BY category, display_order");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Gallery</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Jost:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
<div class="admin-container">
    <aside class="sidebar">
        <h2>Admin Panel</h2>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="settings.php">Site Settings</a>
            <a href="menu.php">Menu Items</a>
            <a href="reviews.php">Reviews</a>
            <a href="gallery.php" class="active" aria-current="page">Gallery</a>
            <a href="../index.php" target="_blank">View Site</a>
            <a href="logout.php">Logout</a>
        </nav>
    </aside>

    <main class="content">
        <h1>Gallery</h1>

        <?php if($success): ?><div class="success"><?php echo $success; ?></div><?php endif; ?>
        <?php if($error): ?><div class="error"><?php echo $error; ?></div><?php endif; ?>

        <?php if($action === 'add' || $action === 'edit'): ?>
        <form method="POST">
            <?php if($edit_item): ?>
                <input type="hidden" name="id" value="<?php echo $edit_item['id']; ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="field-category">Category</label>
                <input id="field-category" type="text" name="category" value="<?php echo htmlspecialchars($edit_item['category'] ?? ''); ?>" placeholder="e.g. Our Food" required>
            </div>

            <div class="form-group">
                <label for="field-image">Image Filename (e.g. food1.jpg)</label>
                <input id="field-image" type="text" name="image" value="<?php echo htmlspecialchars($edit_item['image'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="field-alt_text">Alt Text</label>
                <input id="field-alt_text" type="text" name="alt_text" value="<?php echo htmlspecialchars($edit_item['alt_text'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="field-display_order">Display Order</label>
                <input id="field-display_order" type="number" name="display_order" value="<?php echo $edit_item['display_order'] ?? 0; ?>">
            </div>

            <button type="submit" name="<?php echo $edit_item ? 'edit' : 'add'; ?>" class="btn">
                <?php echo $edit_item ? 'Update Image' : 'Add Image'; ?>
            </button>
            <a href="gallery.php" class="btn btn-secondary">Cancel</a>
        </form>

        <?php else: ?>
        <a href="gallery.php?action=add" class="btn add-action">+ Add Image</a>

        <div class="table-scroll" role="region" aria-label="Gallery management table" tabindex="0">
        <table>
            <thead>
                <tr>
                    <th>Preview</th>
                    <th>Category</th>
                    <th>Filename</th>
                    <th>Alt Text</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($img = $images->fetch_assoc()): ?>
                <tr>
                    <td><img src="../images/<?php echo htmlspecialchars($img['image']); ?>" class="preview" alt="" onerror="this.style.display='none'"></td>
                    <td><?php echo htmlspecialchars($img['category']); ?></td>
                    <td><?php echo htmlspecialchars($img['image']); ?></td>
                    <td><?php echo htmlspecialchars($img['alt_text']); ?></td>
                    <td class="actions">
                        <a href="gallery.php?action=edit&id=<?php echo $img['id']; ?>">Edit</a>
                        <a href="gallery.php?delete=<?php echo $img['id']; ?>" class="delete" onclick="return confirm('Delete this image?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </main>
</div>
</body>
</html>
<?php $conn->close(); ?>
