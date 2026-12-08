-- Fresh install or upgrade for the Kathiyavadi restaurant website.
CREATE DATABASE IF NOT EXISTS kathiyawadi_restaurant CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kathiyawadi_restaurant;
SET NAMES utf8mb4;

-- Settings Table (for site-wide settings)
CREATE TABLE IF NOT EXISTS settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    site_name VARCHAR(255) NOT NULL,
    tagline VARCHAR(255),
    hero_subtitle VARCHAR(255),
    hero_title VARCHAR(255),
    hero_description TEXT,
    story_label VARCHAR(100),
    story_title VARCHAR(255),
    story_description TEXT,
    story_image VARCHAR(255) DEFAULT 'story.jpg',
    featured_label VARCHAR(100) DEFAULT 'From Our Kitchen',
    featured_title VARCHAR(255) DEFAULT 'House Specialties',
    menu_label VARCHAR(100) DEFAULT 'Our Food',
    menu_title VARCHAR(255) DEFAULT 'Our Menu',
    gallery_label VARCHAR(100) DEFAULT 'A Look Inside',
    gallery_title VARCHAR(255) DEFAULT 'Our Gallery',
    contact_label VARCHAR(100) DEFAULT 'Visit Us',
    contact_title VARCHAR(255) DEFAULT 'Contact Us',
    reviews_title VARCHAR(255) DEFAULT 'What Our Guests Say',
    footer_copyright VARCHAR(255) DEFAULT 'Ladli Kathiyavadi. All rights reserved.',
    phone VARCHAR(50),
    email VARCHAR(100),
    address TEXT,
    whatsapp VARCHAR(50),
    map_embed_url TEXT,
    lunch_hours VARCHAR(100),
    dinner_hours VARCHAR(100),
    closed_day VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Menu Categories Table
CREATE TABLE IF NOT EXISTS menu_categories (
    cuisine_type VARCHAR(50) NOT NULL DEFAULT 'Kathiyavadi',
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Menu Items Table
CREATE TABLE IF NOT EXISTS menu_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    is_featured TINYINT(1) DEFAULT 0,
    featured_tag VARCHAR(50),
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES menu_categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Reviews Table
CREATE TABLE IF NOT EXISTS reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_name VARCHAR(255) NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    review_text TEXT NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Gallery Table
CREATE TABLE IF NOT EXISTS gallery (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category VARCHAR(100) NOT NULL,
    image VARCHAR(255) NOT NULL,
    alt_text VARCHAR(255),
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add fields missing from earlier releases while preserving existing values.
SET @schema_sql = IF(
    EXISTS (SELECT 1 FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'settings' AND COLUMN_NAME = 'story_image'),
    'DO 0',
    'ALTER TABLE settings ADD COLUMN story_image VARCHAR(255) DEFAULT ''story.jpg'''
);
PREPARE schema_change FROM @schema_sql;
EXECUTE schema_change;
DEALLOCATE PREPARE schema_change;

SET @schema_sql = IF(
    EXISTS (SELECT 1 FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'settings' AND COLUMN_NAME = 'featured_label'),
    'DO 0',
    'ALTER TABLE settings ADD COLUMN featured_label VARCHAR(100) DEFAULT ''From Our Kitchen'''
);
PREPARE schema_change FROM @schema_sql;
EXECUTE schema_change;
DEALLOCATE PREPARE schema_change;

SET @schema_sql = IF(
    EXISTS (SELECT 1 FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'settings' AND COLUMN_NAME = 'featured_title'),
    'DO 0',
    'ALTER TABLE settings ADD COLUMN featured_title VARCHAR(255) DEFAULT ''House Specialties'''
);
PREPARE schema_change FROM @schema_sql;
EXECUTE schema_change;
DEALLOCATE PREPARE schema_change;

SET @schema_sql = IF(
    EXISTS (SELECT 1 FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'settings' AND COLUMN_NAME = 'menu_label'),
    'DO 0',
    'ALTER TABLE settings ADD COLUMN menu_label VARCHAR(100) DEFAULT ''Our Food'''
);
PREPARE schema_change FROM @schema_sql;
EXECUTE schema_change;
DEALLOCATE PREPARE schema_change;

SET @schema_sql = IF(
    EXISTS (SELECT 1 FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'settings' AND COLUMN_NAME = 'menu_title'),
    'DO 0',
    'ALTER TABLE settings ADD COLUMN menu_title VARCHAR(255) DEFAULT ''Our Menu'''
);
PREPARE schema_change FROM @schema_sql;
EXECUTE schema_change;
DEALLOCATE PREPARE schema_change;

SET @schema_sql = IF(
    EXISTS (SELECT 1 FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'settings' AND COLUMN_NAME = 'gallery_label'),
    'DO 0',
    'ALTER TABLE settings ADD COLUMN gallery_label VARCHAR(100) DEFAULT ''A Look Inside'''
);
PREPARE schema_change FROM @schema_sql;
EXECUTE schema_change;
DEALLOCATE PREPARE schema_change;

SET @schema_sql = IF(
    EXISTS (SELECT 1 FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'settings' AND COLUMN_NAME = 'gallery_title'),
    'DO 0',
    'ALTER TABLE settings ADD COLUMN gallery_title VARCHAR(255) DEFAULT ''Our Gallery'''
);
PREPARE schema_change FROM @schema_sql;
EXECUTE schema_change;
DEALLOCATE PREPARE schema_change;

SET @schema_sql = IF(
    EXISTS (SELECT 1 FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'settings' AND COLUMN_NAME = 'contact_label'),
    'DO 0',
    'ALTER TABLE settings ADD COLUMN contact_label VARCHAR(100) DEFAULT ''Visit Us'''
);
PREPARE schema_change FROM @schema_sql;
EXECUTE schema_change;
DEALLOCATE PREPARE schema_change;

SET @schema_sql = IF(
    EXISTS (SELECT 1 FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'settings' AND COLUMN_NAME = 'contact_title'),
    'DO 0',
    'ALTER TABLE settings ADD COLUMN contact_title VARCHAR(255) DEFAULT ''Contact Us'''
);
PREPARE schema_change FROM @schema_sql;
EXECUTE schema_change;
DEALLOCATE PREPARE schema_change;

SET @schema_sql = IF(
    EXISTS (SELECT 1 FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'settings' AND COLUMN_NAME = 'reviews_title'),
    'DO 0',
    'ALTER TABLE settings ADD COLUMN reviews_title VARCHAR(255) DEFAULT ''What Our Guests Say'''
);
PREPARE schema_change FROM @schema_sql;
EXECUTE schema_change;
DEALLOCATE PREPARE schema_change;

SET @schema_sql = IF(
    EXISTS (SELECT 1 FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'settings' AND COLUMN_NAME = 'footer_copyright'),
    'DO 0',
    'ALTER TABLE settings ADD COLUMN footer_copyright VARCHAR(255) DEFAULT ''Ladli Kathiyavadi. All rights reserved.'''
);
PREPARE schema_change FROM @schema_sql;
EXECUTE schema_change;
DEALLOCATE PREPARE schema_change;

SET @schema_sql = IF(
    EXISTS (SELECT 1 FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'menu_categories' AND COLUMN_NAME = 'cuisine_type'),
    'DO 0',
    'ALTER TABLE menu_categories ADD COLUMN cuisine_type VARCHAR(50) NOT NULL DEFAULT ''Kathiyavadi'''
);
PREPARE schema_change FROM @schema_sql;
EXECUTE schema_change;
DEALLOCATE PREPARE schema_change;

-- Populate empty sections with the bundled sample content.
START TRANSACTION;
SET @seed_menu = NOT EXISTS (SELECT 1 FROM menu_categories) AND NOT EXISTS (SELECT 1 FROM menu_items);
SET @seed_reviews = NOT EXISTS (SELECT 1 FROM reviews);
SET @seed_gallery = NOT EXISTS (SELECT 1 FROM gallery);

INSERT INTO settings (id, site_name, tagline, hero_subtitle, hero_title, hero_description, story_label, story_title, story_description, phone, email, address, whatsapp, lunch_hours, dinner_hours, closed_day)
     SELECT 1, 'Ladli Kathiyavadi','Authentic Kathiyavadi Flavours','Est. 2010 · Saurashtra, Gujarat','Ladli Kathiyavadi','Farm-fresh ingredients. Age-old recipes. Served with love.','Our Story','Where Every Meal Feels Like Home','Rooted in the rustic traditions of Kathiyawad, Ladli Kathiyavadi brings you the bold, earthy flavours of Saurashtra — bajri rotla, smoky shaak, and the warmth of a family kitchen.','+91 98765 43210','info@ladlikathiyavadi.com','123 Main Street, City, State – 123456','919876543210','12:00 PM – 3:00 PM','7:00 PM – 11:00 PM','Every Monday'
     WHERE NOT EXISTS (SELECT 1 FROM settings LIMIT 1);

INSERT INTO menu_categories (name, display_order) SELECT 'Ladli Kathiyavadi Thali',1
WHERE @seed_menu;

INSERT INTO menu_categories (name, display_order) SELECT 'Rotla & Shaak',2
WHERE @seed_menu;

INSERT INTO menu_categories (name, display_order) SELECT 'Kadhi',3
WHERE @seed_menu;

INSERT INTO menu_items (category_id, name, description, price, image, is_featured, featured_tag, display_order)
     SELECT category.id,'Full Thali','A complete feast — rotla, dal, shaak, kadhi, chaas & more.',250,'thali.jpg',1,'Most Loved',1
FROM menu_categories AS category
WHERE @seed_menu AND category.name = 'Ladli Kathiyavadi Thali';

INSERT INTO menu_items (category_id, name, description, price, image, is_featured, featured_tag, display_order)
     SELECT category.id,'Mini Thali','Perfect portion for one person',180,'mini-thali.jpg',0,NULL,2
FROM menu_categories AS category
WHERE @seed_menu AND category.name = 'Ladli Kathiyavadi Thali';

INSERT INTO menu_items (category_id, name, description, price, image, is_featured, featured_tag, display_order)
     SELECT category.id,'Bajri Rotla with Ringan Shaak','Wood-fired millet flatbread with smoky brinjal shaak.',120,'rotla.jpg',1,'Chef''s Pick',1
FROM menu_categories AS category
WHERE @seed_menu AND category.name = 'Rotla & Shaak';

INSERT INTO menu_items (category_id, name, description, price, image, is_featured, featured_tag, display_order)
     SELECT category.id,'Juwar Rotla with Sev Tameta','Traditional jowar flatbread with tomato curry',130,'rotla2.jpg',0,NULL,2
FROM menu_categories AS category
WHERE @seed_menu AND category.name = 'Rotla & Shaak';

INSERT INTO menu_items (category_id, name, description, price, image, is_featured, featured_tag, display_order)
     SELECT category.id,'Gujarati Kadhi','Classic sweet and tangy yogurt curry',80,'kadhi.jpg',0,NULL,1
FROM menu_categories AS category
WHERE @seed_menu AND category.name = 'Kadhi';

INSERT INTO menu_items (category_id, name, description, price, image, is_featured, featured_tag, display_order)
     SELECT category.id,'Ladli Kathiyavadi Kadhi','Tangy, spiced yogurt curry — the soul of every thali.',90,'kadhi2.jpg',1,'Signature',2
FROM menu_categories AS category
WHERE @seed_menu AND category.name = 'Kadhi';

INSERT INTO reviews (customer_name, rating, review_text, display_order)
     SELECT 'Rajesh P.',5,'Authentic taste! Best Ladli Kathiyavadi food in the city.',1
WHERE @seed_reviews;

INSERT INTO reviews (customer_name, rating, review_text, display_order)
     SELECT 'Priya S.',5,'The thali is amazing. Feels like home-cooked food.',2
WHERE @seed_reviews;

INSERT INTO reviews (customer_name, rating, review_text, display_order)
     SELECT 'Amit K.',4,'Great service and delicious rotla. Highly recommended!',3
WHERE @seed_reviews;

INSERT INTO gallery (category, image, alt_text, display_order) SELECT 'Our Food','food1.jpg','Kathiyawadi Thali',1
WHERE @seed_gallery;

INSERT INTO gallery (category, image, alt_text, display_order) SELECT 'Our Food','food2.jpg','Rotla',2
WHERE @seed_gallery;

INSERT INTO gallery (category, image, alt_text, display_order) SELECT 'Our Food','food3.jpg','Shaak',3
WHERE @seed_gallery;

INSERT INTO gallery (category, image, alt_text, display_order) SELECT 'Our Food','food4.jpg','Kadhi',4
WHERE @seed_gallery;

INSERT INTO gallery (category, image, alt_text, display_order) SELECT 'Our Space','interior1.jpg','Dining Area',1
WHERE @seed_gallery;

INSERT INTO gallery (category, image, alt_text, display_order) SELECT 'Our Space','interior2.jpg','Seating',2
WHERE @seed_gallery;

COMMIT;
