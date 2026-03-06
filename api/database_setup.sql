-- =====================================================
-- RESILIENT AUTO SYSTEM - COMPLETE DATABASE SETUP
-- Run this in phpMyAdmin or MySQL CLI
-- =====================================================

-- Create database if not exists
CREATE DATABASE IF NOT EXISTS resilient_auto_db;
USE resilient_auto_db;

-- =====================================================
-- 1. EMPLOYEES TABLE
-- Stores all employee information
-- =====================================================
CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    role VARCHAR(100) NOT NULL,
    daily_rate DECIMAL(10, 2) DEFAULT 500.00,
    quota DECIMAL(12, 2) DEFAULT 30000.00,
    sales DECIMAL(12, 2) DEFAULT 0.00,
    commission_rate DECIMAL(5, 4) DEFAULT 0.0500,
    status VARCHAR(50) DEFAULT 'Active',
    check_in VARCHAR(20) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Add columns if they don't exist (for existing tables)
-- Run these separately if needed:
-- ALTER TABLE employees ADD COLUMN IF NOT EXISTS daily_rate DECIMAL(10, 2) DEFAULT 500.00;
-- ALTER TABLE employees ADD COLUMN IF NOT EXISTS quota DECIMAL(12, 2) DEFAULT 30000.00;
-- ALTER TABLE employees ADD COLUMN IF NOT EXISTS sales DECIMAL(12, 2) DEFAULT 0.00;
-- ALTER TABLE employees ADD COLUMN IF NOT EXISTS commission_rate DECIMAL(5, 4) DEFAULT 0.0500;
-- ALTER TABLE employees ADD COLUMN IF NOT EXISTS status VARCHAR(50) DEFAULT 'Active';
-- ALTER TABLE employees ADD COLUMN IF NOT EXISTS check_in VARCHAR(20) DEFAULT NULL;

-- =====================================================
-- 2. ATTENDANCE TABLE
-- Stores daily attendance records for each employee
-- Columns match the system UI: ID, Employee, Daily Rate, Check In, Check Out, Hours, Status
-- =====================================================
CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    emp_id INT NOT NULL,
    date DATE NOT NULL,
    check_in VARCHAR(20) DEFAULT '--',
    check_out VARCHAR(20) DEFAULT '--',
    hours_worked INT DEFAULT 0,
    status ENUM('Present', 'Late', 'Absent') DEFAULT 'Absent',
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_emp_date (emp_id, date),
    FOREIGN KEY (emp_id) REFERENCES employees(id) ON DELETE CASCADE
);

-- =====================================================
-- 3. BOOKINGS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    service_type VARCHAR(100) NOT NULL,
    vehicle_type VARCHAR(100) NOT NULL,
    details TEXT,
    price DECIMAL(10, 2) NOT NULL,
    booking_date DATE NOT NULL,
    booking_time VARCHAR(50) NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    is_deleted TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- 4. EMPLOYEE SALES TABLE
-- Tracks individual sales transactions
-- =====================================================
CREATE TABLE IF NOT EXISTS employee_sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    emp_id INT NOT NULL,
    amount DECIMAL(12, 2) NOT NULL,
    date_logged DATE DEFAULT (CURRENT_DATE),
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (emp_id) REFERENCES employees(id) ON DELETE CASCADE
);

-- =====================================================
-- 5. PAYROLL TABLE
-- Stores computed payroll records per employee per pay period
-- Semi-monthly: 1st-15th (first) and 16th-End (second)
-- =====================================================
CREATE TABLE IF NOT EXISTS payroll (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    daily_rate DECIMAL(10, 2) NOT NULL DEFAULT 500.00,
    days_worked INT NOT NULL DEFAULT 0,
    period_start DATE NOT NULL,
    period_end DATE NOT NULL,
    period_type ENUM('first', 'second') NOT NULL DEFAULT 'first',
    base_pay DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    bonuses DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    total_salary DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_emp_period (employee_id, period_start, period_end),
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
);

-- =====================================================
-- 6. PAYROLL LOGS TABLE (Legacy)
-- Tracks payment history
-- =====================================================
CREATE TABLE IF NOT EXISTS payroll_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    emp_id INT NOT NULL,
    amount_paid DECIMAL(12, 2) NOT NULL,
    period_start DATE NOT NULL,
    period_end DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (emp_id) REFERENCES employees(id) ON DELETE CASCADE
);

-- =====================================================
-- 7. REPORTS MONTHLY TABLE
-- Stores aggregated monthly report snapshots
-- Auto-generated from completed bookings data
-- =====================================================
CREATE TABLE IF NOT EXISTS reports_monthly (
    id INT AUTO_INCREMENT PRIMARY KEY,
    month INT NOT NULL,
    year INT NOT NULL,
    tint_jobs INT NOT NULL DEFAULT 0,
    upholstery_jobs INT NOT NULL DEFAULT 0,
    total_jobs INT NOT NULL DEFAULT 0,
    tint_revenue DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    upholstery_revenue DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    total_revenue DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_month_year (month, year)
);

-- =====================================================
-- INSERT SAMPLE EMPLOYEES (Matching your system data)
-- Only insert if table is empty
-- =====================================================
INSERT INTO employees (id, name, role, daily_rate, quota, sales, commission_rate) 
SELECT * FROM (
    SELECT 5 as id, 'Alex Rivera' as name, 'Master Tinter' as role, 500.00 as daily_rate, 30000.00 as quota, 0.00 as sales, 0.0500 as commission_rate
    UNION SELECT 6, 'Sarah Chen', 'Sales Manager', 500.00, 40000.00, 0.00, 0.0500
    UNION SELECT 7, 'Mike Johnson', 'Upholstery Tech', 500.00, 25000.00, 0.00, 0.0500
    UNION SELECT 8, 'David Kim', 'Junior Installer', 500.00, 20000.00, 0.00, 0.0500
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM employees LIMIT 1);

-- =====================================================
-- INSERT SAMPLE ATTENDANCE FOR TODAY
-- =====================================================
INSERT INTO attendance (emp_id, date, check_in, check_out, hours_worked, status)
SELECT * FROM (
    SELECT 5 as emp_id, CURDATE() as date, '08:09 AM' as check_in, '06:36 PM' as check_out, 8 as hours_worked, 'Present' as status
    UNION SELECT 6, CURDATE(), '09:54 AM', '06:00 PM', 8, 'Present'
    UNION SELECT 7, CURDATE(), '--', '--', 0, 'Absent'
    UNION SELECT 8, CURDATE(), '10:40 AM', '05:25 PM', 7, 'Late'
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM attendance WHERE date = CURDATE() LIMIT 1);
