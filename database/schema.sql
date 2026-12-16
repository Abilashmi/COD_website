-- BRIX COD website: schema (MySQL 5.7+/8, MariaDB 10.4+). utf8mb4 throughout.
-- Safe to re-run: every table uses CREATE TABLE IF NOT EXISTS.
-- Run with:  php database/install.php   (or import in phpMyAdmin)

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ------------------------------------------------------------- admins
CREATE TABLE IF NOT EXISTS admins (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name            VARCHAR(120) NOT NULL,
  email           VARCHAR(190) NOT NULL,
  password_hash   VARCHAR(255) NOT NULL,
  role            ENUM('owner','editor') NOT NULL DEFAULT 'editor',
  last_login_at   DATETIME NULL,
  created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_admins_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------ media_library
CREATE TABLE IF NOT EXISTS media_library (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  folder          ENUM('blogs','case-studies','media') NOT NULL DEFAULT 'media',
  path            VARCHAR(255) NOT NULL COMMENT 'Web path, e.g. /uploads/blogs/2026/12/ab12cd34.jpg',
  webp_path       VARCHAR(255) NULL COMMENT 'WebP copy when the server could make one',
  original_name   VARCHAR(255) NOT NULL,
  mime_type       VARCHAR(60)  NOT NULL,
  size_bytes      INT UNSIGNED NOT NULL,
  width           SMALLINT UNSIGNED NULL,
  height          SMALLINT UNSIGNED NULL,
  alt_text        VARCHAR(255) NOT NULL DEFAULT '',
  uploaded_by     INT UNSIGNED NULL,
  created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_media_path (path),
  KEY idx_media_folder_created (folder, created_at),
  CONSTRAINT fk_media_admin FOREIGN KEY (uploaded_by) REFERENCES admins (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------- blog_categories
CREATE TABLE IF NOT EXISTS blog_categories (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name            VARCHAR(80)  NOT NULL,
  slug            VARCHAR(100) NOT NULL,
  description     VARCHAR(300) NOT NULL DEFAULT '',
  sort_order      SMALLINT NOT NULL DEFAULT 0,
  created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_blog_categories_slug (slug),
  KEY idx_blog_categories_sort (sort_order, name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------- blogs
-- Visible on the site when status is 'published' or 'scheduled' AND published_at <= NOW().
CREATE TABLE IF NOT EXISTS blogs (
  id                INT UNSIGNED NOT NULL AUTO_INCREMENT,
  category_id       INT UNSIGNED NULL,
  featured_image_id INT UNSIGNED NULL,
  created_by        INT UNSIGNED NULL,
  title             VARCHAR(200) NOT NULL,
  slug              VARCHAR(220) NOT NULL,
  excerpt           VARCHAR(400) NOT NULL DEFAULT '',
  content           MEDIUMTEXT NOT NULL,
  author_name       VARCHAR(120) NOT NULL DEFAULT '',
  author_role       VARCHAR(120) NOT NULL DEFAULT '',
  reading_time      TINYINT UNSIGNED NOT NULL DEFAULT 1,
  seo_title         VARCHAR(120) NOT NULL DEFAULT '',
  meta_description  VARCHAR(320) NOT NULL DEFAULT '',
  status            ENUM('draft','published','scheduled') NOT NULL DEFAULT 'draft',
  is_featured       TINYINT(1) NOT NULL DEFAULT 0,
  published_at      DATETIME NULL,
  created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_blogs_slug (slug),
  KEY idx_blogs_status_published (status, published_at),
  KEY idx_blogs_category (category_id, published_at),
  KEY idx_blogs_featured (is_featured, published_at),
  CONSTRAINT fk_blogs_category FOREIGN KEY (category_id) REFERENCES blog_categories (id) ON DELETE SET NULL,
  CONSTRAINT fk_blogs_image FOREIGN KEY (featured_image_id) REFERENCES media_library (id) ON DELETE SET NULL,
  CONSTRAINT fk_blogs_admin FOREIGN KEY (created_by) REFERENCES admins (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------- blog_tags
CREATE TABLE IF NOT EXISTS blog_tags (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name            VARCHAR(60) NOT NULL,
  slug            VARCHAR(80) NOT NULL,
  created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_blog_tags_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------- blog_tag_relations
CREATE TABLE IF NOT EXISTS blog_tag_relations (
  blog_id         INT UNSIGNED NOT NULL,
  tag_id          INT UNSIGNED NOT NULL,
  PRIMARY KEY (blog_id, tag_id),
  KEY idx_blog_tag_relations_tag (tag_id),
  CONSTRAINT fk_btr_blog FOREIGN KEY (blog_id) REFERENCES blogs (id) ON DELETE CASCADE,
  CONSTRAINT fk_btr_tag FOREIGN KEY (tag_id) REFERENCES blog_tags (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------- case_studies
CREATE TABLE IF NOT EXISTS case_studies (
  id                  INT UNSIGNED NOT NULL AUTO_INCREMENT,
  logo_id             INT UNSIGNED NULL,
  featured_image_id   INT UNSIGNED NULL,
  created_by          INT UNSIGNED NULL,
  brand_name          VARCHAR(150) NOT NULL,
  slug                VARCHAR(180) NOT NULL,
  title               VARCHAR(200) NOT NULL COMMENT 'Story headline',
  industry            VARCHAR(80)  NOT NULL DEFAULT '',
  industry_slug       VARCHAR(100) NOT NULL DEFAULT '',
  location            VARCHAR(120) NOT NULL DEFAULT '',
  website_url         VARCHAR(255) NOT NULL DEFAULT '',
  summary             VARCHAR(400) NOT NULL DEFAULT '',
  introduction        MEDIUMTEXT NULL,
  challenge           MEDIUMTEXT NULL,
  existing_problems   MEDIUMTEXT NULL COMMENT 'Problems with the existing COD process',
  solution            MEDIUMTEXT NULL,
  implementation      MEDIUMTEXT NULL,
  results             MEDIUMTEXT NULL,
  features_used       VARCHAR(500) NOT NULL DEFAULT '' COMMENT 'Comma-separated feature keys from config/content.php',
  testimonial_quote   TEXT NULL,
  testimonial_author  VARCHAR(120) NOT NULL DEFAULT '',
  testimonial_role    VARCHAR(150) NOT NULL DEFAULT '',
  seo_title           VARCHAR(120) NOT NULL DEFAULT '',
  meta_description    VARCHAR(320) NOT NULL DEFAULT '',
  status              ENUM('draft','published','scheduled') NOT NULL DEFAULT 'draft',
  is_featured         TINYINT(1) NOT NULL DEFAULT 0,
  published_at        DATETIME NULL,
  created_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_case_studies_slug (slug),
  KEY idx_case_studies_status_published (status, published_at),
  KEY idx_case_studies_industry (industry_slug),
  KEY idx_case_studies_featured (is_featured, published_at),
  CONSTRAINT fk_cs_logo FOREIGN KEY (logo_id) REFERENCES media_library (id) ON DELETE SET NULL,
  CONSTRAINT fk_cs_image FOREIGN KEY (featured_image_id) REFERENCES media_library (id) ON DELETE SET NULL,
  CONSTRAINT fk_cs_admin FOREIGN KEY (created_by) REFERENCES admins (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------- case_study_metrics
-- Only rows with is_verified = 1 are shown (and animated) on the public site.
CREATE TABLE IF NOT EXISTS case_study_metrics (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  case_study_id   INT UNSIGNED NOT NULL,
  label           VARCHAR(120) NOT NULL,
  value           DECIMAL(14,2) NOT NULL DEFAULT 0,
  decimals        TINYINT UNSIGNED NOT NULL DEFAULT 0,
  prefix          VARCHAR(8)  NOT NULL DEFAULT '',
  suffix          VARCHAR(16) NOT NULL DEFAULT '',
  description     VARCHAR(200) NOT NULL DEFAULT '',
  is_verified     TINYINT(1) NOT NULL DEFAULT 0,
  sort_order      SMALLINT NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  KEY idx_csm_case_study (case_study_id, sort_order),
  CONSTRAINT fk_csm_case_study FOREIGN KEY (case_study_id) REFERENCES case_studies (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------- contact_enquiries
CREATE TABLE IF NOT EXISTS contact_enquiries (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name            VARCHAR(120) NOT NULL,
  email           VARCHAR(190) NOT NULL,
  store_url       VARCHAR(255) NOT NULL DEFAULT '',
  topic           VARCHAR(40)  NOT NULL DEFAULT 'general',
  plan_key        VARCHAR(30)  NOT NULL DEFAULT '',
  message         TEXT NOT NULL,
  source_page     VARCHAR(190) NOT NULL DEFAULT '',
  status          ENUM('new','read','replied','archived') NOT NULL DEFAULT 'new',
  ip_hash         CHAR(64) NOT NULL DEFAULT '',
  user_agent      VARCHAR(255) NOT NULL DEFAULT '',
  created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_enquiries_status_created (status, created_at),
  KEY idx_enquiries_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------ site_settings
CREATE TABLE IF NOT EXISTS site_settings (
  setting_key     VARCHAR(80) NOT NULL,
  setting_value   TEXT NOT NULL,
  updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------ pricing_plans
-- Every plan includes every COD feature; plans may have unlimited COD orders
-- and a plan-specific transaction fee.
CREATE TABLE IF NOT EXISTS pricing_plans (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  plan_key        VARCHAR(30)  NOT NULL,
  name            VARCHAR(60)  NOT NULL,
  tagline         VARCHAR(120) NOT NULL DEFAULT '',
  monthly_price   DECIMAL(10,2) NOT NULL DEFAULT 0,
  annual_price    DECIMAL(10,2) NULL,
  transaction_fee_percent DECIMAL(5,2) NOT NULL DEFAULT 0,
  order_limit     INT UNSIGNED NULL,
  is_active       TINYINT(1) NOT NULL DEFAULT 1,
  sort_order      SMALLINT NOT NULL DEFAULT 0,
  updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_pricing_plans_key (plan_key),
  KEY idx_pricing_plans_sort (is_active, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------- activity_log
CREATE TABLE IF NOT EXISTS activity_log (
  id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  admin_id        INT UNSIGNED NULL,
  action          VARCHAR(40) NOT NULL,
  entity_type     VARCHAR(40) NOT NULL,
  entity_id       INT UNSIGNED NULL,
  label           VARCHAR(255) NOT NULL DEFAULT '',
  created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_activity_created (created_at),
  KEY idx_activity_entity (entity_type, entity_id),
  CONSTRAINT fk_activity_admin FOREIGN KEY (admin_id) REFERENCES admins (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------- rate_limits
CREATE TABLE IF NOT EXISTS rate_limits (
  bucket          VARCHAR(40) NOT NULL,
  key_hash        CHAR(64) NOT NULL,
  hits            INT UNSIGNED NOT NULL DEFAULT 0,
  window_start    DATETIME NOT NULL,
  PRIMARY KEY (bucket, key_hash),
  KEY idx_rate_limits_window (window_start)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
