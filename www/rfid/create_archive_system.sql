-- =====================================================
-- Archive System for Graduated Students' Logs
-- Holy Family Academy RFID System
-- =====================================================
-- This creates tables and structure to archive logs by graduation year

-- 1. Add status and graduation fields to students table
-- Note: MySQL doesn't support IF NOT EXISTS in ALTER TABLE
-- Use the SetupArchive controller instead, or run these one by one manually

-- Check if status column exists, if not add it
SET @dbname = DATABASE();
SET @tablename = "students";
SET @columnname = "status";
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  "SELECT 'Column status already exists.';",
  CONCAT("ALTER TABLE ", @tablename, " ADD COLUMN `status` ENUM('active', 'graduated', 'transferred', 'archived') DEFAULT 'active' AFTER `section`;")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Add graduation_year
SET @columnname = "graduation_year";
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  "SELECT 'Column graduation_year already exists.';",
  CONCAT("ALTER TABLE ", @tablename, " ADD COLUMN `graduation_year` YEAR NULL AFTER `status`;")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Add graduation_date
SET @columnname = "graduation_date";
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  "SELECT 'Column graduation_date already exists.';",
  CONCAT("ALTER TABLE ", @tablename, " ADD COLUMN `graduation_date` DATE NULL AFTER `graduation_year`;")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Add archived_at
SET @columnname = "archived_at";
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  "SELECT 'Column archived_at already exists.';",
  CONCAT("ALTER TABLE ", @tablename, " ADD COLUMN `archived_at` DATETIME NULL AFTER `graduation_date`;")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Add indexes (will fail if already exists, that's okay)
ALTER TABLE `students` ADD INDEX `idx_status` (`status`);
ALTER TABLE `students` ADD INDEX `idx_graduation_year` (`graduation_year`);

-- 2. Create archive logs tables (separate from active logs)
CREATE TABLE IF NOT EXISTS `topup_logs_archive` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `rfid_code` VARCHAR(50) NOT NULL,
  `student_id` INT(11) NULL,
  `first_name` VARCHAR(50) NULL,
  `last_name` VARCHAR(50) NULL,
  `grade_level` VARCHAR(50) NULL,
  `grade` VARCHAR(20) NULL,
  `section` VARCHAR(20) NULL,
  `student_ids` VARCHAR(20) NULL,
  `student_image` VARCHAR(255) NULL,
  `log_time` TIME NOT NULL,
  `log_date` DATE NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `graduation_year` YEAR NULL,
  `school_year` VARCHAR(20) NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_student_id` (`student_id`),
  INDEX `idx_rfid_code` (`rfid_code`),
  INDEX `idx_log_date` (`log_date`),
  INDEX `idx_graduation_year` (`graduation_year`),
  INDEX `idx_grade_level` (`grade_level`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `exit_logs_archive` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `rfid_code` VARCHAR(50) NOT NULL,
  `student_id` INT(11) NULL,
  `first_name` VARCHAR(50) NULL,
  `last_name` VARCHAR(50) NULL,
  `grade_level` VARCHAR(50) NULL,
  `grade` VARCHAR(20) NULL,
  `section` VARCHAR(20) NULL,
  `student_ids` VARCHAR(20) NULL,
  `student_image` VARCHAR(255) NULL,
  `log_time` TIME NOT NULL,
  `log_date` DATE NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `graduation_year` YEAR NULL,
  `school_year` VARCHAR(20) NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_student_id` (`student_id`),
  INDEX `idx_rfid_code` (`rfid_code`),
  INDEX `idx_log_date` (`log_date`),
  INDEX `idx_graduation_year` (`graduation_year`),
  INDEX `idx_grade_level` (`grade_level`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Create archive index table for easy navigation
CREATE TABLE IF NOT EXISTS `log_archives` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `archive_name` VARCHAR(100) NOT NULL,
  `graduation_year` YEAR NOT NULL,
  `grade_level` VARCHAR(50) NULL,
  `total_entry_logs` INT(11) DEFAULT 0,
  `total_exit_logs` INT(11) DEFAULT 0,
  `total_students` INT(11) DEFAULT 0,
  `archived_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `archived_by` VARCHAR(50) NULL,
  `description` TEXT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_archive` (`graduation_year`, `grade_level`),
  INDEX `idx_graduation_year` (`graduation_year`),
  INDEX `idx_grade_level` (`grade_level`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Update existing logs to have school_year if not present
-- (This is optional, run only if needed)
-- UPDATE topup_logs SET school_year = YEAR(log_date) WHERE school_year IS NULL;
-- UPDATE exit_logs SET school_year = YEAR(log_date) WHERE school_year IS NULL;

SELECT 'Archive system tables created successfully!' as message;

