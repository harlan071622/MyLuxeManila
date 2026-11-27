<?php

declare(strict_types=1);

function render_product_card(array $product): void
{
    $image = e(product_image($product));
    $name = e((string) ($product['name'] ?? 'Frame'));
    $category = e((string) ($product['category'] ?? 'Collection'));
    $description = e((string) ($product['short_description'] ?? ''));
    $slug = e((string) ($product['slug'] ?? ''));
    $price = format_price($product['price'] ?? 0, (string) ($product['currency'] ?? 'USD'));
    ?>
    <article class="product-card h-100">
        <a class="product-card__image-wrap" href="product.php?slug=<?= $slug ?>">
            <img class="product-card__image" src="<?= $image ?>" alt="<?= $name ?>" loading="lazy" onerror="this.onerror=null;this.src='assets/images/product-placeholder.svg';">
            <span class="product-card__arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
        </a>
        <div class="product-card__body">
            <div class="d-flex justify-content-between gap-3 align-items-start">
                <div>
                    <p class="eyebrow mb-2"><?= $category ?></p>
                    <h3 class="product-card__title"><a href="product.php?slug=<?= $slug ?>"><?= $name ?></a></h3>
                </div>
                <span class="product-card__price"><?= e($price) ?></span>
            </div>
            <p class="product-card__description mb-0"><?= $description ?></p>
        </div>
    </article>
    <?php
}
