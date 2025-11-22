ALTER TABLE events ADD COLUMN allowed_tiers VARCHAR(100) DEFAULT 'all' AFTER location;
ALTER TABLE events ADD INDEX idx_allowed_tiers (allowed_tiers);
