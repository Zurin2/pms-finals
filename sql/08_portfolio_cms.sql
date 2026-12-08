-- Portfolio CMS schema for the FINALS edition.
-- Load into the same database used by the app (pms_inventory) with:
--   mysql -u root pms_inventory < sql/08_portfolio_cms.sql
-- Content is imported from the legacy portfolio database by
--   php scripts/import_portfolio.php
-- The old portfolio CMS (admin/login/uploads API) is NOT part of this system;
-- /cms is the only editor.

CREATE TABLE IF NOT EXISTS cms_users (
  id INT NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cms_users_username (username),
  UNIQUE KEY uq_cms_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS portfolio_sections (
  id INT NOT NULL AUTO_INCREMENT,
  slug VARCHAR(50) NOT NULL,
  title VARCHAR(100) NOT NULL,
  status ENUM('draft','published') NOT NULL DEFAULT 'draft',
  sort_order INT NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sections_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS portfolio_items (
  id INT NOT NULL AUTO_INCREMENT,
  section_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  subtitle VARCHAR(255) DEFAULT NULL,
  content TEXT DEFAULT NULL,
  image_path VARCHAR(255) DEFAULT NULL,
  status ENUM('draft','published') NOT NULL DEFAULT 'draft',
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY fk_items_sections (section_id),
  CONSTRAINT fk_items_sections FOREIGN KEY (section_id) REFERENCES portfolio_sections (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS project_meta (
  id INT NOT NULL AUTO_INCREMENT,
  item_id INT NOT NULL,
  meta_key VARCHAR(100) NOT NULL,
  meta_value TEXT DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_item_meta_key (item_id, meta_key),
  CONSTRAINT fk_meta_items FOREIGN KEY (item_id) REFERENCES portfolio_items (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS site_profile (
  id INT NOT NULL AUTO_INCREMENT,
  full_name VARCHAR(150) NOT NULL DEFAULT 'Jose Miguel Esperat',
  title_tagline VARCHAR(255) DEFAULT 'Computer Science Student & Full Stack Web Developer',
  bio TEXT DEFAULT NULL,
  avatar_path VARCHAR(255) DEFAULT NULL,
  email VARCHAR(150) DEFAULT 'esperatjosemiguel@gmail.com',
  github_url VARCHAR(255) DEFAULT '',
  linkedin_url VARCHAR(255) DEFAULT '',
  location VARCHAR(100) DEFAULT 'Philippines',
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
