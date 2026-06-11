-- ============================================================
--  KUSINA SA KALSADA — MySQL Database
-- ============================================================

CREATE DATABASE IF NOT EXISTS kusina_kalsada
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE kusina_kalsada;

-- ===== USERS TABLE =====
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(80)  NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    fname      VARCHAR(80)  NOT NULL,
    lname      VARCHAR(80)  NOT NULL,
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default admin: password = admin123  (sha256)
INSERT IGNORE INTO users (username, password, fname, lname)
VALUES (
    'admin',
    '240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9',
    'Admin',
    'User'
);

-- ===== MENU ITEMS TABLE =====
CREATE TABLE IF NOT EXISTS menu_items (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(120) NOT NULL,
    category    VARCHAR(60)  NOT NULL,
    price       VARCHAR(40)  NOT NULL,
    description TEXT,
    image       VARCHAR(200) DEFAULT '',
    created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Sample menu data
INSERT IGNORE INTO menu_items (name, category, price, description, image) VALUES
('Isaw (Grilled Intestines)',  'grilled', '₱15–₱30', 'Marinated pork or chicken intestines coiled onto skewers and grilled over charcoal until smoky and flavorful.', 'isaw.jpg'),
('Golden Kwek-Kwek',           'fried',   '₱20–₱35', 'Quail eggs coated in orange batter and deep-fried. Best dipped in spiced vinegar with onions and chilies.', 'kwekwek.jpg'),
('Fish Balls / Squid Balls',   'classic', '₱10–₱25', 'The iconic "tusok-tusok" favorite. You choose your sawsawan: sweet or spicy.', 'fishball.jpg'),
('The Legendary Balut',        'classic', '₱25–₱45', 'Fertilized duck embryo, boiled and eaten with salt and vinegar. Known as the "test of courage."', 'balut.jpg'),
('Caramelized Banana Cue',     'sweet',   '₱15–₱25', 'Saba bananas fried in brown sugar until perfectly caramelized. The perfect afternoon meryenda.', 'bananacue.jpg'),
('Turon (Banana Spring Rolls)','sweet',   '₱15–₱30', 'Saba and langka wrapped in lumpia wrapper and fried until the sugar crystallizes into a golden crunch.', 'turon.jpg'),
('Adidas (Chicken Feet)',      'grilled', '₱10–₱20', 'Grilled chicken feet marinated in barbecue sauce. Soft, smoky, and satisfyingly chewy.', 'paa.jpg'),
('Betamax (Grilled Blood)',    'grilled', '₱10–₱20', 'Coagulated pork or chicken blood cut into rectangular blocks and grilled.', 'betamax.jpg'),
('Warm Silken Taho',           'sweet',   '₱20–₱40', 'Hot silken tofu with arnibal syrup and sago pearls. The quintessential Filipino morning ritual.', 'taho.jpg'),
('Dirty Ice Cream (Sorbetes)', 'sweet',   '₱25–₱40', 'Traditional ice cream made from carabao or coconut milk. Best served in a cone or bread roll.', 'sorbetes.jpg'),
('Crispy Kikiam',              'fried',   '₱10–₱20', 'Minced pork and vegetables wrapped and deep-fried. The fastest-selling item on any kanto.', 'kikiam.jpg'),
('Street Calamares',           'fried',   '₱35–₱60', 'Deep-fried battered squid rings served with spiced vinegar dipping sauce.', 'calamares.jpg');

-- ===== ADMIN LOGS TABLE =====
CREATE TABLE IF NOT EXISTS admin_logs (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user       VARCHAR(80)  NOT NULL,
    action     VARCHAR(40)  NOT NULL,
    detail     TEXT,
    ip         VARCHAR(45)  DEFAULT '',
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
