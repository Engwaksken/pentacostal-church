-- SERVICE (first, second, ...) for offertory collections. Adds offertory.service_session.
-- Run once. It is safe to re-run.

SET @sql := IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'offertory' AND COLUMN_NAME = 'service_session') > 0,
  'SELECT 1', 'ALTER TABLE offertory ADD COLUMN service_session VARCHAR(40) NULL AFTER service_type');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
