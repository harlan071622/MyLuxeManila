<?php

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/catalog.php';
require_once __DIR__ . '/partials/product-card.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$product = catalog_product_by_slug($slug);

if ($product === null) {
    http_response_code(404);
    $page_title = 'Frame not found';
    require __DIR__ . '/includes/header.php';
    ?>
    <section class="section-space">
        <div class="container">
            <div class="empty-state empty-state--tall">
                <p class="eyebrow">404</p>
                <h1>That frame has moved on.</h1>
                <p>We could not find the product you requested.</p>
                <a class="button button--dark" href="catalog.php">Return to the catalog</a>
            </div>
        </div>
    </section>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$page_title = (string) $product['name'];
$page_description = (string) $product['short_description'];
$related_products = array_values(array_filter(
    catalog_products(['category' => (string) $product['category']]),
    static fn (array $item): bool => $item['slug'] !== $product['slug']
));

require __DIR__ . '/includes/header.php';
?>

<section class="product-detail-section section-space">
    <div class="container">
        <a class="back-link" href="catalog.php"><i class="bi bi-arrow-left"></i> Back to catalog</a>
        <div class="row g-5 align-items-start mt-2">
            <div class="col-lg-7">
                <div class="product-detail-image-wrap">
                    <img class="product-detail-image" src="<?= e(product_image($product)) ?>" alt="<?= e((string) $product['name']) ?>" onerror="this.onerror=null;this.src='assets/images/product-placeholder.svg';">
                    <span class="product-detail-image__label"><?= e((string) $product['sku']) ?></span>
                </div>
            </div>
            <div class="col-lg-4 offset-lg-1">
                <p class="eyebrow"><?= e((string) $product['category']) ?></p>
                <h1 class="product-detail-title"><?= e((string) $product['name']) ?></h1>
                <p class="product-detail-price"><?= e(format_price($product['price'] ?? 0, (string) ($product['currency'] ?? 'USD'))) ?></p>
                <p class="product-detail-description"><?= e((string) $product['description']) ?></p>

                <dl class="product-specs">
                    <div><dt>Frame color</dt><dd><?= e((string) ($product['frame_color'] ?? '—')) ?></dd></div>
                    <div><dt>Lens color</dt><dd><?= e((string) ($product['lens_color'] ?? '—')) ?></dd></div>
                    <div><dt>Lens type</dt><dd><?= e((string) ($product['lens_type'] ?? '—')) ?></dd></div>
                    <div><dt>Fit</dt><dd><?= e((string) ($product['gender'] ?? 'Unisex')) ?></dd></div>
                </dl>

                <button class="button button--dark button--wide mt-4" type="button" data-demo-action="inquire">Inquire about this frame</button>
                <p class="form-note mt-3 mb-0"><i class="bi bi-info-circle me-1"></i> Demo action for the catalog template. Connect this to checkout or inquiry later.</p>
            </div>
        </div>
    </div>
</section>

<?php if ($related_products !== []): ?>
    <section class="related-section section-space pt-0">
        <div class="container">
            <div class="section-heading d-flex justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <p class="eyebrow">You may also like</p>
                    <h2 class="display-heading mb-0">More from <?= e((string) $product['category']) ?></h2>
                </div>
            </div>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
                <?php foreach (array_slice($related_products, 0, 3) as $related_product): ?>
                    <div class="col"><?php render_product_card($related_product); ?></div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
