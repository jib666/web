<?php
ob_start();

/* ---------- Products from the database ---------- */
require_once __DIR__ . '/../models/productmodel.php';
$productModel = new ProductModel();
$dbProducts   = $productModel->readAll();

/* Map each row to the fields this page uses.
   If your column names are different, change them here only. */
$products = [];
foreach ($dbProducts as $row) {
    $products[] = [
        'name'     => $row['fld_product_name'] ?? '',
        'category' => $row['fld_product_category'] ?? 'Others',
        'brand'    => $row['fld_product_brand'] ?? '',
        'price'    => (float) ($row['fld_product_price'] ?? 0),
        'image'    => $row['fld_product_image'] ?? '',
    ];
}


/* ---------- Pagination ---------- */
$perPage    = 8;
$totalItems = count($products);
$totalPages = max(1, (int) ceil($totalItems / $perPage));
$page       = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$page       = max(1, min($page, $totalPages));
$offset     = ($page - 1) * $perPage;
$pageItems  = array_slice($products, $offset, $perPage);
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="bi bi-tree-fill me-2"> Welcome to the World Beyond the Wild   </h2>
        <p class="text-muted mb-0">TrailForge offers durable, lightweight, and compact camping cookware mess kits designed for outdoor adventures. Perfect for camping, hiking, and travelling, our products make cooking outdoors easy and convenient.</p>
    </div>
</div>

<!-- ===================== INTRO SLIDESHOW (text only) ===================== -->
<?php
$introSlides = [
    ['icon' => 'bi-tree-fill',   'step' => '',   'kicker' => 'Welcome to TrailForge',   'title' => 'No Camp Is Complete Without a Hot Meal',
     'text' => 'The outdoors makes everyone hungry. The right cookware turns any campsite into your own kitchen.',
     'from' => '#0b3d2e', 'to' => '#2e7d32'],
    ['icon' => 'bi-fire',        'step' => '01', 'kicker' => 'The Basics: Heat',         'title' => 'Start With Fire',
     'text' => 'A compact gas stove lights in seconds, shrugs off the wind and boils water fast. It is the heart of every camp kitchen.',
     'from' => '#5d1a00', 'to' => '#e65100', 'flame' => true],
    ['icon' => 'bi-bag-check',   'step' => '02', 'kicker' => 'The Basics: Cookware',     'title' => 'Cook Like You Are at Home',
     'text' => 'A nesting cookset packs pots, pans and lids into one small bundle, sized for you or the whole family.',
     'from' => '#0d2b45', 'to' => '#1e6091'],
    ['icon' => 'bi-cup-hot',     'step' => '03', 'kicker' => 'The Basics: Drinks',       'title' => 'Sunrise Deserves Fresh Coffee',
     'text' => 'A stainless kettle and an insulated mug give you hot drinks on the coldest mornings.',
     'from' => '#3e2723', 'to' => '#8d6e63'],
    ['icon' => 'bi-egg-fried',   'step' => '04', 'kicker' => 'The Basics: Eating',       'title' => 'Eat Well, Pack Light',
     'text' => 'Folding and nesting cutlery and utensils take almost no room in your bag, but make every meal easier.',
     'from' => '#004d40', 'to' => '#26a69a'],
    ['icon' => 'bi-tools',       'step' => '05', 'kicker' => 'Do Not Forget',            'title' => 'Never Run Out of Gas',
     'text' => 'Always bring a spare cartridge and the little extras that keep dinner going when the plan changes.',
     'from' => '#4a2c00', 'to' => '#f57c00'],
    ['icon' => 'bi-stars',       'step' => '',   'kicker' => 'Your Adventure Starts Here', 'title' => 'Ready to Cook Beyond the Wild?',
     'text' => 'Tell us what you need and we will suggest the best gear for your trip.',
     'from' => '#1a237e', 'to' => '#7b1fa2', 'cta' => true],
];
?>

<style>
    .intro-slide { position: relative; min-height: 380px; color: #fff; overflow: hidden; display: flex; align-items: center; }
    .intro-slide .watermark { position: absolute; right: 3%; bottom: -30px; font-size: 16rem; font-weight: 800; line-height: 1; opacity: .09; user-select: none; }
    .intro-slide .content { position: relative; z-index: 2; padding: 2.5rem 4.5rem 4rem; width: 100%; }
    .intro-slide .kicker { letter-spacing: .25em; text-transform: uppercase; font-size: .8rem; opacity: .85; }
    .intro-slide h2 { font-weight: 800; font-size: clamp(1.7rem, 4vw, 2.8rem); text-shadow: 0 2px 12px rgba(0,0,0,.35); }
    .intro-slide p.lead { max-width: 640px; opacity: .95; }

    .intro-icon { font-size: 5rem; display: inline-block; animation: introFloat 3.2s ease-in-out infinite; filter: drop-shadow(0 0 18px rgba(255,255,255,.6)); }
    .intro-icon.flame { animation: introFlicker 1.1s ease-in-out infinite alternate; color: #ffd27a; filter: drop-shadow(0 0 22px rgba(255,140,0,.95)); }

    /* Text fades up when a slide arrives (also while it is sliding in, so it never flickers) */
    .carousel-item.active .anim, .carousel-item-next .anim, .carousel-item-prev .anim { animation: introUp .8s ease both; }
    .carousel-item .d1 { animation-delay: .15s !important; }
    .carousel-item .d2 { animation-delay: .35s !important; }
    .carousel-item .d3 { animation-delay: .55s !important; }
    .carousel-item .d4 { animation-delay: .75s !important; }

    /* Floating sparks */
    .ember { position: absolute; bottom: -10px; width: 6px; height: 6px; border-radius: 50%; background: #ffd27a; box-shadow: 0 0 8px 2px rgba(255,170,60,.85); opacity: 0; animation: introRise linear infinite; z-index: 1; }

    /* Progress line along the bottom */
    .intro-progress { position: absolute; left: 0; bottom: 0; height: 4px; width: 0; background: rgba(255,255,255,.9); z-index: 3; }
    .carousel-item.active .intro-progress { animation: introFill 5s linear forwards; }
    #introCarousel:hover .intro-progress { animation-play-state: paused; }

    #introCarousel .carousel-indicators { z-index: 4; margin-bottom: .6rem; }

    @keyframes introUp { from { opacity: 0; transform: translateY(28px); } to { opacity: 1; transform: none; } }
    @keyframes introFloat { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-12px); } }
    @keyframes introFlicker { from { transform: scale(.94) rotate(-3deg); } to { transform: scale(1.08) rotate(3deg); } }
    @keyframes introRise { 0% { transform: translateY(0) scale(1); opacity: 0; } 15% { opacity: 1; } 100% { transform: translateY(-380px) translateX(25px) scale(.3); opacity: 0; } }
    @keyframes introFill { from { width: 0; } to { width: 100%; } }

    @media (max-width: 767.98px) {
        .intro-slide .content { padding: 2rem 3.2rem 4rem; text-align: center; }
        .intro-slide .watermark { font-size: 9rem; }
        .intro-icon { font-size: 3.5rem; }
    }
    @media (prefers-reduced-motion: reduce) {
        .intro-slide *, .intro-icon, .ember { animation: none !important; opacity: 1; }
        .ember { display: none; }
    }
</style>

<div class="card shadow border-0 mb-4 overflow-hidden">
    <div id="introCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">

        <div class="carousel-indicators">
            <?php foreach ($introSlides as $i => $s): ?>
                <button type="button" data-bs-target="#introCarousel" data-bs-slide-to="<?= $i ?>"
                        class="<?= $i === 0 ? 'active' : '' ?>"
                        <?= $i === 0 ? 'aria-current="true"' : '' ?>
                        aria-label="Slide <?= $i + 1 ?>"></button>
            <?php endforeach; ?>
        </div>

        <div class="carousel-inner">
            <?php foreach ($introSlides as $i => $s): ?>
                <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                    <div class="intro-slide" style="background: linear-gradient(135deg, <?= $s['from'] ?>, <?= $s['to'] ?>);">

                        <?php if ($s['step'] !== ''): ?>
                            <div class="watermark" aria-hidden="true"><?= $s['step'] ?></div>
                        <?php endif; ?>

                        <?php for ($k = 0; $k < 10; $k++): ?>
                            <span class="ember" style="left: <?= ($k * 37 + 11) % 95 ?>%; animation-delay: <?= $k * 0.6 ?>s; animation-duration: <?= 4 + ($k % 4) ?>s;"></span>
                        <?php endfor; ?>

                        <div class="content">
                            <div class="row align-items-center g-4">
                                <div class="col-md-3 text-center anim">
                                    <i class="bi <?= $s['icon'] ?> intro-icon <?= !empty($s['flame']) ? 'flame' : '' ?>"></i>
                                </div>
                                <div class="col-md-9">
                                    <div class="kicker mb-2 anim d1">
                                        <?= $s['step'] !== '' ? htmlspecialchars($s['step']) . ' &middot; ' : '' ?><?= htmlspecialchars($s['kicker']) ?>
                                    </div>
                                    <h2 class="mb-3 anim d2"><?= htmlspecialchars($s['title']) ?></h2>
                                    <p class="lead mb-3 anim d3"><?= htmlspecialchars($s['text']) ?></p>
                                    <?php if (!empty($s['cta'])): ?>
                                        <a href="#recommend" class="btn btn-light btn-lg fw-bold anim d4">
                                            <i class="bi bi-compass me-2"></i>Find Your Perfect Gear
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="intro-progress"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#introCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#introCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>

<!-- ===================== RECOMMENDATION BY CATEGORY ===================== -->
<?php
// Icon and tip for the known categories
$categoryInfo = [
    'Stoves & Burners'    => ['icon' => 'bi-fire',      'advice' => 'Gas stoves with piezo ignition are quick and easy to light. Check the power output and how well the stove copes with wind before you buy.'],
    'Cookware Sets'       => ['icon' => 'bi-bag-check', 'advice' => 'Choose a set that matches your group size. Stainless steel is tough and long-lasting, and non-stick makes cleaning much easier.'],
    'Pots & Pans'         => ['icon' => 'bi-cup-hot',   'advice' => 'A double-bottom pan spreads heat evenly and helps prevent burning. Pick a size that suits your usual meals.'],
    'Kettles & Drinkware' => ['icon' => 'bi-cup-straw', 'advice' => 'Stainless steel handles heat and knocks well. An insulated mug keeps drinks hot for longer on cold mornings.'],
    'Utensils & Cutlery'  => ['icon' => 'bi-egg-fried', 'advice' => 'Folding and nesting items save pack space. Choose stainless steel for durability or plastic for the lightest weight.'],
    'Cooking Accessories' => ['icon' => 'bi-tools',     'advice' => 'Always bring a spare gas cartridge, and make sure it fits your stove before you go.'],
];
$defaultInfo = ['icon' => 'bi-tag', 'advice' => 'Compare the options in this category and choose the one that fits your trip.'];

// Only show categories that really exist in the database
$dbCategories = array_unique(array_column($products, 'category'));
$categories   = [];
foreach ($categoryInfo as $name => $info) {
    if (in_array($name, $dbCategories, true)) {
        $categories[$name] = $info;
    }
}
foreach ($dbCategories as $name) {
    if (!isset($categories[$name])) {
        $categories[$name] = $defaultInfo;
    }
}

// Selected category (validated against the list above)
$category = $_GET['category'] ?? '';
if (!isset($categories[$category])) {
    $category = '';
}
$keep = $category !== '' ? '&category=' . urlencode($category) : '';

// Products in the selected category, cheapest first
$recommended = [];
if ($category !== '') {
    $recommended = array_values(array_filter($products, fn($p) => $p['category'] === $category));
    usort($recommended, fn($a, $b) => $a['price'] <=> $b['price']);
}
?>

<div id="recommend" class="card shadow-sm mb-4">
    <div class="card-body">

        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0"><i class="bi bi-stars text-primary me-2"></i>Recommended For You</h5>
                <small class="text-muted">Choose what you are looking for and we will suggest the best products</small>
            </div>
        </div>

        <hr>

        <!-- Category buttons -->
        <div class="d-flex flex-wrap gap-2 mb-4">
            <?php foreach ($categories as $name => $info): ?>
                <a href="?category=<?= urlencode($name) ?>#recommend"
                   class="btn <?= $name === $category ? 'btn-primary' : 'btn-outline-primary' ?>">
                    <i class="bi <?= $info['icon'] ?> me-1"></i><?= htmlspecialchars($name) ?>
                </a>
            <?php endforeach; ?>
            <?php if ($category !== ''): ?>
                <a href="<?= BASE_URL ?>" class="btn btn-outline-secondary"><i class="bi bi-x-circle me-1"></i>Clear</a>
            <?php endif; ?>
        </div>

        <?php if ($category === ''): ?>

            <div class="alert alert-info mb-0">
                <i class="bi bi-hand-index me-2"></i>Select a category above to see our recommended products.
            </div>

        <?php else: ?>

            <div class="alert alert-light border mb-4">
                <strong><i class="bi <?= $categories[$category]['icon'] ?> text-primary me-2"></i>Tip for <?= htmlspecialchars($category) ?>:</strong>
                <?= htmlspecialchars($categories[$category]['advice']) ?>
            </div>

            <div class="row g-3">
                <?php foreach ($recommended as $i => $item): ?>
                    <div class="col-6 col-md-4 col-xl-3">
                        <div class="card h-100 shadow-sm border-primary">

                            <?php if (!empty($item['image'])): ?>
                                <img src="<?= BASE_URL ?>images/<?= htmlspecialchars($item['image']) ?>"
                                     class="card-img-top object-fit-cover"
                                     alt="<?= htmlspecialchars($item['name']) ?>">
                            <?php else: ?>
                                <div class="bg-light border-bottom d-flex align-items-center justify-content-center py-5">
                                    <i class="bi bi-image text-secondary fs-1"></i>
                                </div>
                            <?php endif; ?>

                            <div class="card-body">
                                <?php if (count($recommended) > 1 && $i === 0): ?>
                                    <span class="badge bg-success mb-2">Best Value</span>
                                <?php elseif (count($recommended) > 1 && $i === count($recommended) - 1): ?>
                                    <span class="badge bg-warning text-dark mb-2">Premium Choice</span>
                                <?php else: ?>
                                    <span class="badge bg-primary mb-2"><?= htmlspecialchars($item['brand']) ?></span>
                                <?php endif; ?>
                                <h6 class="card-title mb-1"><?= htmlspecialchars($item['name']) ?></h6>
                                <small class="text-muted d-block mb-1"><?= htmlspecialchars($item['brand']) ?></small>
                                <p class="text-primary fw-bold mb-0">RM <?= number_format($item['price'], 2) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>

    </div>
</div>


<!-- ===================== PRODUCT LIST ===================== -->
<div class="card shadow-sm">
    <div class="card-body">

        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0"><i class="bi bi-box-seam text-primary me-2"></i>Our Products</h5>
                <small class="text-muted">Browse our latest camping cookware</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-success">Total: <?= $totalItems ?> items</span>
            </div>
        </div>

        <hr>

        <?php if (empty($pageItems)): ?>
            <div class="alert alert-warning mb-0">No products found.</div>
        <?php else: ?>
        <div class="row g-3">
            <?php foreach ($pageItems as $item): ?>
                <div class="col-6 col-md-4 col-xl-3">
                    <div class="card h-100 shadow-sm">

                        <?php if (!empty($item['image'])): ?>
                            <img src="<?= BASE_URL ?>images/<?= htmlspecialchars($item['image']) ?>"
                                 class="card-img-top object-fit-cover"
                                 alt="<?= htmlspecialchars($item['name']) ?>">
                        <?php else: ?>
                            <div class="bg-light border-bottom d-flex align-items-center justify-content-center py-5">
                                <i class="bi bi-image text-secondary fs-1"></i>
                            </div>
                        <?php endif; ?>

                        <div class="card-body">
                            <span class="badge bg-primary mb-2"><?= htmlspecialchars($item['brand']) ?></span>
                            <h6 class="card-title mb-1"><?= htmlspecialchars($item['name']) ?></h6>
                            <small class="text-muted d-block mb-1"><?= htmlspecialchars($item['category']) ?></small>
                            <p class="text-primary fw-bold mb-0">RM <?= number_format($item['price'], 2) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Pagination -->
        <nav class="mt-4" aria-label="Product pages">
            <ul class="pagination justify-content-center mb-0">
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page - 1 ?><?= $keep ?>">&laquo;</a>
                </li>
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $p ?><?= $keep ?>"><?= $p ?></a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page + 1 ?><?= $keep ?>">&raquo;</a>
                </li>
            </ul>
        </nav>

    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>