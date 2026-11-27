# LENSROOM — PHP sunglasses catalog

LENSROOM is a starter catalog website for Project10. The public-facing catalog lives at the project root, while the future management interface lives in its own `/admin` directory.

The template targets PHP 8.0+ and uses Bootstrap 5.3 from the CDN.

## Recommended database

For a PHP catalog that may eventually have multiple administrators, MySQL 8+ or MariaDB is the best default:

- It is supported by nearly every PHP host and works naturally with PDO.
- Product records are relational, searchable, and easy to extend with brands, categories, inventory, and orders later.
- Product images should not be stored as database BLOBs. Store the image file in `assets/uploads/products/` or object storage, then save its URL/path and metadata in `product_images`.

SQLite is also a good local-only alternative when the catalog will run on one machine and you want zero database setup. The template is intentionally able to run in demo mode before either database is connected.

## Folder map

```text
Project10/
├── admin/                 Separate admin UI shell
├── assets/                Public CSS, JavaScript, and image fallback
├── config/                Application and database configuration
├── database/schema.sql   MySQL/MariaDB schema and sample seed data
├── includes/              Catalog repository and shared layout pieces
├── partials/              Reusable public components
├── catalog.php            Full catalog with search and category filter
├── index.php              Public home page
└── product.php            Product detail page
```

## Local setup

1. Copy `.env.example` to `.env` and update the database values. The template includes a tiny environment loader, so no extra package is required for local setup.
2. Create a database, then run `database/schema.sql`.
3. Serve this folder with Apache, Nginx + PHP-FPM, or PHP's built-in server:

   ```bash
   php -S localhost:8000
   ```

4. Open `http://localhost:8000/` for the public catalog and `http://localhost:8000/admin/` for the separate admin shell.

If no PDO MySQL connection is available, the public catalog automatically uses the sample products in `includes/catalog-data.php`. This is useful for styling and layout work; it is not a replacement for production authentication or persistence.

## Next implementation steps

- Add a real admin authentication flow with password hashing, CSRF protection, sessions, and role checks.
- Add create/edit/delete product actions using prepared PDO statements.
- Add upload validation and image resizing before saving product image paths.
- Add pagination and server-side filtering once the catalog grows.
- Move production images to object storage or a CDN while keeping only metadata in `product_images`.
# MyLuxeManila
# MyLuxeManila
# MyLuxeManila
