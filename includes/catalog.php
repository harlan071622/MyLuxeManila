<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

/**
 * The repository prefers MySQL when it is available, then falls back to the
 * local demo dataset so the design can be worked on before setup is complete.
 */
function demo_products(): array
{
    static $products;

    if ($products === null) {
        $products = require __DIR__ . '/catalog-data.php';
    }

    return $products;
}

function catalog_products(array $filters = []): array
{
    $connection = database_connection();

    if ($connection !== null) {
        try {
            $conditions = ['p.status = :status'];
            $parameters = ['status' => 'published'];

            if (!empty($filters['featured'])) {
                $conditions[] = 'p.featured = 1';
            }

            if (!empty($filters['category'])) {
                $conditions[] = 'p.category = :category';
                $parameters['category'] = $filters['category'];
            }

            if (!empty($filters['search'])) {
                $conditions[] = '(p.name LIKE :search OR p.brand LIKE :search OR p.short_description LIKE :search)';
                $parameters['search'] = '%' . $filters['search'] . '%';
            }

            $limit = isset($filters['limit']) ? max(1, (int) $filters['limit']) : 100;
            $where = implode(' AND ', $conditions);
            $sql = "SELECT p.*, COALESCE(pi.image_url, '') AS image_url
                    FROM products p
                    LEFT JOIN product_images pi
                      ON pi.product_id = p.id AND pi.is_primary = 1
                    WHERE {$where}
                    ORDER BY p.featured DESC, p.created_at DESC
                    LIMIT {$limit}";

            $statement = $connection->prepare($sql);
            $statement->execute($parameters);

            return $statement->fetchAll();
        } catch (PDOException) {
            // A missing schema should not prevent the visual template from loading.
        }
    }

    $products = array_values(array_filter(demo_products(), static function (array $product) use ($filters): bool {
        if (($product['status'] ?? '') !== 'published') {
            return false;
        }

        if (!empty($filters['featured']) && empty($product['featured'])) {
            return false;
        }

        if (!empty($filters['category']) && strcasecmp((string) $product['category'], (string) $filters['category']) !== 0) {
            return false;
        }

        if (!empty($filters['search'])) {
            $search = strtolower((string) $filters['search']);
            $haystack = strtolower(implode(' ', [
                $product['name'] ?? '',
                $product['brand'] ?? '',
                $product['short_description'] ?? '',
            ]));

            if (!str_contains($haystack, $search)) {
                return false;
            }
        }

        return true;
    }));

    usort($products, static function (array $first, array $second): int {
        return ((int) ($second['featured'] ?? 0)) <=> ((int) ($first['featured'] ?? 0));
    });

    if (isset($filters['limit'])) {
        return array_slice($products, 0, max(1, (int) $filters['limit']));
    }

    return $products;
}

function catalog_product_by_slug(string $slug): ?array
{
    $connection = database_connection();

    if ($connection !== null) {
        try {
            $statement = $connection->prepare(
                "SELECT p.*, COALESCE(pi.image_url, '') AS image_url
                 FROM products p
                 LEFT JOIN product_images pi
                   ON pi.product_id = p.id AND pi.is_primary = 1
                 WHERE p.slug = :slug AND p.status = 'published'
                 LIMIT 1"
            );
            $statement->execute(['slug' => $slug]);
            $product = $statement->fetch();

            if ($product !== false) {
                return $product;
            }
        } catch (PDOException) {
            // Fall through to demo data when the database is not initialized.
        }
    }

    foreach (demo_products() as $product) {
        if (($product['slug'] ?? '') === $slug && ($product['status'] ?? '') === 'published') {
            return $product;
        }
    }

    return null;
}

function catalog_categories(): array
{
    $categories = array_map(static fn (array $product): string => (string) $product['category'], demo_products());

    return array_values(array_unique($categories));
}
