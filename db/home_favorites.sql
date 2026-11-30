-- Run once in phpMyAdmin (pastil_db). Adds the "Customer favorites" switch.
ALTER TABLE products ADD COLUMN IF NOT EXISTS is_favorite TINYINT(1) NOT NULL DEFAULT 0;
