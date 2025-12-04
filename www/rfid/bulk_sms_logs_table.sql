-- Bulk SMS Logs Table
-- Tracks bulk SMS sends with filter criteria used
CREATE TABLE IF NOT EXISTS `sms_bulk_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `message` text NOT NULL,
  `recipient_count` int(11) NOT NULL DEFAULT 0,
  `success_count` int(11) NOT NULL DEFAULT 0,
  `failed_count` int(11) NOT NULL DEFAULT 0,
  `grade_level` varchar(50) NULL,
  `grade` varchar(20) NULL,
  `section` varchar(20) NULL,
  `status_filter` varchar(20) NULL COMMENT 'all, success, failed',
  `additional_phones` text NULL COMMENT 'Additional phone numbers added manually',
  `message_id` varchar(100) NULL,
  `error_message` text NULL,
  `sent_at` datetime NOT NULL,
  `provider` varchar(20) NOT NULL DEFAULT 'gateway',
  `created_by` varchar(50) NULL,
  PRIMARY KEY (`id`),
  KEY `sent_at` (`sent_at`),
  KEY `grade_level` (`grade_level`),
  KEY `grade` (`grade`),
  KEY `section` (`section`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

