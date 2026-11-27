<?php

declare(strict_types=1);

$admin_title = isset($_GET['slug']) ? 'Edit product' : 'New product';
$admin_page = 'images';

require __DIR__ . '/includes/admin-header.php';

$product = isset($_GET['slug']) ? catalog_product_by_slug((string) $_GET['slug']) : null;
?>

<div class="admin-page-heading">
    <p class="admin-kicker">Content editor</p>
    <h2><?= $product !== null ? 'Edit ' . e((string) $product['name']) : 'Add a new frame' ?></h2>
    <p class="admin-muted mb-0">This form is the visual starting point for the future product CRUD flow. It does not save data yet.</p>
</div>

<div class="row g-4 mt-1">
    <div class="col-xl-8">
        <section class="admin-panel">
            <div class="admin-panel__heading">
                <div><p class="admin-kicker">Product details</p><h2>Core information</h2></div>
            </div>
            <form class="admin-form" action="#" method="post" onsubmit="return false;">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="product-name">Product name</label>
                        <input id="product-name" type="text" value="<?= e((string) ($product['name'] ?? '')) ?>"
                         placeholder="e.g. Solstice 01">
                    </div>
                    <div class="col-md-4">
                        <label for="product-sku">SKU</label>
                        <input id="product-sku" type="text" value="<?= e((string) ($product['sku'] ?? '')) ?>" placeholder="LR-007">
                    </div>
                    <div class="col-md-6">
                        <label for="product-brand">Brand</label>
                        <input id="product-brand" type="text" value="<?= e((string) ($product['brand'] ?? 'LENSROOM')) ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="product-category">Category</label>
                        <select id="product-category">
                            <option>Sunglasses</option>
                            <option>Optical</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label for="product-short-description">Short description</label>
                        <input id="product-short-description" type="text" value="<?= e((string) ($product['short_description'] ?? '')) ?>" placeholder="A short line used on product cards">
                    </div>
                    <div class="col-12">
                        <label for="product-description">Description</label>
                        <textarea id="product-description" rows="5" placeholder="Describe the product, fit, and materials..."><?= e((string) ($product['description'] ?? '')) ?></textarea>
                    </div>
                    <div class="col-md-4">
                        <label for="product-price">Price</label>
                        <input id="product-price" type="number" step="0.01" value="<?= e((string) ($product['price'] ?? '')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="frame-color">Frame color</label>
                        <input id="frame-color" type="text" value="<?= e((string) ($product['frame_color'] ?? '')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="lens-type">Lens type</label>
                        <input id="lens-type" type="text" value="<?= e((string) ($product['lens_type'] ?? '')) ?>">
                    </div>
                </div>
                <div class="admin-form__actions">
                    <button class="button button--dark" type="submit">Save product <i class="bi bi-arrow-up-right ms-2"></i></button>
                    <a class="admin-secondary-button" href="products.php">Cancel</a>
                </div>
            </form>
        </section>
    </div>
    <div class="col-xl-4">
        <section class="admin-panel">
            <div class="admin-panel__heading"> 
                <div>
                    <p class="admin-kicker">Product media</p>
                    <h2>Primary image</h2>
                </div>
            </div>
            <div class="image-dropzone">
                <i class="bi bi-cloud-arrow-up"></i>
                <strong>Drop an image here</strong>
                <span>JPG, PNG, or WebP · 5 MB max</span>
                <button class="admin-secondary-button mt-2" type="button">
                    Choose image
                </button>
            </div>
            <p class="admin-muted small mt-3 mb-0">
                Store the uploaded file outside the database and save its path in 
                <code>product_images.image_url</code>.
            </p>
        </section>
    </div>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
