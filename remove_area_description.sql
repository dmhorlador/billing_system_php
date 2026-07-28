-- ================================================================
-- Migration Script: Remove Description from Areas Table
-- Run this in phpMyAdmin or via command line:
--   mysql -u root -p ar_novalink_billing < remove_area_description.sql
-- ================================================================

USE ar_novalink_billing;

-- Remove the description column from areas table
ALTER TABLE areas DROP COLUMN IF EXISTS description;

-- Verify the change
DESCRIBE areas;

-- ================================================================
-- DONE! The description field has been removed from the areas table.
-- ================================================================
