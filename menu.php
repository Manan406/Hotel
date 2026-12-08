<?php
require_once __DIR__ . '/config.php';
$conn = getDBConnection();

$s = $conn->query("SELECT * FROM settings LIMIT 1")->fetch_assoc();

// Build: cuisine_type => [ category => [ items ] ]
$menu = [];
$cat_res = $conn->query("SELECT * FROM menu_categories WHERE is_active = 1 ORDER BY display_order");
while ($cat = $cat_res->fetch_assoc()) {
    $cat_id    = (int)$cat['id'];
    $items_res = $conn->query("SELECT * FROM menu_items WHERE category_id = $cat_id AND is_active = 1 ORDER BY display_order");
    $items = [];
    while ($item = $items_res->fetch_assoc()) $items[] = $item;
    if (!empty($items)) {
        $type = trim($cat['cuisine_type']);
        $cat['items'] = $items;
        $menu[$type][] = $cat;
    }
}

$cuisine_types = array_keys($menu);
$first_cuisine = $cuisine_types[0] ?? '';

include __DIR__ . '/header.php';
?>

<section class="menu-section">
    <div class="page-banner heritage">
    <span class="label"><?php echo htmlspecialchars($s['menu_label']); ?></span>
    <h1><?php echo htmlspecialchars($s['menu_title']); ?></h1>
    </div>

    <div class="menu-content shell section-space">
    <!-- Level 1: Cuisine Type Tabs -->
    <div class="cuisine-tabs">
        <?php foreach ($cuisine_types as $i => $type): ?>
        <button class="cuisine-tab <?php echo $i === 0 ? 'active' : ''; ?>"
                aria-pressed="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                data-cuisine="<?php echo htmlspecialchars($type); ?>">
            <span class="cuisine-tab-icon" aria-hidden="true"></span>
            <span><?php echo htmlspecialchars($type); ?></span>
        </button>
        <?php endforeach; ?>
    </div>

    <!-- Level 2: Per-cuisine panels -->
    <?php foreach ($menu as $cuisine_type => $categories): ?>
    <div class="cuisine-panel <?php echo $cuisine_type === $first_cuisine ? 'active' : ''; ?>"
         data-panel="<?php echo htmlspecialchars($cuisine_type); ?>">

        <!-- Sub-category tabs -->
        <div class="sub-tabs">
            <?php foreach ($categories as $i => $cat): ?>
            <button class="sub-tab <?php echo $i === 0 ? 'active' : ''; ?>"
                    aria-pressed="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                data-sub="<?php echo htmlspecialchars($cuisine_type . '_' . $cat['id']); ?>">
                <?php echo htmlspecialchars($cat['name']); ?>
            </button>
            <?php endforeach; ?>
        </div>

        <!-- Sub-category item grids -->
        <?php foreach ($categories as $i => $cat): ?>
        <div class="sub-panel <?php echo $i === 0 ? 'active' : ''; ?>"
             data-subpanel="<?php echo htmlspecialchars($cuisine_type . '_' . $cat['id']); ?>">
            <div class="menu-grid">
                <?php foreach ($cat['items'] as $item): ?>
                <div class="menu-item">
                    <div class="menu-item-img photo-frame">
                        <img src="/Hotel/images/<?php echo htmlspecialchars($item['image']); ?>"
                             alt="<?php echo htmlspecialchars($item['name']); ?>"
                             loading="lazy" data-photo>
                        <?php if (!empty($item['featured_tag'])): ?>
                        <span class="item-badge"><?php echo htmlspecialchars($item['featured_tag']); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="menu-item-body">
                        <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                        <?php if (!empty($item['description'])): ?>
                        <p class="item-desc"><?php echo htmlspecialchars($item['description']); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="menu-item-footer">
                        <span class="price">₹<?php echo number_format($item['price'], 0); ?></span>
                        <a href="https://wa.me/<?php echo htmlspecialchars($s['whatsapp']); ?>?text=<?php echo urlencode('I want to order: ' . $item['name']); ?>"
                           class="order-btn" target="_blank" rel="noopener">Order</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>

    </div>
    <?php endforeach; ?>
    </div>
</section>

<script>
(function () {
    // Level 1 — Cuisine type tabs
    document.querySelectorAll('.cuisine-tab').forEach(tab => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('.cuisine-tab').forEach(t => {
                t.classList.remove('active');
                t.setAttribute('aria-pressed', 'false');
            });
            document.querySelectorAll('.cuisine-panel').forEach(p => p.classList.remove('active'));
            tab.classList.add('active');
            tab.setAttribute('aria-pressed', 'true');
            const panel = document.querySelector(`.cuisine-panel[data-panel="${CSS.escape(tab.dataset.cuisine)}"]`);
            if (panel) panel.classList.add('active');
        });
    });

    // Level 2 — Sub-category tabs (scoped per cuisine panel)
    document.querySelectorAll('.sub-tab').forEach(tab => {
        tab.addEventListener('click', () => {
            const panel = tab.closest('.cuisine-panel');
            panel.querySelectorAll('.sub-tab').forEach(t => {
                t.classList.remove('active');
                t.setAttribute('aria-pressed', 'false');
            });
            panel.querySelectorAll('.sub-panel').forEach(p => p.classList.remove('active'));
            tab.classList.add('active');
            tab.setAttribute('aria-pressed', 'true');
            const sub = panel.querySelector(`.sub-panel[data-subpanel="${CSS.escape(tab.dataset.sub)}"]`);
            if (sub) sub.classList.add('active');
        });
    });
})();
</script>

<?php
$conn->close();
include __DIR__ . '/footer.php';
?>
