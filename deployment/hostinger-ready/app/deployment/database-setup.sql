-- BMIS Production Database Setup
-- Run this script after creating your database in Hostinger hPanel

-- Set proper character set and collation
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Create essential users and roles (run after migrations)
-- This will be handled by seeders, but here for reference

-- Example admin user (update with your details)
-- INSERT INTO users (name, email, email_verified_at, password, created_at, updated_at)
-- VALUES ('System Administrator', 'admin@yourdomain.com', NOW(), '$2y$12$your_hashed_password_here', NOW(), NOW());

-- Post-deployment optimization queries
-- These can be run after your data is imported

-- Optimize tables for production
-- OPTIMIZE TABLE users, inhabitants, households, barangays;

-- Update statistics
-- ANALYZE TABLE users, inhabitants, households, barangays;

-- Essential indexes for performance (if not already created by migrations)
-- CREATE INDEX IF NOT EXISTS idx_inhabitants_barangay_id ON inhabitants(barangay_id);
-- CREATE INDEX IF NOT EXISTS idx_inhabitants_household_id ON inhabitants(household_id);
-- CREATE INDEX IF NOT EXISTS idx_households_barangay_id ON households(barangay_id);

SET FOREIGN_KEY_CHECKS = 1;

-- Production settings
-- These should be set at the database level for optimal performance

-- For MyISAM tables (if any)
-- SET GLOBAL key_buffer_size = 16M;

-- For InnoDB tables
-- SET GLOBAL innodb_buffer_pool_size = 128M; -- Adjust based on available memory

-- Connection settings
-- SET GLOBAL max_connections = 100; -- Adjust based on your hosting plan

-- Query cache (if available)
-- SET GLOBAL query_cache_size = 16M;
-- SET GLOBAL query_cache_type = ON;
