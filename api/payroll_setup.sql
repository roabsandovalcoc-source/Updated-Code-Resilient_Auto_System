-- =====================================================
-- RESILIENT AUTO SYSTEM - PAYROLL DATABASE SETUP
-- Run this in phpMyAdmin or MySQL CLI
-- =====================================================

USE resilient_auto_db;

-- Drop old payroll_logs table if it exists (replaced by payroll)
-- DROP TABLE IF EXISTS payroll_logs;

-- =====================================================
-- PAYROLL TABLE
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
