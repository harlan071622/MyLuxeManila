<?php

declare(strict_types=1);

$page_title = $page_title ?? APP_NAME;
$page_description = $page_description ?? APP_TAGLINE;
$body_class = $body_class ?? '';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($page_description) ?>">
    <title><?= e($page_title) ?> · <?= APP_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body class="<?= e($body_class) ?>">
    <div class="announcement-bar">
        <div class="container d-flex justify-content-center align-items-center gap-2">
            <span class="announcement-dot"></span>
            <span>Thoughtful frames for brighter days.</span>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg site-nav" aria-label="Primary navigation">
        <div class="container py-3">
            <a class="navbar-brand brand-mark" href="index.php" aria-label="LENSROOM home">
                <span class="brand-mark__symbol">L</span>
                <span><?= APP_NAME ?></span>
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Toggle navigation">
                <span class="bi bi-list fs-3"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavigation">
                <ul class="navbar-nav mx-auto gap-lg-4">
                    <li class="nav-item"><a class="nav-link <?= is_active_page('index.php') ?>" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link <?= is_active_page('catalog.php') ?>" href="catalog.php">Shop all</a></li>
                    <li class="nav-item"><a class="nav-link" href="catalog.php?category=Sunglasses">Sunglasses</a></li>
                    <li class="nav-item"><a class="nav-link" href="catalog.php?category=Optical">Optical</a></li>
                </ul>
                <div class="nav-actions d-flex align-items-center gap-3 mt-3 mt-lg-0">
                    <a class="nav-icon-link" href="catalog.php" aria-label="Search the catalog"><i class="bi bi-search"></i></a>
                    <a class="nav-icon-link" href="admin/" aria-label="Open admin workspace"><i class="bi bi-person-gear"></i></a>
                    <a class="button button--dark button--small" href="catalog.php">Explore frames</a>
                </div>
            </div>
        </div>
    </nav>

    <main>
