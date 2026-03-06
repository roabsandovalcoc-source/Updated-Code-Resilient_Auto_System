-- =====================================================
-- RESILIENT AUTO SYSTEM - PERFORMANCE DATABASE SETUP
-- Run this in phpMyAdmin or MySQL CLI
-- =====================================================

USE resilient_auto_db;

-- Drop existing empty performance table
DROP TABLE IF EXISTS performance;

-- =====================================================
-- 1. PERFORMANCE MONTHS TABLE
-- Tracks each monthly performance period
-- =====================================================
CREATE TABLE IF NOT EXISTS performance_months (
    id INT AUTO_INCREMENT PRIMARY KEY,
    month INT NOT NULL,
    year INT NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    archived_date DATE DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_month_year (month, year)
);

-- =====================================================
-- 2. PERFORMANCE TARGETS TABLE
-- Per-employee targets for each monthly period
-- =====================================================
CREATE TABLE IF NOT EXISTS performance_targets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    employee_name VARCHAR(255) NOT NULL DEFAULT '',
    month_id INT NOT NULL,
    target_amount DECIMAL(12,2) NOT NULL,
    bonus_amount DECIMAL(12,2) DEFAULT 2000.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_emp_month (employee_id, month_id),
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    FOREIGN KEY (month_id) REFERENCES performance_months(id) ON DELETE CASCADE
);

-- =====================================================
-- 3. PERFORMANCE SALES TABLE
-- Individual sale transactions per employee per month
-- =====================================================
CREATE TABLE IF NOT EXISTS performance_sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    employee_name VARCHAR(255) NOT NULL DEFAULT '',
    month_id INT NOT NULL,
    sale_amount DECIMAL(12,2) NOT NULL,
    sale_date DATE NOT NULL,
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    FOREIGN KEY (month_id) REFERENCES performance_months(id) ON DELETE CASCADE
);

-- =====================================================
-- SEED DATA - Matching system 
-- =====================================================

-- Ensure employees exist (IDs 5-8 from database_setup.sql)
INSERT IGNORE INTO employees (id, name, role, daily_rate, quota, sales, commission_rate) VALUES
(5, 'Alex Rivera', 'Master Tinter', 500.00, 30000.00, 0.00, 0.0500),
(6, 'Sarah Chen', 'Sales Manager', 500.00, 40000.00, 0.00, 0.0500),
(7, 'Mike Johnson', 'Upholstery Tech', 500.00, 25000.00, 0.00, 0.0500),
(8, 'David Kim', 'Junior Installer', 500.00, 20000.00, 0.00, 0.0500);

-- Create monthly periods
INSERT INTO performance_months (id, month, year, is_active, archived_date) VALUES
(1, 1, 2026, 0, '2026-02-01'),
(2, 2, 2026, 1, NULL);

-- January 2026 targets (archived month)
INSERT INTO performance_targets (employee_id, employee_name, month_id, target_amount, bonus_amount) VALUES
(5, 'Alex Rivera', 1, 30000, 2000),
(6, 'Sarah Chen', 1, 40000, 2000),
(7, 'Mike Johnson', 1, 25000, 2000),
(8, 'David Kim', 1, 20000, 2000);

-- January 2026 sales (archived - matches incentive history in screenshot)
INSERT INTO performance_sales (employee_id, employee_name, month_id, sale_amount, sale_date) VALUES
(5, 'Alex Rivera', 1, 32000, '2026-01-15'),
(6, 'Sarah Chen', 1, 41000, '2026-01-20'),
(7, 'Mike Johnson', 1, 15000, '2026-01-25'),
(8, 'David Kim', 1, 12000, '2026-01-28');

-- February 2026 targets (active month)
INSERT INTO performance_targets (employee_id, employee_name, month_id, target_amount, bonus_amount) VALUES
(5, 'Alex Rivera', 2, 30000, 2000),
(6, 'Sarah Chen', 2, 40000, 2000),
(7, 'Mike Johnson', 2, 25000, 2000),
(8, 'David Kim', 2, 20000, 2000);

-- February 2026 sales (active - matches current performance cards in screenshot)
-- Alex Rivera: Total = 15000 + 10000 + 7000 = 32,000
INSERT INTO performance_sales (employee_id, employee_name, month_id, sale_amount, sale_date) VALUES
(5, 'Alex Rivera', 2, 15000, '2026-02-03'),
(5, 'Alex Rivera', 2, 10000, '2026-02-07'),
(5, 'Alex Rivera', 2, 7000, '2026-02-11');

-- Sarah Chen: Total = 20000 + 15000 = 35,000
INSERT INTO performance_sales (employee_id, employee_name, month_id, sale_amount, sale_date) VALUES
(6, 'Sarah Chen', 2, 20000, '2026-02-02'),
(6, 'Sarah Chen', 2, 15000, '2026-02-09');

-- Mike Johnson: Total = 10000 + 9000 = 19,000
INSERT INTO performance_sales (employee_id, employee_name, month_id, sale_amount, sale_date) VALUES
(7, 'Mike Johnson', 2, 10000, '2026-02-04'),
(7, 'Mike Johnson', 2, 9000, '2026-02-10');

-- David Kim: Total = 12000 + 9000 = 21,000
INSERT INTO performance_sales (employee_id, employee_name, month_id, sale_amount, sale_date) VALUES
(8, 'David Kim', 2, 12000, '2026-02-05'),
(8, 'David Kim', 2, 9000, '2026-02-08');
