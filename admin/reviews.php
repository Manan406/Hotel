<?php
require_once 'auth.php';
require_once '../config.php';
$conn = getDBConnection();

$success = '';
$error = '';
$action = $_GET['action'] ?? 'list';
$edit_item = null;

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = $_POST['customer_name'];
    $rating = (int)$_POST['rating'];
    $review_text = $_POST['review_text'];
    $display_order = (int)$_POST['display_order'];

    if(isset($_POST['add'])) {
        $stmt = $conn->prepare("INSERT INTO reviews (customer_name, rating, review_text, display_order) VALUES (?,?,?,?)");
        $stmt->bind_param("sisi", $customer_name, $rating, $review_text, $display_order);
        if($stmt->execute()) { $success = 'Review added!'; $action = 'list'; }
        else { $error = 'Error adding review.'; }
    }

    if(isset($_POST['edit'])) {
        $id = (int)$_POST['id'];
        $stmt = $conn->prepare("UPDATE reviews SET customer_name=?, rating=?, review_text=?, display_order=? WHERE id=?");
        $stmt->bind_param("sisii", $customer_name, $rating, $review_text, $display_order, $id);
        if($stmt->execute()) { $success = 'Review updated!'; $action = 'list'; }
        else { $error = 'Error updating review.'; }
    }
}

if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM reviews WHERE id=$id");
    $success = 'Review deleted.';
}

if($action === 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $edit_item = $conn->query("SELECT * FROM reviews WHERE id=$id")->fetch_assoc();
}

$reviews = $conn->query("SELECT * FROM reviews ORDER BY display_order");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reviews</title>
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
            <a href="reviews.php" class="active" aria-current="page">Reviews</a>
            <a href="gallery.php">Gallery</a>
            <a href="../index.php" target="_blank">View Site</a>
            <a href="logout.php">Logout</a>
        </nav>
    </aside>

    <main class="content">
        <h1>Reviews</h1>

        <?php if($success): ?><div class="success"><?php echo $success; ?></div><?php endif; ?>
        <?php if($error): ?><div class="error"><?php echo $error; ?></div><?php endif; ?>

        <?php if($action === 'add' || $action === 'edit'): ?>
        <form method="POST">
            <?php if($edit_item): ?>
                <input type="hidden" name="id" value="<?php echo $edit_item['id']; ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="field-customer_name">Customer Name</label>
                <input id="field-customer_name" type="text" name="customer_name" value="<?php echo htmlspecialchars($edit_item['customer_name'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="field-rating">Rating (1–5)</label>
                <select id="field-rating" name="rating" required>
                    <?php for($i = 5; $i >= 1; $i--): ?>
                    <option value="<?php echo $i; ?>" <?php echo ($edit_item && $edit_item['rating'] == $i) ? 'selected' : ''; ?>>
                        <?php echo $i; ?> Star<?php echo $i > 1 ? 's' : ''; ?>
                    </option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="field-review_text">Review Text</label>
                <textarea id="field-review_text" name="review_text" required><?php echo htmlspecialchars($edit_item['review_text'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label for="field-display_order">Display Order</label>
                <input id="field-display_order" type="number" name="display_order" value="<?php echo $edit_item['display_order'] ?? 0; ?>">
            </div>

            <button type="submit" name="<?php echo $edit_item ? 'edit' : 'add'; ?>" class="btn">
                <?php echo $edit_item ? 'Update Review' : 'Add Review'; ?>
            </button>
            <a href="reviews.php" class="btn btn-secondary">Cancel</a>
        </form>

        <?php else: ?>
        <a href="reviews.php?action=add" class="btn add-action">+ Add Review</a>

        <div class="table-scroll" role="region" aria-label="Reviews management table" tabindex="0">
        <table>
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Rating</th>
                    <th>Review</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($review = $reviews->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($review['customer_name']); ?></td>
                    <td><?php for($i=1;$i<=5;$i++) echo $i<=$review['rating']?'★':'☆'; ?></td>
                    <td><?php echo htmlspecialchars(substr($review['review_text'], 0, 80)) . '...'; ?></td>
                    <td class="actions">
                        <a href="reviews.php?action=edit&id=<?php echo $review['id']; ?>">Edit</a>
                        <a href="reviews.php?delete=<?php echo $review['id']; ?>" class="delete" onclick="return confirm('Delete this review?')">Delete</a>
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
