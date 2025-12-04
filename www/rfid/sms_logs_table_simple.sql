-- =====================================================
-- SMS Logs Table - Simplified Version
-- Holy Family Academy RFID System
-- =====================================================
-- This table matches the exact requirements from the capstone project

CREATE TABLE IF NOT EXISTS `sms_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `student_id` VARCHAR(50) NOT NULL,
  `guardian_number` VARCHAR(15) NOT NULL,
  `message` TEXT NOT NULL,
  `status` VARCHAR(20) DEFAULT 'Pending',
  `sent_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_student_id` (`student_id`),
  INDEX `idx_sent_at` (`sent_at`),
  INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Show table structure
DESCRIBE sms_logs;

