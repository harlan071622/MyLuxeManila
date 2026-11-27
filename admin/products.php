<?php

declare(strict_types=1);

$admin_title = 'Products';
$admin_page = 'products';

require __DIR__ . '/includes/admin-header.php';

$products = catalog_products(['limit' => 100]);
?>

<div class="admin-page-heading d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-end">
    <div>
        <p class="admin-kicker">Inventory content</p>
        <h2>Product catalog</h2>
        <p class="admin-muted mb-0">A read-only preview until authenticated CRUD is connected.</p>
    </div>
    <a class="button button--dark button--small" href="product-form.php"><i class="bi bi-plus-lg me-2"></i> New product</a>
</div>

<section class="admin-panel mt-4">
    <div class="admin-table-toolbar">
        <span class="admin-kicker mb-0"><?= count($products) ?> published records</span>
        <span class="admin-source-label"><i class="bi bi-database"></i> <?= database_connection() !== null ? 'MySQL/MariaDB' : 'Demo data' ?></span>
    </div>
    <div class="table-responsive">
        <table class="table admin-table align-middle mb-0">
            <thead>
                <tr><th>Product</th><th>Category</th><th>Price</th><th>Status</th><th class="text-end">Action</th></tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td>
                            <div class="admin-product-cell">
                                <div class="admin-product-thumb"><img src="<?= e(product_image($product)) ?>" alt="" onerror="this.onerror=null;this.src='../assets/images/product-placeholder.svg';"></div>
                                <div><strong><?= e((string) $product['name']) ?></strong><span><?= e((string) $product['sku']) ?></span></div>
                            </div>
                        </td>
                        <td><span class="admin-tag"><?= e((string) $product['category']) ?></span></td>
                        <td><?= e(format_price($product['price'] ?? 0, (string) ($product['currency'] ?? 'USD'))) ?></td>
                        <td><span class="status-pill status-pill--published"><span></span> Published</span></td>
                        <td class="text-end"><a class="admin-row-action" href="product-form.php?slug=<?= e((string) $product['slug']) ?>">Edit <i class="bi bi-arrow-up-right"></i></a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
