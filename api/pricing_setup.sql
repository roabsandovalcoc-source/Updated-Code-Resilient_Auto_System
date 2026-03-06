-- =====================================================
-- RESILIENT AUTO SYSTEM - PRICING TABLES SETUP
-- Run this in phpMyAdmin or MySQL CLI
-- =====================================================

USE resilient_auto_db;

-- =====================================================
-- TINT PRICES TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS tint_prices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    series_name VARCHAR(100) NOT NULL,
    description VARCHAR(255) DEFAULT '',
    sedan_price DECIMAL(10, 2) NOT NULL DEFAULT 0,
    suv_price DECIMAL(10, 2) NOT NULL DEFAULT 0,
    van_price DECIMAL(10, 2) NOT NULL DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_series (series_name)
);

-- =====================================================
-- UPHOLSTERY PRICES TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS upholstery_prices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    design_name VARCHAR(100) NOT NULL,
    description VARCHAR(255) DEFAULT '',
    sedan_price DECIMAL(10, 2) NOT NULL DEFAULT 0,
    suv_price DECIMAL(10, 2) NOT NULL DEFAULT 0,
    van_price DECIMAL(10, 2) NOT NULL DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_design (design_name)
);

-- =====================================================
-- INSERT DEFAULT TINT PRICES
-- =====================================================
INSERT INTO tint_prices (series_name, description, sedan_price, suv_price, van_price)
SELECT * FROM (
    SELECT 'BLACK SERIES' as series_name, 'Standard UV Protection, Privacy' as description, 2500.00 as sedan_price, 3500.00 as suv_price, 4500.00 as van_price
    UNION SELECT 'MAGIC SERIES', '95% Heat Rejection, Photochromic', 3000.00, 4000.00, 5000.00
    UNION SELECT 'NANO CERAMIC', '99% Heat Rejection, Ultimate Clarity', 5500.00, 6500.00, 7500.00
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM tint_prices LIMIT 1);

-- =====================================================
-- INSERT DEFAULT UPHOLSTERY PRICES
-- =====================================================
INSERT INTO upholstery_prices (design_name, description, sedan_price, suv_price, van_price)
SELECT * FROM (
    SELECT 'L-TYPE' as design_name, 'Budget-friendly cover' as description, 6000.00 as sedan_price, 9000.00 as suv_price, 15000.00 as van_price
    UNION SELECT 'BRUCE', 'Classic diamond stitch pattern', 7000.00, 10500.00, 17000.00
    UNION SELECT 'L-TOUCH', 'Modern minimalist design', 8000.00, 12000.00, 19000.00
    UNION SELECT 'PRESTIGE', 'Premium quilted luxury', 9000.00, 13000.00, 21000.00
    UNION SELECT 'CHITO', 'Executive full coverage', 10000.00, 14000.00, 23000.00
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM upholstery_prices LIMIT 1);
