<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/includes/catalog.php';

$admin_title = $admin_title ?? 'Admin workspace';
$admin_page = $admin_page ?? '';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(APP_NAME) ?> Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/admin.css" rel="stylesheet">
</head>
<body class="admin-body">
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <a class="brand-mark brand-mark--admin" href="index.php">
                <span class="brand-mark__symbol">L</span>
                <span><?= APP_NAME ?><small>admin</small></span>
            </a>

            <div class="admin-sidebar__section-label">Workspace</div>
            <nav class="admin-nav" aria-label="Admin navigation">
                <a class="admin-nav__link <?= $admin_page === 'dashboard' ? 'active' : '' ?>" href="index.php">
                    <i class="bi bi-grid-1x2"></i>
                    <span>Overview</span>
                </a>
                <a class="admin-nav__link <?= $admin_page === 'products' ? 'active' : '' ?>" href="products.php">
                    <i class="bi bi-eyeglasses"></i>
                    <span>Products</span>
                </a>
                <a class="admin-nav__link <?= $admin_page === 'images' ? 'active' : '' ?>" href="product-form.php">
                    <i class="bi bi-images"></i>
                    <span>Product media</span>
                </a>
            </nav>

            <div class="admin-sidebar__section-label">Project</div>
            <nav class="admin-nav">
                <a class="admin-nav__link" href="../index.php">
                    <i class="bi bi-box-arrow-up-right"></i>
                    <span>View storefront</span>
                </a>
                <a class="admin-nav__link" href="login.php">
                    <i class="bi bi-shield-lock"></i>
                    <span>Login placeholder</span>
                </a>
            </nav>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div>
                    <p class="admin-kicker mb-1">LENSROOM / control room</p>
                    <h1><?= e($admin_title) ?></h1>
                </div>
                <div class="admin-topbar__actions">
                    <span class="admin-user-chip"><i class="bi bi-person-circle"></i> Admin preview</span>
                    <a class="admin-icon-button" href="../catalog.php" aria-label="View catalog"><i class="bi bi-arrow-up-right"></i></a>
                </div>
            </header>
            <main class="admin-content">
