-- Migration: Add status column to event_attendance table
-- Date: 2025-11-22

USE ussp_portal;

ALTER TABLE event_attendance 
ADD COLUMN status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending' AFTER attended_at,
ADD INDEX idx_status (status);
