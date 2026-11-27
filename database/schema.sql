CREATE DATABASE IF NOT EXISTS sunglass_catalog
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE sunglass_catalog;

CREATE TABLE IF NOT EXISTS products (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  sku VARCHAR(60) NOT NULL,
  slug VARCHAR(160) NOT NULL,
  name VARCHAR(120) NOT NULL,
  brand VARCHAR(120) NOT NULL,
  category VARCHAR(60) NOT NULL,
  short_description VARCHAR(255) NOT NULL,
  description TEXT NULL,
  price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
  currency CHAR(3) NOT NULL DEFAULT 'USD',
  frame_color VARCHAR(80) NULL,
  lens_color VARCHAR(80) NULL,
  lens_type VARCHAR(80) NULL,
  gender VARCHAR(40) NULL,
  featured TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'draft',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_products_sku (sku),
  UNIQUE KEY uq_products_slug (slug),
  KEY idx_products_category_status (category, status),
  KEY idx_products_featured_status (featured, status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS product_images (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  product_id BIGINT UNSIGNED NOT NULL,
  image_url VARCHAR(500) NOT NULL,
  alt_text VARCHAR(180) NULL,
  is_primary TINYINT(1) NOT NULL DEFAULT 0,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_product_images_product_order (product_id, sort_order),
  CONSTRAINT fk_product_images_product
    FOREIGN KEY (product_id) REFERENCES products (id)
    ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO products
  (sku, slug, name, brand, category, short_description, description, price, currency, frame_color, lens_color, lens_type, gender, featured, status)
VALUES
  ('LR-001', 'solstice-01', 'Solstice 01', 'LENSROOM', 'Optical', 'A softly squared frame with a warm tortoise finish.', 'A balanced everyday frame with sculpted acetate edges and a lightweight fit.', 148.00, 'USD', 'Tortoise', 'Clear', 'CR-39 optical', 'Unisex', 1, 'published'),
  ('LR-002', 'afterglow-02', 'Afterglow 02', 'LENSROOM', 'Sunglasses', 'Amber lenses and a confident, rounded silhouette.', 'A sun-ready frame made for late afternoons, long drives, and slow weekends.', 176.00, 'USD', 'Cocoa', 'Amber', 'UV400 polarized', 'Unisex', 1, 'published'),
  ('LR-003', 'arc-03', 'Arc 03', 'LENSROOM', 'Sunglasses', 'A crisp black frame designed to stay in rotation.', 'A minimal rectangular profile with a deep black acetate finish and smoke lenses.', 164.00, 'USD', 'Black', 'Smoke', 'UV400', 'Unisex', 1, 'published'),
  ('LR-004', 'shoreline-04', 'Shoreline 04', 'LENSROOM', 'Sunglasses', 'A clear frame with a cool blue lens and easy proportions.', 'A translucent statement frame that keeps the lines clean and the mood light.', 188.00, 'USD', 'Crystal', 'Blue', 'UV400 polarized', 'Unisex', 0, 'published'),
  ('LR-005', 'mono-05', 'Mono 05', 'LENSROOM', 'Optical', 'A slim metal frame for a quieter point of view.', 'A refined optical frame with brushed metal temples and a soft oval lens shape.', 154.00, 'USD', 'Brushed silver', 'Clear', 'CR-39 optical', 'Unisex', 0, 'published'),
  ('LR-006', 'dune-06', 'Dune 06', 'LENSROOM', 'Sunglasses', 'A honey-toned navigator frame with a generous lens.', 'A warm, graphic frame that brings a little architecture to everyday sun protection.', 196.00, 'USD', 'Honey', 'Brown', 'UV400 polarized', 'Unisex', 0, 'published')
ON DUPLICATE KEY UPDATE
  name = VALUES(name),
  short_description = VALUES(short_description),
  description = VALUES(description),
  price = VALUES(price),
  updated_at = CURRENT_TIMESTAMP;

DELETE pi FROM product_images pi
INNER JOIN products p ON p.id = pi.product_id
WHERE p.slug IN ('solstice-01', 'afterglow-02', 'arc-03', 'shoreline-04', 'mono-05', 'dune-06');

INSERT INTO product_images (product_id, image_url, alt_text, is_primary, sort_order)
SELECT id, 'https://images.unsplash.com/photo-1511499767150-8f1f3d5f2f02?auto=format&fit=crop&w=1200&q=85', 'Solstice 01 tortoise frame', 1, 0 FROM products WHERE slug = 'solstice-01'
UNION ALL
SELECT id, 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?auto=format&fit=crop&w=1200&q=85', 'Afterglow 02 amber sunglasses', 1, 0 FROM products WHERE slug = 'afterglow-02'
UNION ALL
SELECT id, 'https://images.unsplash.com/photo-1577803645773-f96470509666?auto=format&fit=crop&w=1200&q=85', 'Arc 03 black sunglasses', 1, 0 FROM products WHERE slug = 'arc-03'
UNION ALL
SELECT id, 'https://images.unsplash.com/photo-1510172951991-856a654760e9?auto=format&fit=crop&w=1200&q=85', 'Shoreline 04 blue sunglasses', 1, 0 FROM products WHERE slug = 'shoreline-04'
UNION ALL
SELECT id, 'https://images.unsplash.com/photo-1508296695146-257a814070b4?auto=format&fit=crop&w=1200&q=85', 'Mono 05 metal optical frame', 1, 0 FROM products WHERE slug = 'mono-05'
UNION ALL
SELECT id, 'https://images.unsplash.com/photo-1534030347209-467a5b0ad3e6?auto=format&fit=crop&w=1200&q=85', 'Dune 06 honey sunglasses', 1, 0 FROM products WHERE slug = 'dune-06';
