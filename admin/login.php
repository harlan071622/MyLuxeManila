<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin login · <?= APP_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/admin.css" rel="stylesheet">
</head>
<body class="admin-login-body">
    <main class="admin-login-shell">
        <a class="brand-mark brand-mark--admin mb-5" href="../index.php"><span class="brand-mark__symbol">L</span><span><?= APP_NAME ?><small>admin</small></span></a>
        <div class="admin-login-card">
            <p class="admin-kicker">Restricted workspace</p>
            <h1>Welcome back.</h1>
            <p class="admin-muted">Authentication is intentionally left as the next implementation step.</p>
            <form class="admin-form mt-4" action="index.php" method="get">
                <label for="admin-email">Email</label>
                <input id="admin-email" type="email" placeholder="you@example.com" required>
                <label for="admin-password">Password</label>
                <input id="admin-password" type="password" placeholder="••••••••" required>
                <button class="button button--dark button--wide mt-3" type="submit">Continue to preview</button>
            </form>
            <a class="admin-secondary-button admin-secondary-button--center mt-3" href="../index.php">Back to storefront</a>
        </div>
        <p class="admin-login-note">Add password hashing, sessions, CSRF protection, and role checks before using this as a real login.</p>
    </main>
</body>
</html>
