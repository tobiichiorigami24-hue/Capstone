-- Create visitors table for RFID visitor registration
CREATE TABLE IF NOT EXISTS `visitors` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `visitor_name` VARCHAR(100) NOT NULL,
  `rfid_code` VARCHAR(50) NOT NULL,
  `purpose` VARCHAR(255) NULL,
  `contact_number` VARCHAR(20) NULL,
  `registered_at` DATETIME NOT NULL,
  `status` ENUM('active', 'inactive') DEFAULT 'active',
  PRIMARY KEY (`id`),
  UNIQUE KEY `rfid_code` (`rfid_code`),
  INDEX `idx_status` (`status`),
  INDEX `idx_registered_at` (`registered_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


