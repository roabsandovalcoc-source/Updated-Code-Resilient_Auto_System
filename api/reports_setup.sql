-- =====================================================
-- REPORTS MONTHLY TABLE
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
