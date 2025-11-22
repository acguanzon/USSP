-- Migration: Add allowed_tiers column to events table
-- Date: 2025-11-22

USE ussp_portal;

ALTER TABLE events 
ADD COLUMN allowed_tiers VARCHAR(100) DEFAULT 'all' AFTER location,
ADD INDEX idx_allowed_tiers (allowed_tiers);
