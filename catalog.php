<?php

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/catalog.php';
require_once __DIR__ . '/partials/product-card.php';

$search = trim((string) ($_GET['search'] ?? ''));
$category = trim((string) ($_GET['category'] ?? ''));
$products = catalog_products([
    'search' => $search,
    'category' => $category,
]);
$categories = catalog_categories();

$page_title = 'Shop all frames';
$page_description = 'Browse the LENSROOM catalog of sunglasses and optical frames.';

require __DIR__ . '/includes/header.php';
?>

<section class="catalog-hero section-space pb-5">
    <div class="container">
        <div class="row align-items-end g-4">
            <div class="col-lg-8">
                <p class="eyebrow">The catalog</p>
                <h1 class="display-heading display-heading--large mb-0">A good frame changes the whole picture.</h1>
            </div>
            <div class="col-lg-3 offset-lg-1">
                <p class="muted-copy mb-0">Optical and sun frames, edited for proportion, comfort, and the way you move through the world.</p>
            </div>
        </div>
    </div>
</section>

<section class="catalog-section pb-5">
    <div class="container">
        <div class="catalog-toolbar d-flex flex-column flex-lg-row justify-content-between gap-3">
            <div class="filter-pills" aria-label="Filter by category">
                <a class="filter-pill <?= $category === '' ? 'active' : '' ?>" href="catalog.php<?= $search !== '' ? '?search=' . urlencode($search) : '' ?>">All frames</a>
                <?php foreach ($categories as $available_category): ?>
                    <?php $query = http_build_query(array_filter(['category' => $available_category, 'search' => $search])); ?>
                    <a class="filter-pill <?= strcasecmp($category, $available_category) === 0 ? 'active' : '' ?>" href="catalog.php?<?= e($query) ?>"><?= e($available_category) ?></a>
                <?php endforeach; ?>
            </div>
            <form class="catalog-search" action="catalog.php" method="get">
                <?php if ($category !== ''): ?><input type="hidden" name="category" value="<?= e($category) ?>"><?php endif; ?>
                <label class="visually-hidden" for="catalog-search-input">Search frames</label>
                <i class="bi bi-search" aria-hidden="true"></i>
                <input id="catalog-search-input" type="search" name="search" value="<?= e($search) ?>" placeholder="Search the collection">
            </form>
        </div>

        <div class="catalog-results-head d-flex justify-content-between align-items-center mt-5 mb-4">
            <p class="eyebrow mb-0"><?= count($products) ?> <?= count($products) === 1 ? 'frame' : 'frames' ?></p>
            <?php if ($search !== '' || $category !== ''): ?><a class="clear-link" href="catalog.php">Clear filters</a><?php endif; ?>
        </div>

        <?php if ($products === []): ?>
            <div class="empty-state">
                <i class="bi bi-search"></i>
                <h2>No frames found.</h2>
                <p>Try another search or clear the filters to see the full collection.</p>
                <a class="button button--dark" href="catalog.php">View all frames</a>
            </div>
        <?php else: ?>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
                <?php foreach ($products as $product): ?>
                    <div class="col"><?php render_product_card($product); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
