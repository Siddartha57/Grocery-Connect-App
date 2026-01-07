-- Notifications Feature Database Setup
-- Run these SQL commands in phpMyAdmin or MySQL CLI

-- 1. Create notifications table
CREATE TABLE IF NOT EXISTS notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    order_id INT NULL,
    title VARCHAR(100) NOT NULL,
    message VARCHAR(255) NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user_id (user_id),
    INDEX idx_order_id (order_id),
    INDEX idx_created_at (created_at)
);

-- 2. Add notifications_enabled column to users table
ALTER TABLE users ADD COLUMN IF NOT EXISTS notifications_enabled TINYINT(1) DEFAULT 1;

-- Note: If your MySQL version doesn't support IF NOT EXISTS for ALTER TABLE,
-- use this command instead:
-- ALTER TABLE users ADD COLUMN notifications_enabled TINYINT(1) DEFAULT 1;
