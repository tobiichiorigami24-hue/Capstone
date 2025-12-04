-- =====================================================
-- SMS Notification System Database Setup (Fixed Version)
-- Holy Family Academy RFID System
-- =====================================================

-- Create SMS Logs Table for tracking SMS notifications
CREATE TABLE IF NOT EXISTS `sms_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `message` text NOT NULL,
  `success` tinyint(1) NOT NULL DEFAULT 0,
  `error_message` text NULL,
  `message_id` varchar(100) NULL,
  `sent_at` datetime NOT NULL,
  `provider` varchar(20) NOT NULL DEFAULT 'local',
  PRIMARY KEY (`id`),
  KEY `student_id` (`student_id`),
  KEY `sent_at` (`sent_at`),
  KEY `success` (`success`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create SMS Settings Table for configuration
CREATE TABLE IF NOT EXISTS `sms_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text NOT NULL,
  `description` text NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default SMS settings
INSERT INTO `sms_settings` (`setting_key`, `setting_value`, `description`) VALUES
('sms_provider', 'local', 'SMS provider: twilio, globe, semaphore, local'),
('sms_enabled', '1', 'Enable/disable SMS notifications (1=enabled, 0=disabled)'),
('entry_notifications', '1', 'Send SMS when student enters (1=enabled, 0=disabled)'),
('exit_notifications', '1', 'Send SMS when student exits (1=enabled, 0=disabled)'),
('late_notifications', '1', 'Send SMS when student is late (1=enabled, 0=disabled)'),
('absent_notifications', '0', 'Send SMS when student is absent (1=enabled, 0=disabled)'),
('late_threshold', '08:00:00', 'Time threshold for late notifications (HH:MM:SS)'),
('school_name', 'Holy Family Academy', 'School name for SMS messages'),
('twilio_account_sid', '', 'Twilio Account SID'),
('twilio_auth_token', '', 'Twilio Auth Token'),
('twilio_from_number', '', 'Twilio phone number'),
('semaphore_api_key', '', 'Semaphore API Key'),
('semaphore_from_name', 'Holy Family Academy', 'Semaphore sender name'),
('globe_app_id', '', 'Globe Labs App ID'),
('globe_app_secret', '', 'Globe Labs App Secret'),
('globe_short_code', '', 'Globe Labs Short Code');

-- Create SMS Templates Table for customizable messages (without emojis)
CREATE TABLE IF NOT EXISTS `sms_templates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `template_name` varchar(50) NOT NULL,
  `template_type` varchar(20) NOT NULL,
  `message_template` text NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `template_name` (`template_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default SMS templates (without emojis)
INSERT INTO `sms_templates` (`template_name`, `template_type`, `message_template`, `is_active`) VALUES
('entry_notification', 'entry', '[SUCCESS] {student_name} has entered {school_name} at {time} on {date}. Have a great day!', 1),
('late_notification', 'late', '[LATE] {student_name} arrived late at {time} on {date}. Please ensure punctuality.', 1),
('exit_notification', 'exit', '[EXIT] {student_name} has left {school_name} at {time} on {date}. Safe travels!', 1),
('emergency_notification', 'emergency', '[EMERGENCY] {student_name} - {message}. Please contact the school immediately.', 1),
('custom_reminder', 'reminder', '[REMINDER] {student_name}: {message}', 1),
('absent_notification', 'absent', '[ABSENT] {student_name} was absent on {date}. Please contact the school if this is unexpected.', 1);

-- Create SMS Queue Table for handling bulk SMS
CREATE TABLE IF NOT EXISTS `sms_queue` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `message` text NOT NULL,
  `message_type` varchar(20) NOT NULL,
  `priority` int(11) NOT NULL DEFAULT 5,
  `status` enum('pending','processing','sent','failed') NOT NULL DEFAULT 'pending',
  `attempts` int(11) NOT NULL DEFAULT 0,
  `max_attempts` int(11) NOT NULL DEFAULT 3,
  `scheduled_at` datetime NULL,
  `sent_at` datetime NULL,
  `error_message` text NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `student_id` (`student_id`),
  KEY `status` (`status`),
  KEY `priority` (`priority`),
  KEY `scheduled_at` (`scheduled_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create SMS Statistics Table for analytics
CREATE TABLE IF NOT EXISTS `sms_statistics` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `total_sent` int(11) NOT NULL DEFAULT 0,
  `total_successful` int(11) NOT NULL DEFAULT 0,
  `total_failed` int(11) NOT NULL DEFAULT 0,
  `total_cost` decimal(10,4) NOT NULL DEFAULT 0.0000,
  `provider` varchar(20) NOT NULL DEFAULT 'local',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `date_provider` (`date`, `provider`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create SMS Blacklist Table for blocked numbers
CREATE TABLE IF NOT EXISTS `sms_blacklist` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `phone_number` varchar(20) NOT NULL,
  `reason` text NULL,
  `blocked_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `blocked_by` varchar(50) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `phone_number` (`phone_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create SMS Rate Limiting Table
CREATE TABLE IF NOT EXISTS `sms_rate_limits` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `phone_number` varchar(20) NOT NULL,
  `message_type` varchar(20) NOT NULL,
  `count` int(11) NOT NULL DEFAULT 1,
  `window_start` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `window_end` timestamp NOT NULL,
  PRIMARY KEY (`id`),
  KEY `phone_number` (`phone_number`),
  KEY `window_end` (`window_end`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add indexes for better performance
ALTER TABLE `sms_logs` ADD INDEX `idx_provider_sent` (`provider`, `sent_at`);
ALTER TABLE `sms_logs` ADD INDEX `idx_student_sent` (`student_id`, `sent_at`);
ALTER TABLE `sms_queue` ADD INDEX `idx_status_priority` (`status`, `priority`);
ALTER TABLE `sms_queue` ADD INDEX `idx_scheduled_status` (`scheduled_at`, `status`);

-- Insert sample data for testing (optional)
INSERT INTO `sms_statistics` (`date`, `total_sent`, `total_successful`, `total_failed`, `provider`) VALUES
(CURDATE(), 0, 0, 0, 'local');

-- Show table creation results
SELECT 'SMS Logs Table' as table_name, COUNT(*) as record_count FROM sms_logs
UNION ALL
SELECT 'SMS Settings Table', COUNT(*) FROM sms_settings
UNION ALL
SELECT 'SMS Templates Table', COUNT(*) FROM sms_templates
UNION ALL
SELECT 'SMS Queue Table', COUNT(*) FROM sms_queue
UNION ALL
SELECT 'SMS Statistics Table', COUNT(*) FROM sms_statistics;

-- Display current SMS settings
SELECT setting_key, setting_value, description FROM sms_settings ORDER BY setting_key;

-- Display SMS templates
SELECT template_name, template_type, message_template FROM sms_templates WHERE is_active = 1; 