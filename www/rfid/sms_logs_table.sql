-- SMS Logs Table for tracking SMS notifications
CREATE TABLE IF NOT EXISTS `sms_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `message` text NOT NULL,
  `success` tinyint(1) NOT NULL DEFAULT 0,
  `error_message` text NULL,
  `message_id` varchar(100) NULL,
  `sent_at` datetime NOT NULL,
  `provider` varchar(20) NOT NULL DEFAULT 'twilio',
  PRIMARY KEY (`id`),
  KEY `student_id` (`student_id`),
  KEY `sent_at` (`sent_at`),
  KEY `success` (`success`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add SMS settings table for configuration
CREATE TABLE IF NOT EXISTS `sms_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text NOT NULL,
  `description` text NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
('semaphore_from_name', 'Holy Family Academy', 'Semaphore sender name'); 