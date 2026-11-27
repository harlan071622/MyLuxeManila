<?php

declare(strict_types=1);

const APP_NAME = 'My Luxe Manila';
const APP_TAGLINE = '⭐️ Celebrity Trusted Shop⭐️
Authentic Factory Outlet in Seoul,SouthKorea🇰🇷';

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function format_price(float|string $price, string $currency = 'PHP'): string
{
    $symbols = [
        'USD' => '$',
        'PHP' => '₱',
        'EUR' => '€',
    ];

    $symbol = $symbols[$currency] ?? $currency . ' ';

    return $symbol . number_format((float) $price, 2);
}

function current_page(): string
{
    return basename($_SERVER['PHP_SELF'] ?? 'index.php');
}

function is_active_page(string $page): string
{
    return current_page() === $page ? 'active' : '';
}

function product_image(array $product): string
{
    return (string) ($product['image_url'] ?? 'assets/images/product-placeholder.svg');
}
