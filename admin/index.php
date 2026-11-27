<?php

declare(strict_types=1);

$admin_title = 'Admin';
$admin_page = 'dashboard';

require __DIR__ . '/includes/admin-header.php';

$products = catalog_products(['limit' => 100]);
$featured_count = count(array_filter($products, static fn (array $product): bool => !empty($product['featured'])));
$sunglasses_count = count(array_filter($products, static fn (array $product): bool => ($product['category'] ?? '') === 'Sunglasses'));
$database_ready = database_connection() !== null;
?>

<div class="admin-callout">
    <div class="admin-callout__icon"><i class="bi bi-lightning-charge"></i></div>
    <div>
        <strong>This is the admin foundation.</strong>
        <p class="mb-0">The layout is ready for authentication and product CRUD. The storefront is currently reading <?= $database_ready ? 'from MySQL/MariaDB' : 'from the local demo dataset' ?>.</p>
    </div>
    <a class="button button--dark button--small" href="product-form.php">Add product</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card">
            <span class="metric-card__label">Published products</span>
            <strong><?= count($products) ?></strong>
            <span class="metric-card__meta"><i class="bi bi-arrow-up-right"></i> visible in catalog</span>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card">
            <span class="metric-card__label">Featured frames</span>
            <strong><?= $featured_count ?></strong>
            <span class="metric-card__meta"><i class="bi bi-stars"></i> homepage rotation</span>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card">
            <span class="metric-card__label">Sunglasses</span>
            <strong><?= $sunglasses_count ?></strong>
            <span class="metric-card__meta"><i class="bi bi-sun"></i> sun collection</span>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card metric-card--lime">
            <span class="metric-card__label">Data source</span>
            <strong><?= $database_ready ? 'Live' : 'Demo' ?></strong>
            <span class="metric-card__meta"><i class="bi bi-database"></i> <?= $database_ready ? 'PDO connected' : 'schema not connected' ?></span>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <section class="admin-panel h-100">
            <div class="admin-panel__heading">
                <div>
                    <p class="admin-kicker">Catalog pulse</p>
                    <h2>Recently available frames</h2>
                </div>
                <a class="admin-text-link" href="products.php">Manage products <i class="bi bi-arrow-up-right"></i></a>
            </div>
            <div class="admin-product-list">
                <?php foreach (array_slice($products, 0, 5) as $product): ?>
                    <div class="admin-product-row">
                        <div class="admin-product-thumb"><img src="<?= e(product_image($product)) ?>" alt="" onerror="this.onerror=null;this.src='../assets/images/product-placeholder.svg';"></div>
                        <div class="admin-product-row__name"><strong><?= e((string) $product['name']) ?></strong><span><?= e((string) $product['sku']) ?></span></div>
                        <span class="admin-tag"><?= e((string) $product['category']) ?></span>
                        <span class="admin-product-row__price"><?= e(format_price($product['price'] ?? 0, (string) ($product['currency'] ?? 'USD'))) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
    <div class="col-xl-4">
        <section class="admin-panel h-100">
            <div class="admin-panel__heading">
                <div>
                    <p class="admin-kicker">Build next</p>
                    <h2>Admin checklist</h2>
                </div>
            </div>
            <div class="checklist">
                <div class="checklist__item"><span class="checklist__dot checklist__dot--done"><i class="bi bi-check2"></i></span><span>Separate admin surface</span></div>
                <div class="checklist__item"><span class="checklist__dot checklist__dot--done"><i class="bi bi-check2"></i></span><span>Catalog schema + image table</span></div>
                <div class="checklist__item"><span class="checklist__dot"></span><span>Admin authentication</span></div>
                <div class="checklist__item"><span class="checklist__dot"></span><span>Product create / edit / archive</span></div>
                <div class="checklist__item"><span class="checklist__dot"></span><span>Image upload validation</span></div>
            </div>
            <a class="admin-secondary-button mt-4" href="login.php">Review login placeholder <i class="bi bi-arrow-right"></i></a>
        </section>
    </div>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
