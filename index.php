<?php

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/catalog.php';
require_once __DIR__ . '/partials/product-card.php';

$page_title = 'See the light differently';
$page_description = 'Explore considered sunglasses and optical frames from LENSROOM.';
$featured_products = catalog_products(['featured' => true, 'limit' => 4]);

require __DIR__ . '/includes/header.php';
?>

<section class="hero-section">
    <div class="container">
        <div class="hero-panel">
            <div class="row g-0 align-items-stretch">
                <div class="col-lg-6">
                    <div class="hero-copy">
                        <p class="eyebrow eyebrow--light mb-4">The new everyday</p>
                        <h1>Find your frame of mind.</h1>
                        <p class="hero-copy__lead">Thoughtful shapes, considered materials, and a little more character than you expected.</p>
                        <div class="d-flex flex-wrap gap-3 mt-5">
                            <a class="button button--lime" href="catalog.php">Shop the collection</a>
                            <a class="text-link text-link--light" href="#featured">View featured frames <i class="bi bi-arrow-up-right"></i></a>
                        </div>
                        <div class="hero-note mt-5">
                            <span class="hero-note__number">01</span>
                            <span>Designed for the way your day actually moves.</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-visual">
                        <div class="hero-visual__caption">
                            <span>Collection 01</span>
                            <span>Light / Form / Focus</span>
                        </div>
                        <img src="https://images.unsplash.com/photo-1511499767150-8f1f3d5f2f02?auto=format&fit=crop&w=1400&q=90" alt="Sunglasses resting on a warm stone surface" onerror="this.onerror=null;this.src='assets/images/product-placeholder.svg';">
                        <div class="hero-visual__orb"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="intro-section section-space">
    <div class="container">
        <div class="row align-items-end g-4">
            <div class="col-lg-7">
                <p class="eyebrow">Our point of view</p>
                <h2 class="display-heading mb-0">The best frames feel like they were already yours.</h2>
            </div>
            <div class="col-lg-4 offset-lg-1">
                <p class="muted-copy mb-0">A focused selection of optical and sun frames, made to settle into your routine instead of competing with it.</p>
            </div>
        </div>
        <div class="principles-grid row g-4 mt-5">
            <div class="col-md-4">
                <div class="principle-card">
                    <span class="principle-card__index">01</span>
                    <i class="bi bi-sun principle-card__icon"></i>
                    <h3>Made for daylight</h3>
                    <p>Clear lenses, useful protection, and shapes that stay comfortable from first coffee to last call.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="principle-card principle-card--offset">
                    <span class="principle-card__index">02</span>
                    <i class="bi bi-bezier2 principle-card__icon"></i>
                    <h3>Quietly distinctive</h3>
                    <p>Small decisions in proportion, color, and finish make the frame feel personal without feeling loud.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="principle-card">
                    <span class="principle-card__index">03</span>
                    <i class="bi bi-box-seam principle-card__icon"></i>
                    <h3>Simple to choose</h3>
                    <p>A concise collection with enough range to help you find a pair that makes sense immediately.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="featured-section section-space" id="featured">
    <div class="container">
        <div class="section-heading d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
            <div>
                <p class="eyebrow">A closer look</p>
                <h2 class="display-heading mb-0">Featured frames</h2>
            </div>
            <a class="text-link" href="catalog.php">See all frames <i class="bi bi-arrow-up-right"></i></a>
        </div>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 mt-2">
            <?php foreach ($featured_products as $product): ?>
                <div class="col"><?php render_product_card($product); ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="editorial-section section-space">
    <div class="container">
        <div class="editorial-panel">
            <div class="row g-0 align-items-stretch">
                <div class="col-lg-5">
                    <div class="editorial-copy">
                        <p class="eyebrow mb-4">A slower edit</p>
                        <h2>Less noise. More you.</h2>
                        <p>Good eyewear has a way of making the rest of the day feel more considered. Start with the pair you keep reaching for.</p>
                        <a class="text-link text-link--light mt-3 d-inline-flex" href="catalog.php?category=Sunglasses">Browse sunglasses <i class="bi bi-arrow-up-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="editorial-image">
                        <img src="https://images.unsplash.com/photo-1577803645773-f96470509666?auto=format&fit=crop&w=1400&q=85" alt="Black sunglasses in a minimal editorial composition" loading="lazy" onerror="this.onerror=null;this.src='assets/images/product-placeholder.svg';">
                        <span class="editorial-image__label">Object / 03</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="newsletter-section section-space pt-0">
    <div class="container">
        <div class="newsletter-panel">
            <div>
                <p class="eyebrow mb-3">Stay in focus</p>
                <h2 class="mb-0">New frames, occasional notes.</h2>
            </div>
            <form class="newsletter-form" action="#" method="post" onsubmit="return false;">
                <label class="visually-hidden" for="newsletter-email">Email address</label>
                <input id="newsletter-email" type="email" placeholder="Your email address" required>
                <button class="button button--dark" type="submit">Sign me up</button>
            </form>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
