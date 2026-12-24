-- CHURCH PRAYERS (shown first in the members' Prayer Guide)
-- Back up the database first, then run this once. Running it again changes nothing.
-- Until it is run, the Prayer Guide shows only its built-in prayers.

CREATE TABLE IF NOT EXISTS church_prayers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    prayer_category VARCHAR(80) NULL,
    prayer_text TEXT NOT NULL,
    scripture_reference VARCHAR(180) NULL,
    status ENUM('Draft','Published') NOT NULL DEFAULT 'Draft',
    published_at DATETIME NULL,
    created_by INT NULL,
    updated_by INT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_church_prayers_status (status),
    INDEX idx_church_prayers_category (prayer_category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @is_new = (SELECT COUNT(*) = 0 FROM permissions WHERE permission_key = 'prayers.manage');
INSERT INTO permissions (permission_key, permission_name, module_name) VALUES
('prayers.manage','Add, edit, publish and delete Church Prayers','Worship Resources')
ON DUPLICATE KEY UPDATE module_name=module_name;

-- Given to every role that already manages the Service Program, the first time only.
INSERT IGNORE INTO role_permissions (role, permission_id, allowed)
SELECT rp.role, p.id, 1 FROM role_permissions rp
JOIN permissions s ON s.id=rp.permission_id AND s.permission_key='order_of_service.manage'
JOIN permissions p ON p.permission_key='prayers.manage'
WHERE rp.allowed=1 AND @is_new = 1;
