<?php
require_once 'auth.php';
require_once '../config.php';
$conn = getDBConnection();

$success = '';
$error   = '';
$action  = $_GET['action'] ?? 'list';
$tab     = $_GET['tab'] ?? 'items'; // 'items' or 'categories'
$edit_item = $edit_cat = null;

// ── Category CRUD ──────────────────────────────────────────
if ($tab === 'categories' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $cname   = $_POST['cat_name'];
    $ctype   = $_POST['cuisine_type'];
    $corder  = (int)$_POST['cat_order'];
    $cactive = isset($_POST['cat_active']) ? 1 : 0;

    if (isset($_POST['add_cat'])) {
        $stmt = $conn->prepare("INSERT INTO menu_categories (name, cuisine_type, display_order, is_active) VALUES (?,?,?,?)");
        $stmt->bind_param("ssii", $cname, $ctype, $corder, $cactive);
        $success = $stmt->execute() ? 'Category added!' : 'Error: ' . $conn->error;
    }
    if (isset($_POST['edit_cat'])) {
        $id = (int)$_POST['cat_id'];
        $stmt = $conn->prepare("UPDATE menu_categories SET name=?, cuisine_type=?, display_order=?, is_active=? WHERE id=?");
        $stmt->bind_param("ssiii", $cname, $ctype, $corder, $cactive, $id);
        $success = $stmt->execute() ? 'Category updated!' : 'Error: ' . $conn->error;
    }
}

if ($tab === 'categories' && isset($_GET['delete_cat'])) {
    $id = (int)$_GET['delete_cat'];
    $conn->query("DELETE FROM menu_categories WHERE id=$id");
    $success = 'Category deleted.';
}

if ($tab === 'categories' && $action === 'edit_cat' && isset($_GET['id'])) {
    $edit_cat = $conn->query("SELECT * FROM menu_categories WHERE id=" . (int)$_GET['id'])->fetch_assoc();
}

// ── Item CRUD ──────────────────────────────────────────────
if ($tab === 'items' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = $_POST['name'];
    $cat_id      = (int)$_POST['category_id'];
    $desc        = $_POST['description'];
    $price       = (float)$_POST['price'];
    $image       = $_POST['image'];
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $ftag        = $_POST['featured_tag'];
    $dorder      = (int)$_POST['display_order'];

    if (isset($_POST['add'])) {
        $stmt = $conn->prepare("INSERT INTO menu_items (category_id,name,description,price,image,is_featured,featured_tag,display_order) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->bind_param("issdsiis", $cat_id, $name, $desc, $price, $image, $is_featured, $ftag, $dorder);
        $success = $stmt->execute() ? 'Item added!' : 'Error: ' . $conn->error;
        $action = 'list';
    }
    if (isset($_POST['edit'])) {
        $id = (int)$_POST['id'];
        $stmt = $conn->prepare("UPDATE menu_items SET category_id=?,name=?,description=?,price=?,image=?,is_featured=?,featured_tag=?,display_order=? WHERE id=?");
        $stmt->bind_param("issdsiisi", $cat_id, $name, $desc, $price, $image, $is_featured, $ftag, $dorder, $id);
        $success = $stmt->execute() ? 'Item updated!' : 'Error: ' . $conn->error;
        $action = 'list';
    }
}

if ($tab === 'items' && isset($_GET['delete'])) {
    $conn->query("DELETE FROM menu_items WHERE id=" . (int)$_GET['delete']);
    $success = 'Item deleted.';
}

if ($tab === 'items' && $action === 'edit' && isset($_GET['id'])) {
    $edit_item = $conn->query("SELECT * FROM menu_items WHERE id=" . (int)$_GET['id'])->fetch_assoc();
}

// ── Data for lists ─────────────────────────────────────────
$cat_list = [];
$cr = $conn->query("SELECT * FROM menu_categories ORDER BY cuisine_type, display_order");
while ($c = $cr->fetch_assoc()) $cat_list[] = $c;

$cuisine_types = ['Kathiyavadi', 'Punjabi', 'Special'];

$items_res = $conn->query("SELECT mi.*, mc.name as cat_name, mc.cuisine_type FROM menu_items mi JOIN menu_categories mc ON mi.category_id=mc.id ORDER BY mc.cuisine_type, mc.display_order, mi.display_order");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Menu</title>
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
            <a href="menu.php" class="active" aria-current="page">Menu</a>
            <a href="reviews.php">Reviews</a>
            <a href="gallery.php">Gallery</a>
            <a href="../index.php" target="_blank">View Site</a>
            <a href="logout.php">Logout</a>
        </nav>
    </aside>

    <main class="content">
        <h1>Menu Management</h1>

        <?php if ($success): ?><div class="success"><?php echo $success; ?></div><?php endif; ?>
        <?php if ($error):   ?><div class="error"><?php echo $error; ?></div><?php endif; ?>

        <!-- Tab Bar -->
        <div class="tab-bar">
            <a href="menu.php?tab=items"><button class="tab-btn <?php echo $tab==='items'?'active':''; ?>">Menu Items</button></a>
            <a href="menu.php?tab=categories"><button class="tab-btn <?php echo $tab==='categories'?'active':''; ?>">Categories</button></a>
        </div>

        <?php if ($tab === 'categories'): ?>
        <!-- ── CATEGORIES ── -->
        <?php if ($action === 'add' || $action === 'edit_cat'): ?>
        <form method="POST" action="menu.php?tab=categories">
            <?php if ($edit_cat): ?>
                <input type="hidden" name="cat_id" value="<?php echo $edit_cat['id']; ?>">
            <?php endif; ?>
            <div class="form-group">
                <label for="field-cat_name">Category Name</label>
                <input id="field-cat_name" type="text" name="cat_name" value="<?php echo htmlspecialchars($edit_cat['name'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="field-cuisine_type">Cuisine Type</label>
                <select id="field-cuisine_type" name="cuisine_type" required>
                    <?php foreach ($cuisine_types as $ct): ?>
                    <option value="<?php echo $ct; ?>" <?php echo ($edit_cat && $edit_cat['cuisine_type']===$ct)?'selected':''; ?>>
                        <?php echo $ct; ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="field-cat_order">Display Order</label>
                <input id="field-cat_order" type="number" name="cat_order" value="<?php echo $edit_cat['display_order'] ?? 0; ?>">
            </div>
            <div class="form-group">
                <label><input type="checkbox" name="cat_active" <?php echo (!$edit_cat || $edit_cat['is_active']) ? 'checked' : ''; ?>> Active</label>
            </div>
            <button type="submit" name="<?php echo $edit_cat ? 'edit_cat' : 'add_cat'; ?>" class="btn">
                <?php echo $edit_cat ? 'Update Category' : 'Add Category'; ?>
            </button>
            <a href="menu.php?tab=categories" class="btn btn-secondary">Cancel</a>
        </form>

        <?php else: ?>
        <a href="menu.php?tab=categories&action=add" class="btn add-action">+ Add Category</a>
        <div class="table-scroll" role="region" aria-label="Menu management table" tabindex="0">
        <table>
            <thead><tr><th>Name</th><th>Cuisine Type</th><th>Order</th><th>Active</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($cat_list as $cat): ?>
                <tr>
                    <td><?php echo htmlspecialchars($cat['name']); ?></td>
                    <td><span class="cuisine-tag tag-<?php echo htmlspecialchars($cat['cuisine_type']); ?>"><?php echo htmlspecialchars($cat['cuisine_type']); ?></span></td>
                    <td><?php echo $cat['display_order']; ?></td>
                    <td><span class="status<?php echo $cat['is_active'] ? ' is-active' : ''; ?>"><?php echo $cat['is_active'] ? 'Active' : 'Inactive'; ?></span></td>
                    <td class="actions">
                        <a href="menu.php?tab=categories&action=edit_cat&id=<?php echo $cat['id']; ?>">Edit</a>
                        <a href="menu.php?tab=categories&delete_cat=<?php echo $cat['id']; ?>" class="delete" onclick="return confirm('Delete category and all its items?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>

        <?php else: ?>
        <!-- ── ITEMS ── -->
        <?php if ($action === 'add' || $action === 'edit'): ?>
        <form method="POST" action="menu.php?tab=items">
            <?php if ($edit_item): ?>
                <input type="hidden" name="id" value="<?php echo $edit_item['id']; ?>">
            <?php endif; ?>
            <div class="form-group">
                <label for="field-category_id">Category</label>
                <select id="field-category_id" name="category_id" required>
                    <?php foreach ($cat_list as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo ($edit_item && $edit_item['category_id']==$cat['id'])?'selected':''; ?>>
                        [<?php echo htmlspecialchars($cat['cuisine_type']); ?>] <?php echo htmlspecialchars($cat['name']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="field-name">Item Name</label>
                <input id="field-name" type="text" name="name" value="<?php echo htmlspecialchars($edit_item['name'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="field-description">Description</label>
                <textarea id="field-description" name="description"><?php echo htmlspecialchars($edit_item['description'] ?? ''); ?></textarea>
            </div>
            <div class="form-group">
                <label for="field-price">Price (₹)</label>
                <input id="field-price" type="number" name="price" step="0.01" value="<?php echo $edit_item['price'] ?? ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="field-image">Image Filename (e.g. thali.jpg)</label>
                <input id="field-image" type="text" name="image" value="<?php echo htmlspecialchars($edit_item['image'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label><input type="checkbox" name="is_featured" <?php echo ($edit_item && $edit_item['is_featured']) ? 'checked' : ''; ?>> Featured on Homepage</label>
            </div>
            <div class="form-group">
                <label for="field-featured_tag">Badge Tag (e.g. Most Loved, Chef's Pick)</label>
                <input id="field-featured_tag" type="text" name="featured_tag" value="<?php echo htmlspecialchars($edit_item['featured_tag'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="field-display_order">Display Order</label>
                <input id="field-display_order" type="number" name="display_order" value="<?php echo $edit_item['display_order'] ?? 0; ?>">
            </div>
            <button type="submit" name="<?php echo $edit_item ? 'edit' : 'add'; ?>" class="btn">
                <?php echo $edit_item ? 'Update Item' : 'Add Item'; ?>
            </button>
            <a href="menu.php?tab=items" class="btn btn-secondary">Cancel</a>
        </form>

        <?php else: ?>
        <a href="menu.php?tab=items&action=add" class="btn add-action">+ Add Item</a>
        <div class="table-scroll" role="region" aria-label="Menu management table" tabindex="0">
        <table>
            <thead><tr><th>Image</th><th>Name</th><th>Cuisine</th><th>Category</th><th>Price</th><th>Featured</th><th>Actions</th></tr></thead>
            <tbody>
                <?php while ($item = $items_res->fetch_assoc()): ?>
                <tr>
                    <td><img src="../images/<?php echo htmlspecialchars($item['image']); ?>" class="preview" alt="" onerror="this.style.display='none'"></td>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td><span class="cuisine-tag tag-<?php echo htmlspecialchars($item['cuisine_type']); ?>"><?php echo htmlspecialchars($item['cuisine_type']); ?></span></td>
                    <td><?php echo htmlspecialchars($item['cat_name']); ?></td>
                    <td>₹<?php echo number_format($item['price'], 0); ?></td>
                    <td><?php echo $item['is_featured'] ? '✓' : '—'; ?></td>
                    <td class="actions">
                        <a href="menu.php?tab=items&action=edit&id=<?php echo $item['id']; ?>">Edit</a>
                        <a href="menu.php?tab=items&delete=<?php echo $item['id']; ?>" class="delete" onclick="return confirm('Delete?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </main>
</div>
</body>
</html>
<?php $conn->close(); ?>
