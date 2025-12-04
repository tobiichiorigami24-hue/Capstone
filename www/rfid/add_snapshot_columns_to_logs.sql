-- Add snapshot columns to topup_logs table to store old student information
-- This allows old RFID taps to show the student information from when the RFID was active

ALTER TABLE `topup_logs` 
ADD COLUMN IF NOT EXISTS `student_id` INT(11) NULL AFTER `rfid_code`,
ADD COLUMN IF NOT EXISTS `first_name` VARCHAR(50) NULL AFTER `student_id`,
ADD COLUMN IF NOT EXISTS `last_name` VARCHAR(50) NULL AFTER `first_name`,
ADD COLUMN IF NOT EXISTS `grade_level` VARCHAR(50) NULL AFTER `last_name`,
ADD COLUMN IF NOT EXISTS `grade` VARCHAR(20) NULL AFTER `grade_level`,
ADD COLUMN IF NOT EXISTS `section` VARCHAR(20) NULL AFTER `grade`,
ADD COLUMN IF NOT EXISTS `student_ids` VARCHAR(20) NULL AFTER `section`,
ADD COLUMN IF NOT EXISTS `student_image` VARCHAR(255) NULL AFTER `student_ids`;

-- Add snapshot columns to exit_logs table to store old student information
ALTER TABLE `exit_logs` 
ADD COLUMN IF NOT EXISTS `student_id` INT(11) NULL AFTER `rfid_code`,
ADD COLUMN IF NOT EXISTS `first_name` VARCHAR(50) NULL AFTER `student_id`,
ADD COLUMN IF NOT EXISTS `last_name` VARCHAR(50) NULL AFTER `first_name`,
ADD COLUMN IF NOT EXISTS `grade_level` VARCHAR(50) NULL AFTER `last_name`,
ADD COLUMN IF NOT EXISTS `grade` VARCHAR(20) NULL AFTER `grade_level`,
ADD COLUMN IF NOT EXISTS `section` VARCHAR(20) NULL AFTER `grade`,
ADD COLUMN IF NOT EXISTS `student_ids` VARCHAR(20) NULL AFTER `section`,
ADD COLUMN IF NOT EXISTS `student_image` VARCHAR(255) NULL AFTER `student_ids`;

-- Add indexes for better query performance
ALTER TABLE `topup_logs` ADD INDEX IF NOT EXISTS `idx_student_id` (`student_id`);
ALTER TABLE `exit_logs` ADD INDEX IF NOT EXISTS `idx_student_id` (`student_id`);

