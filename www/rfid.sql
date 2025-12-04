/*
SQLyog Community v13.3.0 (64 bit)
MySQL - 10.3.17-MariaDB : Database - rfid
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`rfid` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `rfid`;

/*Table structure for table `attendance_logs` */

DROP TABLE IF EXISTS `attendance_logs`;

CREATE TABLE `attendance_logs` (
  `log_id` int(11) NOT NULL AUTO_INCREMENT,
  `rfid_code` varchar(50) NOT NULL,
  `user_type` enum('student') NOT NULL,
  `entry_time` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`log_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

/*Data for the table `attendance_logs` */

/*Table structure for table `entry_logs` */

DROP TABLE IF EXISTS `entry_logs`;

CREATE TABLE `entry_logs` (
  `log_id` int(11) NOT NULL AUTO_INCREMENT,
  `rfid_code` varchar(100) NOT NULL,
  `entry_time` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`log_id`)
) ENGINE=InnoDB AUTO_INCREMENT=77 DEFAULT CHARSET=utf8;

/*Data for the table `entry_logs` */

insert  into `entry_logs`(`log_id`,`rfid_code`,`entry_time`) values 
(60,'0036465006','2025-05-05 02:48:38'),
(61,'0036465006','2025-05-05 02:50:15'),
(62,'0036465006','2025-05-05 02:51:28'),
(63,'0036465006','2025-05-05 02:53:24'),
(64,'0036465006','2025-05-05 02:59:46'),
(65,'0036465006','2025-05-05 03:13:21'),
(66,'0036465006','2025-05-05 03:22:17'),
(67,'0036465006','2025-05-05 03:25:04'),
(68,'0036465006','2025-05-05 03:26:53'),
(69,'0036465006','2025-05-05 03:33:09'),
(70,'0036465006','2025-05-05 03:37:23'),
(71,'0112032337','2025-05-05 14:20:12'),
(72,'0112032337','2025-05-05 14:20:29'),
(73,'0112032337','2025-05-05 14:22:08'),
(74,'0036465006','2025-07-15 23:37:01'),
(75,'0036465006','2025-07-16 01:30:03'),
(76,'0036465006','2025-07-16 01:30:41');

/*Table structure for table `exit_logs` */

DROP TABLE IF EXISTS `exit_logs`;

CREATE TABLE `exit_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `rfid_code` varchar(100) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `grade_level` varchar(50) DEFAULT NULL,
  `grade` varchar(20) DEFAULT NULL,
  `section` varchar(20) DEFAULT NULL,
  `student_ids` varchar(20) DEFAULT NULL,
  `student_image` varchar(255) DEFAULT NULL,
  `exit_time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `rfid_code` (`rfid_code`),
  KEY `idx_student_id` (`student_id`)
) ENGINE=InnoDB AUTO_INCREMENT=102 DEFAULT CHARSET=utf8mb4;

/*Data for the table `exit_logs` */

insert  into `exit_logs`(`id`,`rfid_code`,`student_id`,`first_name`,`last_name`,`grade_level`,`grade`,`section`,`student_ids`,`student_image`,`exit_time`) values 
(1,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-20 23:18:20'),
(2,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-20 23:18:31'),
(3,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-20 23:20:31'),
(4,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-20 23:23:34'),
(5,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-20 23:27:32'),
(6,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-20 23:29:09'),
(7,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-20 23:32:31'),
(8,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-20 23:35:18'),
(9,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-20 23:36:20'),
(10,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-20 23:39:55'),
(11,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-20 23:40:33'),
(12,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-20 23:44:57'),
(13,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-20 23:45:07'),
(14,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-20 23:50:06'),
(15,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 00:10:11'),
(16,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 00:24:31'),
(17,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 00:36:48'),
(18,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 00:43:23'),
(19,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 00:45:23'),
(20,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 00:49:50'),
(21,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 00:53:47'),
(22,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 00:55:10'),
(23,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 00:59:15'),
(24,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 01:04:47'),
(25,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 01:09:24'),
(26,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 01:15:09'),
(27,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 01:18:02'),
(28,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 01:30:11'),
(29,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 01:36:56'),
(30,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 01:39:04'),
(31,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 01:42:25'),
(32,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 01:48:19'),
(33,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 01:54:11'),
(34,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 01:55:23'),
(35,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 01:56:55'),
(36,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:00:22'),
(37,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:03:31'),
(38,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:03:55'),
(39,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:04:43'),
(40,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:05:24'),
(41,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:09:55'),
(42,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:10:27'),
(43,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:14:42'),
(44,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:16:07'),
(45,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:18:08'),
(46,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:18:54'),
(47,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:19:20'),
(48,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:20:47'),
(49,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:22:24'),
(50,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:25:29'),
(51,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:28:33'),
(52,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:29:32'),
(53,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:31:41'),
(54,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:32:14'),
(55,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:35:23'),
(56,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:36:26'),
(57,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:42:30'),
(58,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:43:01'),
(59,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:47:46'),
(60,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:49:07'),
(61,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:50:26'),
(62,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:51:09'),
(63,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:52:46'),
(64,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:53:26'),
(65,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:53:40'),
(66,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:54:04'),
(67,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:54:14'),
(68,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:54:25'),
(69,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:54:40'),
(70,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:54:53'),
(71,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:55:01'),
(72,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 02:55:48'),
(73,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 03:34:17'),
(74,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 03:37:52'),
(75,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 03:41:27'),
(76,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 03:43:57'),
(77,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 03:47:17'),
(78,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 03:47:37'),
(79,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-21 03:48:33'),
(81,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-24 02:42:07'),
(83,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-30 21:41:38'),
(86,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-11-26 15:12:14'),
(87,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-11-28 18:24:44'),
(90,'1697317513',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-11-29 19:51:21'),
(91,'1062771486',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-11-30 15:23:49'),
(92,'1062771486',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-11-30 15:25:59'),
(93,'1062771486',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-11-30 15:26:52'),
(94,'1062771486',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-11-30 15:41:31'),
(95,'1062771486',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-11-30 15:52:11'),
(96,'1062771486',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-11-30 16:06:44'),
(97,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-11-30 16:07:57'),
(98,'1697317513',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-11-30 16:08:27'),
(99,'1062771486',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-11-30 16:08:49'),
(100,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-12-03 21:53:11'),
(101,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-12-03 21:53:44');

/*Table structure for table `exit_logs_archive` */

DROP TABLE IF EXISTS `exit_logs_archive`;

CREATE TABLE `exit_logs_archive` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `rfid_code` varchar(50) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `grade_level` varchar(50) DEFAULT NULL,
  `grade` varchar(20) DEFAULT NULL,
  `section` varchar(20) DEFAULT NULL,
  `student_ids` varchar(20) DEFAULT NULL,
  `student_image` varchar(255) DEFAULT NULL,
  `log_time` time NOT NULL,
  `log_date` date NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `graduation_year` year(4) DEFAULT NULL,
  `school_year` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_student_id` (`student_id`),
  KEY `idx_rfid_code` (`rfid_code`),
  KEY `idx_log_date` (`log_date`),
  KEY `idx_graduation_year` (`graduation_year`),
  KEY `idx_grade_level` (`grade_level`)
) ENGINE=InnoDB AUTO_INCREMENT=94 DEFAULT CHARSET=utf8mb4;

/*Data for the table `exit_logs_archive` */

insert  into `exit_logs_archive`(`id`,`rfid_code`,`student_id`,`first_name`,`last_name`,`grade_level`,`grade`,`section`,`student_ids`,`student_image`,`log_time`,`log_date`,`created_at`,`graduation_year`,`school_year`) values 
(1,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','23:18:20','2025-10-20','2025-11-28 01:38:34',2025,'2025'),
(2,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','23:18:31','2025-10-20','2025-11-28 01:38:34',2025,'2025'),
(3,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','23:20:31','2025-10-20','2025-11-28 01:38:34',2025,'2025'),
(4,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','23:23:34','2025-10-20','2025-11-28 01:38:34',2025,'2025'),
(5,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','23:27:32','2025-10-20','2025-11-28 01:38:34',2025,'2025'),
(6,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','23:29:09','2025-10-20','2025-11-28 01:38:34',2025,'2025'),
(7,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','23:32:31','2025-10-20','2025-11-28 01:38:34',2025,'2025'),
(8,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','23:35:18','2025-10-20','2025-11-28 01:38:34',2025,'2025'),
(9,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','23:36:20','2025-10-20','2025-11-28 01:38:34',2025,'2025'),
(10,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','23:39:55','2025-10-20','2025-11-28 01:38:34',2025,'2025'),
(11,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','23:40:33','2025-10-20','2025-11-28 01:38:34',2025,'2025'),
(12,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','23:44:57','2025-10-20','2025-11-28 01:38:34',2025,'2025'),
(13,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','23:45:07','2025-10-20','2025-11-28 01:38:34',2025,'2025'),
(14,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','23:50:06','2025-10-20','2025-11-28 01:38:34',2025,'2025'),
(15,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','00:10:11','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(16,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','00:24:31','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(17,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','00:36:48','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(18,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','00:43:23','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(19,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','00:45:23','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(20,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','00:49:50','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(21,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','00:53:47','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(22,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','00:55:10','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(23,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','00:59:15','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(24,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','01:04:47','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(25,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','01:09:24','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(26,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','01:15:09','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(27,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','01:18:02','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(28,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','01:30:11','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(29,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','01:36:56','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(30,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','01:39:04','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(31,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','01:42:25','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(32,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','01:48:19','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(33,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','01:54:11','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(34,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','01:55:23','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(35,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','01:56:55','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(36,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:00:22','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(37,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:03:31','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(38,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:03:55','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(39,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:04:43','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(40,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:05:24','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(41,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:09:55','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(42,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:10:27','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(43,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:14:42','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(44,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:16:07','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(45,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:18:08','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(46,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:18:54','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(47,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:19:20','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(48,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:20:47','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(49,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:22:24','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(50,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:25:29','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(51,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:28:33','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(52,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:29:32','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(53,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:31:41','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(54,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:32:14','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(55,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:35:23','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(56,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:36:26','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(57,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:42:30','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(58,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:43:01','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(59,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:47:46','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(60,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:49:07','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(61,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:50:26','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(62,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:51:09','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(63,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:52:46','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(64,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:53:26','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(65,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:53:40','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(66,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:54:04','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(67,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:54:14','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(68,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:54:25','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(69,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:54:40','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(70,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:54:53','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(71,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:55:01','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(72,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:55:48','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(73,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','03:34:17','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(74,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','03:37:52','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(75,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','03:41:27','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(76,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','03:43:57','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(77,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','03:47:17','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(78,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','03:47:37','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(79,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','03:48:33','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(80,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:42:07','2025-10-24','2025-11-28 01:38:34',2025,'2025'),
(81,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','21:41:38','2025-10-30','2025-11-28 01:38:34',2025,'2025'),
(85,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','18:24:44','2025-11-28','2025-11-29 12:12:18',2025,'2025'),
(86,'1697317513',77,'battoojk','tete','Junior High School','Grade 10','Section D','1341 - HF','student_692ade27456796.44264121.png','19:51:21','2025-11-29','2025-11-29 20:01:49',2025,'2025'),
(87,'1062771486',80,'Benedict','Boco','Senior High School','Grade 12','Section G','99 - HF','student_692bf0f9111352.12980808.png','15:23:49','2025-11-30','2025-11-30 16:15:40',2025,'2025'),
(88,'1062771486',80,'Benedict','Boco','Senior High School','Grade 12','Section G','99 - HF','student_692bf0f9111352.12980808.png','15:25:59','2025-11-30','2025-11-30 16:15:40',2025,'2025'),
(89,'1062771486',80,'Benedict','Boco','Senior High School','Grade 12','Section G','99 - HF','student_692bf0f9111352.12980808.png','15:26:52','2025-11-30','2025-11-30 16:15:40',2025,'2025'),
(90,'1062771486',80,'Benedict','Boco','Senior High School','Grade 12','Section G','99 - HF','student_692bf0f9111352.12980808.png','15:41:31','2025-11-30','2025-11-30 16:15:40',2025,'2025'),
(91,'1062771486',80,'Benedict','Boco','Senior High School','Grade 12','Section G','99 - HF','student_692bf0f9111352.12980808.png','15:52:11','2025-11-30','2025-11-30 16:15:40',2025,'2025'),
(92,'1062771486',80,'Benedict','Boco','Senior High School','Grade 12','Section G','99 - HF','student_692bf0f9111352.12980808.png','16:06:44','2025-11-30','2025-11-30 16:15:40',2025,'2025'),
(93,'1062771486',80,'Benedict','Boco','Senior High School','Grade 12','Section G','99 - HF','student_692bf0f9111352.12980808.png','16:08:49','2025-11-30','2025-11-30 16:15:40',2025,'2025');

/*Table structure for table `it_staff` */

DROP TABLE IF EXISTS `it_staff`;

CREATE TABLE `it_staff` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

/*Data for the table `it_staff` */

/*Table structure for table `log_archives` */

DROP TABLE IF EXISTS `log_archives`;

CREATE TABLE `log_archives` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `archive_name` varchar(100) NOT NULL,
  `graduation_year` year(4) NOT NULL,
  `grade_level` varchar(50) DEFAULT NULL,
  `total_entry_logs` int(11) DEFAULT 0,
  `total_exit_logs` int(11) DEFAULT 0,
  `total_students` int(11) DEFAULT 0,
  `archived_at` datetime DEFAULT current_timestamp(),
  `archived_by` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_archive` (`graduation_year`,`grade_level`),
  KEY `idx_graduation_year` (`graduation_year`),
  KEY `idx_grade_level` (`grade_level`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4;

/*Data for the table `log_archives` */

insert  into `log_archives`(`id`,`archive_name`,`graduation_year`,`grade_level`,`total_entry_logs`,`total_exit_logs`,`total_students`,`archived_at`,`archived_by`,`description`) values 
(1,'Senior High School - 2025',2025,'Senior High School',96,89,14,'2025-11-28 01:38:34','2','Archived 1 students and their logs (Updated)'),
(3,'Elementary - 2025',2025,'Elementary',3,3,7,'2025-11-28 14:38:43','2','Archived 1 students and their logs (Updated)'),
(6,'Junior High School - 2025',2025,'Junior High School',4,1,6,'2025-11-28 14:47:32','2','Archived 1 students and their logs (Updated)');

/*Table structure for table `sms_bulk_logs` */

DROP TABLE IF EXISTS `sms_bulk_logs`;

CREATE TABLE `sms_bulk_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `message` text NOT NULL,
  `recipient_count` int(11) NOT NULL DEFAULT 0,
  `success_count` int(11) NOT NULL DEFAULT 0,
  `failed_count` int(11) NOT NULL DEFAULT 0,
  `grade_level` varchar(50) DEFAULT NULL,
  `grade` varchar(20) DEFAULT NULL,
  `section` varchar(20) DEFAULT NULL,
  `status_filter` varchar(20) DEFAULT NULL,
  `additional_phones` text DEFAULT NULL,
  `message_id` varchar(100) DEFAULT NULL,
  `error_message` text DEFAULT NULL,
  `sent_at` datetime NOT NULL,
  `provider` varchar(20) NOT NULL DEFAULT 'gateway',
  `created_by` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sent_at` (`sent_at`),
  KEY `grade_level` (`grade_level`),
  KEY `grade` (`grade`),
  KEY `section` (`section`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;

/*Data for the table `sms_bulk_logs` */

insert  into `sms_bulk_logs`(`id`,`message`,`recipient_count`,`success_count`,`failed_count`,`grade_level`,`grade`,`section`,`status_filter`,`additional_phones`,`message_id`,`error_message`,`sent_at`,`provider`,`created_by`) values 
(2,'SYMPHONY',13,0,13,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-11-16 16:41:38','gateway',NULL),
(3,'ANOTHER DEBUG BULK SMS',13,13,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-11-16 16:50:31','gateway',NULL),
(4,'Hello123',6,6,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-11-26 12:53:48','gateway',NULL);

/*Table structure for table `sms_logs` */

DROP TABLE IF EXISTS `sms_logs`;

CREATE TABLE `sms_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `message` text NOT NULL,
  `success` tinyint(1) NOT NULL DEFAULT 0,
  `error_message` text DEFAULT NULL,
  `message_id` varchar(100) DEFAULT NULL,
  `sent_at` datetime NOT NULL,
  `provider` varchar(20) NOT NULL DEFAULT 'local',
  PRIMARY KEY (`id`),
  KEY `student_id` (`student_id`),
  KEY `sent_at` (`sent_at`),
  KEY `success` (`success`)
) ENGINE=InnoDB AUTO_INCREMENT=227 DEFAULT CHARSET=utf8mb4;

/*Data for the table `sms_logs` */

insert  into `sms_logs`(`id`,`student_id`,`phone_number`,`message`,`success`,`error_message`,`message_id`,`sent_at`,`provider`) values 
(104,60,'09063143328','Good day! \r\n\r\nMarkJustine, has EXITED Holy Family Academy at 3:20 PM. \r\n\r\n- Holy Family Academy',1,NULL,NULL,'2025-11-19 15:20:02','gateway'),
(106,60,'09063143328','Good day! \r\n\r\nMarkJustine, has ENTERED Holy Family Academy at 2:58 PM. \r\n\r\n- Holy Family Academy',1,NULL,NULL,'2025-11-20 14:58:31','gateway'),
(108,60,'09063143328','Good day! \r\n\r\nMarkJustine, has EXITED Holy Family Academy at 3:04 PM. \r\n\r\n- Holy Family Academy',1,NULL,NULL,'2025-11-20 15:04:15','gateway'),
(109,64,'09939046925','Good day! \r\n\r\nralphjames, has EXITED Holy Family Academy at 3:09 PM. \r\n\r\n- Holy Family Academy',1,NULL,NULL,'2025-11-20 15:09:51','gateway'),
(110,65,'09667740320','Good day! \r\n\r\njennabie, has EXITED Holy Family Academy at 3:13 PM. \r\n\r\n- Holy Family Academy',1,NULL,NULL,'2025-11-20 15:13:59','gateway'),
(111,66,'09357972943','Good day! \r\n\r\nRhiane, has EXITED Holy Family Academy at 3:17 PM. \r\n\r\n- Holy Family Academy',1,NULL,NULL,'2025-11-20 15:17:16','gateway'),
(114,64,'09939046925','Good day! \r\n\r\nralphjames, has ENTERED Holy Family Academy at 1:12 AM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-26 01:13:05','gateway'),
(115,65,'09667740320','Good day! \r\n\r\njennabie, has ENTERED Holy Family Academy at 1:13 AM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-26 01:13:25','gateway'),
(116,66,'09357972943','Good day! \r\n\r\nRhiane, has ENTERED Holy Family Academy at 1:13 AM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-26 01:13:43','gateway'),
(163,66,'09357972943','Good day! \r\n\r\nRhiane, has EXITED Holy Family Academy at 3:12 PM. \r\n\r\n- Holy Family Academy',1,NULL,NULL,'2025-11-26 15:12:16','gateway'),
(165,60,'09063143328','Good day! \r\n\r\nWanz, has EXITED Holy Family Academy at 6:24 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-28 18:24:54','gateway'),
(166,60,'09063143328','Good day! \r\n\r\nWanz, has RE-ENTERED Holy Family Academy at 6:24 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-28 18:25:08','gateway'),
(174,77,'09123132131','Good day! \r\n\r\nbattoojk, has EXITED Holy Family Academy at 7:51 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-29 19:51:31','gateway'),
(175,79,'09341234872','Good day! \r\n\r\nbal, has ENTERED Holy Family Academy at 12:50 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-30 12:50:39','gateway'),
(176,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-11-30 12:59:54','gateway'),
(177,66,'09357972943','Good day! \r\n\r\nRhiane, has ENTERED Holy Family Academy at 1:00 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-30 13:00:12','gateway'),
(178,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-11-30 13:00:21','gateway'),
(179,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-11-30 13:08:44','gateway'),
(180,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-11-30 13:14:48','gateway'),
(181,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-11-30 13:14:52','gateway'),
(182,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-11-30 14:25:33','gateway'),
(183,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-11-30 14:25:38','gateway'),
(184,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-11-30 14:30:09','gateway'),
(185,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-11-30 14:30:24','gateway'),
(186,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-11-30 14:35:21','gateway'),
(187,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-11-30 14:47:14','gateway'),
(188,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-11-30 15:18:37','gateway'),
(189,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-11-30 15:22:36','gateway'),
(190,80,'09687902917','Good day! \r\n\r\nBenedict, has EXITED Holy Family Academy at 3:23 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-30 15:23:59','gateway'),
(191,80,'09687902917','Good day! \r\n\r\nBenedict, has RE-ENTERED Holy Family Academy at 3:25 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-30 15:25:55','gateway'),
(192,80,'09687902917','Good day! \r\n\r\nBenedict, has EXITED Holy Family Academy at 3:25 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-30 15:26:09','gateway'),
(193,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-11-30 15:26:17','gateway'),
(194,80,'09687902917','Good day! \r\n\r\nBenedict, has RE-ENTERED Holy Family Academy at 3:26 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-30 15:26:30','gateway'),
(195,80,'09687902917','Good day! \r\n\r\nBenedict, has EXITED Holy Family Academy at 3:26 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-30 15:27:02','gateway'),
(196,80,'09687902917','Good day! \r\n\r\nBenedict, has RE-ENTERED Holy Family Academy at 3:31 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-30 15:31:37','gateway'),
(197,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-11-30 15:41:13','gateway'),
(198,80,'09687902917','Good day! \r\n\r\nBenedict, has EXITED Holy Family Academy at 3:41 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-30 15:41:41','gateway'),
(199,80,'09687902917','Good day! \r\n\r\nBenedict, has RE-ENTERED Holy Family Academy at 3:51 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-30 15:51:47','gateway'),
(200,80,'09687902917','Good day! \r\n\r\nBenedict, has EXITED Holy Family Academy at 3:52 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-30 15:52:21','gateway'),
(201,80,'09687902917','Good day! \r\n\r\nBenedict, has RE-ENTERED Holy Family Academy at 3:52 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-30 15:52:52','gateway'),
(202,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-11-30 16:06:44','gateway'),
(203,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-11-30 16:06:46','gateway'),
(204,80,'09687902917','Good day! \r\n\r\nBenedict, has EXITED Holy Family Academy at 4:06 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-30 16:06:54','gateway'),
(205,80,'09687902917','Good day! \r\n\r\nBenedict, has RE-ENTERED Holy Family Academy at 4:06 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-30 16:06:55','gateway'),
(206,66,'09357972943','Good day! \r\n\r\nRhiane, has EXITED Holy Family Academy at 4:07 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-30 16:08:07','gateway'),
(207,77,'09123132131','Good day! \r\n\r\nbattoojk, has EXITED Holy Family Academy at 4:08 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-30 16:08:37','gateway'),
(208,80,'09687902917','Good day! \r\n\r\nBenedict, has EXITED Holy Family Academy at 4:08 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-30 16:08:59','gateway'),
(209,66,'09357972943','Good day! \r\n\r\nRhiane, has RE-ENTERED Holy Family Academy at 4:08 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-30 16:09:00','gateway'),
(210,77,'09123132131','Good day! \r\n\r\nbattoojk, has RE-ENTERED Holy Family Academy at 4:08 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-30 16:09:01','gateway'),
(211,80,'09687902917','Good day! \r\n\r\nBenedict, has RE-ENTERED Holy Family Academy at 4:24 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-11-30 16:24:46','gateway'),
(212,65,'09667740320','Good day! \r\n\r\njennabie, has EXITED Holy Family Academy at 9:53 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-12-03 21:53:21','gateway'),
(213,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-12-03 21:53:23','gateway'),
(214,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-12-03 21:53:29','gateway'),
(215,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-12-03 21:53:35','gateway'),
(216,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-12-03 21:53:40','gateway'),
(217,66,'09357972943','Good day! \r\n\r\nRhiane, has EXITED Holy Family Academy at 9:53 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-12-03 21:53:54','gateway'),
(218,65,'09667740320','Good day! \r\n\r\njennabie, has RE-ENTERED Holy Family Academy at 9:54 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-12-03 21:54:52','gateway'),
(219,66,'09357972943','Good day! \r\n\r\nRhiane, has RE-ENTERED Holy Family Academy at 9:55 PM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-12-03 21:55:20','gateway'),
(220,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-12-04 09:58:36','gateway'),
(221,65,'09667740320','Good day! \r\n\r\njennabie, has ENTERED Holy Family Academy at 9:58 AM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-12-04 09:58:55','gateway'),
(222,66,'09357972943','Good day! \r\n\r\nRhiane, has ENTERED Holy Family Academy at 9:59 AM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-12-04 09:59:15','gateway'),
(223,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-12-04 10:05:08','gateway'),
(224,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-12-04 10:05:50','gateway'),
(225,0,'','Unregistered RFID tapped',0,'Failed: RFID code not registered in system',NULL,'2025-12-04 10:06:02','gateway'),
(226,80,'09687902917','Good day! \r\n\r\nBenedict, has ENTERED Holy Family Academy at 10:06 AM. \r\n\r\n- Holy Family Academy',0,'SMS Gateway not connected or unreachable - Please check gateway connection',NULL,'2025-12-04 10:06:29','gateway');

/*Table structure for table `sms_settings` */

DROP TABLE IF EXISTS `sms_settings`;

CREATE TABLE `sms_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text NOT NULL,
  `description` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4;

/*Data for the table `sms_settings` */

insert  into `sms_settings`(`id`,`setting_key`,`setting_value`,`description`,`updated_at`) values 
(1,'sms_provider','gateway','SMS provider: twilio, globe, semaphore, local','2025-11-14 22:13:49'),
(2,'sms_enabled','0','Enable/disable SMS notifications (1=enabled, 0=disabled)','2025-10-31 22:02:02'),
(3,'entry_notifications','1','Send SMS when student enters (1=enabled, 0=disabled)','2025-07-26 23:40:48'),
(4,'exit_notifications','1','Send SMS when student exits (1=enabled, 0=disabled)','2025-07-26 23:40:48'),
(5,'late_notifications','1','Send SMS when student is late (1=enabled, 0=disabled)','2025-07-26 23:40:48'),
(6,'absent_notifications','0','Send SMS when student is absent (1=enabled, 0=disabled)','2025-07-26 23:40:48'),
(7,'late_threshold','08:00:00','Time threshold for late notifications (HH:MM:SS)','2025-07-26 23:40:48'),
(8,'school_name','Holy Family Academy','School name for SMS messages','2025-07-26 23:40:48'),
(9,'twilio_account_sid','','Twilio Account SID','2025-07-26 23:40:48'),
(10,'twilio_auth_token','','Twilio Auth Token','2025-07-26 23:40:48'),
(11,'twilio_from_number','','Twilio phone number','2025-07-26 23:40:48'),
(12,'semaphore_api_key','','Semaphore API Key','2025-07-26 23:40:48'),
(13,'semaphore_from_name','Holy Family Academy','Semaphore sender name','2025-07-26 23:40:48'),
(14,'globe_app_id','','Globe Labs App ID','2025-07-26 23:40:48'),
(15,'globe_app_secret','','Globe Labs App Secret','2025-07-26 23:40:48'),
(16,'globe_short_code','','Globe Labs Short Code','2025-07-26 23:40:48'),
(17,'entry_template','Good day! \r\n\r\n{name}, has ENTERED Holy Family Academy at {time}. \r\n\r\n- Holy Family Academy','Auto-generated setting','2025-11-16 17:56:05'),
(18,'exit_template','Good day! \r\n\r\n{name}, has EXITED Holy Family Academy at {time}. \r\n\r\n- Holy Family Academy','Auto-generated setting','2025-11-16 18:37:15'),
(19,'retry_attempts','3','Auto-generated setting','2025-10-31 22:02:02'),
(20,'retry_delay','60','Auto-generated setting','2025-10-31 22:02:02'),
(21,'rate_limit','100','Auto-generated setting','2025-10-31 22:02:02'),
(22,'gateway_url','http://192.168.1.56:8080','Auto-generated setting','2025-11-26 12:31:25'),
(23,'gateway_api_key','a7lArm4maMOjNRCl5z7ARhTPQ6zCbkQl','Auto-generated setting','2025-11-16 15:39:37'),
(24,'reentry_template','Good day! \r\n\r\n{name}, has RE-ENTERED Holy Family Academy at {time}. \r\n\r\n- Holy Family Academy','Auto-generated setting','2025-11-16 18:36:32'),
(25,'time_in_elementary','07:59','Auto-generated setting','2025-11-26 15:11:03'),
(26,'time_out_elementary','15:00','Auto-generated setting','2025-11-26 15:11:03'),
(27,'time_in_junior_high','07:00','Auto-generated setting','2025-11-16 18:32:28'),
(28,'time_out_junior_high','15:00','Auto-generated setting','2025-11-16 18:32:28'),
(29,'time_in_senior_high','07:00','Auto-generated setting','2025-11-16 18:32:28'),
(30,'time_out_senior_high','18:00','Auto-generated setting','2025-11-16 18:32:28');

/*Table structure for table `sms_templates` */

DROP TABLE IF EXISTS `sms_templates`;

CREATE TABLE `sms_templates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `template_name` varchar(50) NOT NULL,
  `template_type` varchar(20) NOT NULL,
  `message_template` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `template_name` (`template_name`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4;

/*Data for the table `sms_templates` */

/*Table structure for table `staff_users` */

DROP TABLE IF EXISTS `staff_users`;

CREATE TABLE `staff_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `middle_initial` varchar(10) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `teacher_id` varchar(20) DEFAULT NULL,
  `rfid_identifier` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `unique_teacher_id` (`teacher_id`),
  UNIQUE KEY `unique_rfid_identifier` (`rfid_identifier`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

/*Data for the table `staff_users` */

insert  into `staff_users`(`id`,`username`,`password`,`first_name`,`middle_initial`,`last_name`,`teacher_id`,`rfid_identifier`) values 
(2,'admin','$2y$10$vtcjZFAd8kDPVNkDkstq3OK5iqkv8Uzbcb.oPek4KZvjMNsgDthl6',NULL,NULL,NULL,NULL,NULL);

/*Table structure for table `students` */

DROP TABLE IF EXISTS `students`;

CREATE TABLE `students` (
  `student_id` int(11) NOT NULL AUTO_INCREMENT,
  `rfid_code` varchar(50) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `grade_level` varchar(20) DEFAULT NULL,
  `grade` varchar(50) NOT NULL,
  `section` varchar(50) DEFAULT NULL,
  `status` enum('active','graduated','transferred','archived') DEFAULT 'active',
  `graduation_year` year(4) DEFAULT NULL,
  `graduation_date` date DEFAULT NULL,
  `archived_at` datetime DEFAULT NULL,
  `school_year` varchar(9) DEFAULT NULL,
  `guardian_name` varchar(100) DEFAULT NULL,
  `guardian_contact` varchar(15) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `student_image` varchar(255) DEFAULT NULL,
  `student_ids` varchar(100) NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `suffix` varchar(20) DEFAULT NULL COMMENT 'Student suffix (Jr., Sr., III, etc.)',
  `guardian_first_name` varchar(50) DEFAULT NULL COMMENT 'Guardian first name',
  `guardian_middle_name` varchar(50) DEFAULT NULL COMMENT 'Guardian middle name',
  `guardian_last_name` varchar(50) DEFAULT NULL COMMENT 'Guardian last name',
  `guardian_suffix` varchar(20) DEFAULT NULL COMMENT 'Guardian suffix (Jr., Sr., III, etc.)',
  `guardian_relationship` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`student_id`),
  UNIQUE KEY `rfid_code` (`rfid_code`),
  KEY `idx_status` (`status`),
  KEY `idx_graduation_year` (`graduation_year`)
) ENGINE=InnoDB AUTO_INCREMENT=81 DEFAULT CHARSET=utf8;

/*Data for the table `students` */

insert  into `students`(`student_id`,`rfid_code`,`first_name`,`middle_name`,`last_name`,`grade_level`,`grade`,`section`,`status`,`graduation_year`,`graduation_date`,`archived_at`,`school_year`,`guardian_name`,`guardian_contact`,`created_at`,`student_image`,`student_ids`,`updated_at`,`suffix`,`guardian_first_name`,`guardian_middle_name`,`guardian_last_name`,`guardian_suffix`,`guardian_relationship`) values 
(60,'0110587745','Wanz','Oxales','Gregorio','Senior High School','Grade 12','Section H','active',2025,'2025-11-29',NULL,'2024-2025',NULL,'09063143328','2025-11-19 14:39:26','student_691d661e6f9ea5.49947771.png','110 - HF',NULL,'Jr','Melvin','Perigrina','Gregorio','','Father'),
(64,'1764426377','ralphjames','salazar','tacorda','Senior High School','Grade 12','Section I','active',2025,'2025-11-29',NULL,NULL,NULL,'09939046925','2025-11-20 15:09:23','student_691ebea33b1198.63390402.png','1111 - HF',NULL,'','janet','','tacorda','','Mother'),
(65,'1613431433','jennabie','','sanjuan','Senior High School','Grade 12','Section I','active',2025,'2025-11-28',NULL,NULL,NULL,'09667740320','2025-11-20 15:13:38','student_691ebfa2dde830.91720259.png','7777 - HF',NULL,'','cristina','','sanjuan','','Mother'),
(66,'0037956354','Rhiane','Tado','Alejandro','Senior High School','Grade 11','Section G','active',NULL,NULL,NULL,'2024-2025',NULL,'09357972943','2025-11-20 15:17:00','student_691ec06cd4fa66.55977929.png','5555 - HF',NULL,'','Louise','Boks','Motilla','','Grandmother'),
(80,'1062771486','Benedict','','Boco','Senior High School','Grade 12','Section G','graduated',2025,'2025-11-30','2025-11-30 16:15:40',NULL,NULL,'09687902917','2025-11-30 15:23:37','student_692bf0f9111352.12980808.png','99 - HF',NULL,'','Balagbag','','Boco','','Other');

/*Table structure for table `students_logged` */

DROP TABLE IF EXISTS `students_logged`;

CREATE TABLE `students_logged` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` int(10) unsigned NOT NULL,
  `rfid_code` varchar(50) NOT NULL,
  `log_time` datetime NOT NULL,
  `log_date` date NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_log` (`student_id`,`log_date`)
) ENGINE=InnoDB AUTO_INCREMENT=68 DEFAULT CHARSET=utf8;

/*Data for the table `students_logged` */

insert  into `students_logged`(`id`,`student_id`,`rfid_code`,`log_time`,`log_date`) values 
(48,62,'3208549869','2025-11-19 14:42:42','2025-11-19'),
(49,60,'0110587745','2025-11-20 14:58:30','2025-11-20'),
(50,62,'3208549869','2025-11-20 14:58:42','2025-11-20'),
(51,64,'1764426377','2025-11-26 01:12:54','2025-11-26'),
(52,65,'1613431433','2025-11-26 01:13:15','2025-11-26'),
(53,66,'0037956354','2025-11-26 01:13:33','2025-11-26'),
(54,61,'1062771486','2025-11-26 02:18:04','2025-11-26'),
(57,69,'0492721298','2025-11-26 13:31:10','2025-11-26'),
(60,74,'1697317513','2025-11-29 12:09:32','2025-11-29'),
(61,75,'1697317513','2025-11-29 12:14:45','2025-11-29'),
(62,76,'1697317513','2025-11-29 12:25:55','2025-11-29'),
(63,79,'0036465006','2025-11-30 12:50:29','2025-11-30'),
(64,66,'0037956354','2025-11-30 13:00:02','2025-11-30'),
(65,65,'1613431433','2025-12-04 09:58:45','2025-12-04'),
(66,66,'0037956354','2025-12-04 09:59:05','2025-12-04'),
(67,80,'1062771486','2025-12-04 10:06:19','2025-12-04');

/*Table structure for table `students_logged_out` */

DROP TABLE IF EXISTS `students_logged_out`;

CREATE TABLE `students_logged_out` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `rfid_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `log_time` datetime NOT NULL,
  `log_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_student_date` (`student_id`,`log_date`),
  KEY `student_id` (`student_id`),
  KEY `rfid_code` (`rfid_code`),
  KEY `log_date` (`log_date`),
  KEY `log_time` (`log_time`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `students_logged_out` */

insert  into `students_logged_out`(`id`,`student_id`,`rfid_code`,`log_time`,`log_date`,`created_at`) values 
(7,60,'0110587745','2025-11-19 15:20:01','2025-11-19','2025-11-19 15:20:01'),
(8,62,'3208549869','2025-11-19 15:20:39','2025-11-19','2025-11-19 15:20:39'),
(9,60,'0110587745','2025-11-20 15:04:15','2025-11-20','2025-11-20 15:04:15'),
(10,64,'1764426377','2025-11-20 15:09:50','2025-11-20','2025-11-20 15:09:51'),
(11,65,'1613431433','2025-11-20 15:13:59','2025-11-20','2025-11-20 15:13:59'),
(12,66,'0037956354','2025-11-20 15:17:16','2025-11-20','2025-11-20 15:17:16'),
(13,61,'1062771486','2025-11-20 15:21:24','2025-11-20','2025-11-20 15:21:24'),
(14,69,'0492721298','2025-11-26 13:36:38','2025-11-26','2025-11-26 13:36:38'),
(17,66,'0037956354','2025-11-26 15:12:14','2025-11-26','2025-11-26 15:12:14'),
(18,60,'0110587745','2025-11-28 18:24:44','2025-11-28','2025-11-28 18:24:44'),
(21,77,'1697317513','2025-11-29 19:51:21','2025-11-29','2025-11-29 19:51:21'),
(22,80,'1062771486','2025-11-30 15:23:49','2025-11-30','2025-11-30 15:23:49'),
(23,66,'0037956354','2025-11-30 16:07:57','2025-11-30','2025-11-30 16:07:57'),
(24,77,'1697317513','2025-11-30 16:08:27','2025-11-30','2025-11-30 16:08:27'),
(25,65,'1613431433','2025-12-03 21:53:11','2025-12-03','2025-12-03 21:53:11'),
(26,66,'0037956354','2025-12-03 21:53:44','2025-12-03','2025-12-03 21:53:44');

/*Table structure for table `subjects` */

DROP TABLE IF EXISTS `subjects`;

CREATE TABLE `subjects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

/*Data for the table `subjects` */

/*Table structure for table `teachers` */

DROP TABLE IF EXISTS `teachers`;

CREATE TABLE `teachers` (
  `teacher_id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(50) NOT NULL,
  `middle_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`teacher_id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4;

/*Data for the table `teachers` */

insert  into `teachers`(`teacher_id`,`first_name`,`middle_name`,`last_name`,`username`,`password`,`status`,`created_at`,`updated_at`) values 
(2,'Mark Justine','Oxales','Gregorio','Wanz','$2y$10$4EVqscWdNd9u.W18p76a/evAkPugHUmKxZj39gQMbdLY0A.6dezeO','active','2025-10-30 21:54:32','2025-10-31 01:01:56'),
(3,'Benedict','Talisay','Boco','Benedict','$2y$10$nKzTUxDTsFrIpbPEufwsSetqBMnNx40kPz2ngFiPw69SMw/kArr1G','inactive','2025-10-31 01:59:24','2025-11-26 12:45:45'),
(4,'Emmanuel','Bayudan','Rodriguez','Emman','$2y$10$6l2z3gRfKdsYFlpASaOPuuVlrbDj.LxqNunx9bNYIWVLNCz.rCy26','active','2025-10-31 02:20:50','2025-11-17 00:01:56'),
(5,'Prince','Caculitan','Guimba','BounceDiday','$2y$10$zRtw16YQtbEOWjN74pVoQuWQZhvb9IR4kqnnPFxqj2UjRCnLKB3v6','active','2025-11-16 19:40:48','2025-11-16 19:40:48');

/*Table structure for table `topup_logs` */

DROP TABLE IF EXISTS `topup_logs`;

CREATE TABLE `topup_logs` (
  `log_id` int(11) NOT NULL AUTO_INCREMENT,
  `rfid_code` varchar(100) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `grade_level` varchar(50) DEFAULT NULL,
  `grade` varchar(20) DEFAULT NULL,
  `section` varchar(20) DEFAULT NULL,
  `student_ids` varchar(20) DEFAULT NULL,
  `student_image` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `topup_time` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`log_id`),
  KEY `idx_student_id` (`student_id`)
) ENGINE=InnoDB AUTO_INCREMENT=337 DEFAULT CHARSET=utf8;

/*Data for the table `topup_logs` */

insert  into `topup_logs`(`log_id`,`rfid_code`,`student_id`,`first_name`,`last_name`,`grade_level`,`grade`,`section`,`student_ids`,`student_image`,`amount`,`topup_time`) values 
(74,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-08-12 20:08:47'),
(75,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-08-12 20:10:30'),
(76,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-08-12 20:11:11'),
(78,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-17 23:28:17'),
(79,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-18 12:48:21'),
(80,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-18 13:18:23'),
(81,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-20 23:17:58'),
(82,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-20 23:36:05'),
(83,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-20 23:59:27'),
(84,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-21 00:05:45'),
(85,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-21 00:38:48'),
(86,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-21 01:18:14'),
(87,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-21 01:48:37'),
(88,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-21 02:28:17'),
(89,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-21 02:41:50'),
(90,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-21 03:35:40'),
(91,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-21 03:48:00'),
(92,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-21 05:02:23'),
(93,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-24 01:54:51'),
(94,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-24 02:09:53'),
(95,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-24 02:13:39'),
(96,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-24 02:15:16'),
(97,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-24 02:17:31'),
(98,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-24 02:22:51'),
(99,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-24 02:32:36'),
(100,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-30 20:23:07'),
(101,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-30 20:31:38'),
(102,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-10-30 20:57:58'),
(105,'1764426377',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-16 16:53:01'),
(109,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-16 16:53:23'),
(112,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-16 16:53:44'),
(116,'1764426377',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-16 16:54:23'),
(117,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-16 16:54:28'),
(119,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-16 16:54:47'),
(126,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-16 16:55:37'),
(127,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-16 16:55:41'),
(128,'1764426377',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-16 16:55:45'),
(211,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-19 15:20:01'),
(213,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-20 14:58:30'),
(215,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-20 15:04:15'),
(216,'1764426377',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-20 15:09:51'),
(217,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-20 15:13:59'),
(218,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-20 15:17:16'),
(220,'1764426377',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 01:12:55'),
(221,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 01:13:15'),
(222,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 01:13:33'),
(223,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 01:17:40'),
(224,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 01:17:45'),
(225,'1764426377',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 01:17:50'),
(226,'1764426377',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 01:18:10'),
(227,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 01:18:13'),
(228,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 01:18:16'),
(229,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 01:43:11'),
(230,'1764426377',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 01:43:17'),
(231,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 01:43:21'),
(232,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 01:43:35'),
(233,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 01:43:36'),
(234,'1764426377',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 01:43:37'),
(235,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 02:06:58'),
(236,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 02:07:03'),
(237,'1764426377',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 02:07:06'),
(238,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 02:11:42'),
(239,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 02:11:46'),
(240,'1764426377',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 02:11:50'),
(241,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 02:11:55'),
(242,'1764426377',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 02:11:59'),
(243,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 02:12:03'),
(244,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 02:12:17'),
(245,'1764426377',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 02:12:21'),
(246,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 02:12:25'),
(247,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 02:14:32'),
(248,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 02:14:36'),
(249,'1764426377',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 02:14:40'),
(250,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 02:16:36'),
(252,'1764426377',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 02:20:03'),
(253,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 02:20:07'),
(254,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 02:20:11'),
(255,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 02:20:24'),
(273,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 04:34:38'),
(274,'1764426377',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 04:34:42'),
(275,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 04:34:46'),
(276,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 04:35:55'),
(278,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-26 13:01:53'),
(291,'0110587745',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-28 18:24:58'),
(310,'0036465006',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-30 12:50:29'),
(311,'0036465006',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-30 12:50:57'),
(312,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-30 13:00:02'),
(313,'1062771486',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-30 15:25:45'),
(314,'1062771486',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-30 15:26:20'),
(315,'1062771486',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-30 15:31:27'),
(316,'1062771486',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-30 15:51:37'),
(317,'1062771486',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-30 15:52:42'),
(318,'1062771486',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-30 16:06:45'),
(319,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-30 16:08:50'),
(320,'1697317513',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-30 16:08:51'),
(321,'1062771486',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-11-30 16:24:36'),
(322,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-12-03 21:54:42'),
(323,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-12-03 21:55:10'),
(324,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-12-04 09:58:45'),
(325,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-12-04 09:59:05'),
(326,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-12-04 09:59:17'),
(327,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-12-04 09:59:19'),
(328,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-12-04 10:05:12'),
(329,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-12-04 10:05:16'),
(330,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-12-04 10:06:06'),
(331,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-12-04 10:06:09'),
(332,'1062771486',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-12-04 10:06:19'),
(333,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-12-04 10:06:19'),
(334,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-12-04 10:06:21'),
(335,'0037956354',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-12-04 10:06:44'),
(336,'1613431433',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0.00,'2025-12-04 10:06:45');

/*Table structure for table `topup_logs_archive` */

DROP TABLE IF EXISTS `topup_logs_archive`;

CREATE TABLE `topup_logs_archive` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `rfid_code` varchar(50) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `grade_level` varchar(50) DEFAULT NULL,
  `grade` varchar(20) DEFAULT NULL,
  `section` varchar(20) DEFAULT NULL,
  `student_ids` varchar(20) DEFAULT NULL,
  `student_image` varchar(255) DEFAULT NULL,
  `log_time` time NOT NULL,
  `log_date` date NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `graduation_year` year(4) DEFAULT NULL,
  `school_year` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_student_id` (`student_id`),
  KEY `idx_rfid_code` (`rfid_code`),
  KEY `idx_log_date` (`log_date`),
  KEY `idx_graduation_year` (`graduation_year`),
  KEY `idx_grade_level` (`grade_level`)
) ENGINE=InnoDB AUTO_INCREMENT=104 DEFAULT CHARSET=utf8mb4;

/*Data for the table `topup_logs_archive` */

insert  into `topup_logs_archive`(`id`,`rfid_code`,`student_id`,`first_name`,`last_name`,`grade_level`,`grade`,`section`,`student_ids`,`student_image`,`log_time`,`log_date`,`created_at`,`graduation_year`,`school_year`) values 
(12,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','23:17:58','2025-10-20','2025-11-28 01:38:34',2025,'2025'),
(13,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','23:36:05','2025-10-20','2025-11-28 01:38:34',2025,'2025'),
(14,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','23:59:27','2025-10-20','2025-11-28 01:38:34',2025,'2025'),
(15,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','00:05:45','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(16,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','00:38:48','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(17,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','01:18:14','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(18,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','01:48:37','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(19,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:28:17','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(20,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:41:50','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(21,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','03:35:40','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(22,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','03:48:00','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(23,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','05:02:23','2025-10-21','2025-11-28 01:38:34',2025,'2025'),
(24,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','01:54:51','2025-10-24','2025-11-28 01:38:34',2025,'2025'),
(25,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:09:53','2025-10-24','2025-11-28 01:38:34',2025,'2025'),
(26,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:13:39','2025-10-24','2025-11-28 01:38:34',2025,'2025'),
(27,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:15:16','2025-10-24','2025-11-28 01:38:34',2025,'2025'),
(28,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:17:31','2025-10-24','2025-11-28 01:38:34',2025,'2025'),
(29,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:22:51','2025-10-24','2025-11-28 01:38:34',2025,'2025'),
(30,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','02:32:36','2025-10-24','2025-11-28 01:38:34',2025,'2025'),
(31,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','20:23:07','2025-10-30','2025-11-28 01:38:34',2025,'2025'),
(32,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','20:31:38','2025-10-30','2025-11-28 01:38:34',2025,'2025'),
(33,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','20:57:58','2025-10-30','2025-11-28 01:38:34',2025,'2025'),
(34,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','15:20:01','2025-11-19','2025-11-28 01:38:34',2025,'2025'),
(35,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','14:58:30','2025-11-20','2025-11-28 01:38:34',2025,'2025'),
(36,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','15:04:15','2025-11-20','2025-11-28 01:38:34',2025,'2025'),
(37,'1613431433',65,'jennabie','sanjuan','Senior High School','Grade 12','Section I','7777 - HF','student_691ebfa2dde830.91720259.png','20:08:47','2025-08-12','2025-11-28 01:38:34',2025,'2025'),
(38,'1613431433',65,'jennabie','sanjuan','Senior High School','Grade 12','Section I','7777 - HF','student_691ebfa2dde830.91720259.png','20:10:30','2025-08-12','2025-11-28 01:38:34',2025,'2025'),
(39,'1613431433',65,'jennabie','sanjuan','Senior High School','Grade 12','Section I','7777 - HF','student_691ebfa2dde830.91720259.png','20:11:11','2025-08-12','2025-11-28 01:38:34',2025,'2025'),
(40,'1613431433',65,'jennabie','sanjuan','Senior High School','Grade 12','Section I','7777 - HF','student_691ebfa2dde830.91720259.png','23:28:17','2025-10-17','2025-11-28 01:38:34',2025,'2025'),
(41,'1613431433',65,'jennabie','sanjuan','Senior High School','Grade 12','Section I','7777 - HF','student_691ebfa2dde830.91720259.png','13:18:23','2025-10-18','2025-11-28 01:38:34',2025,'2025'),
(42,'1613431433',65,'jennabie','sanjuan','Senior High School','Grade 12','Section I','7777 - HF','student_691ebfa2dde830.91720259.png','16:53:23','2025-11-16','2025-11-28 01:38:34',2025,'2025'),
(43,'1613431433',65,'jennabie','sanjuan','Senior High School','Grade 12','Section I','7777 - HF','student_691ebfa2dde830.91720259.png','16:54:28','2025-11-16','2025-11-28 01:38:34',2025,'2025'),
(44,'1613431433',65,'jennabie','sanjuan','Senior High School','Grade 12','Section I','7777 - HF','student_691ebfa2dde830.91720259.png','16:55:41','2025-11-16','2025-11-28 01:38:34',2025,'2025'),
(45,'1613431433',65,'jennabie','sanjuan','Senior High School','Grade 12','Section I','7777 - HF','student_691ebfa2dde830.91720259.png','15:13:59','2025-11-20','2025-11-28 01:38:34',2025,'2025'),
(46,'1613431433',65,'jennabie','sanjuan','Senior High School','Grade 12','Section I','7777 - HF','student_691ebfa2dde830.91720259.png','01:13:15','2025-11-26','2025-11-28 01:38:34',2025,'2025'),
(47,'1613431433',65,'jennabie','sanjuan','Senior High School','Grade 12','Section I','7777 - HF','student_691ebfa2dde830.91720259.png','01:17:45','2025-11-26','2025-11-28 01:38:34',2025,'2025'),
(48,'1613431433',65,'jennabie','sanjuan','Senior High School','Grade 12','Section I','7777 - HF','student_691ebfa2dde830.91720259.png','01:18:13','2025-11-26','2025-11-28 01:38:34',2025,'2025'),
(49,'1613431433',65,'jennabie','sanjuan','Senior High School','Grade 12','Section I','7777 - HF','student_691ebfa2dde830.91720259.png','01:43:11','2025-11-26','2025-11-28 01:38:34',2025,'2025'),
(50,'1613431433',65,'jennabie','sanjuan','Senior High School','Grade 12','Section I','7777 - HF','student_691ebfa2dde830.91720259.png','01:43:35','2025-11-26','2025-11-28 01:38:34',2025,'2025'),
(51,'1613431433',65,'jennabie','sanjuan','Senior High School','Grade 12','Section I','7777 - HF','student_691ebfa2dde830.91720259.png','02:06:58','2025-11-26','2025-11-28 01:38:34',2025,'2025'),
(52,'1613431433',65,'jennabie','sanjuan','Senior High School','Grade 12','Section I','7777 - HF','student_691ebfa2dde830.91720259.png','02:11:46','2025-11-26','2025-11-28 01:38:34',2025,'2025'),
(53,'1613431433',65,'jennabie','sanjuan','Senior High School','Grade 12','Section I','7777 - HF','student_691ebfa2dde830.91720259.png','02:12:03','2025-11-26','2025-11-28 01:38:34',2025,'2025'),
(54,'1613431433',65,'jennabie','sanjuan','Senior High School','Grade 12','Section I','7777 - HF','student_691ebfa2dde830.91720259.png','02:12:25','2025-11-26','2025-11-28 01:38:34',2025,'2025'),
(55,'1613431433',65,'jennabie','sanjuan','Senior High School','Grade 12','Section I','7777 - HF','student_691ebfa2dde830.91720259.png','02:14:36','2025-11-26','2025-11-28 01:38:34',2025,'2025'),
(56,'1613431433',65,'jennabie','sanjuan','Senior High School','Grade 12','Section I','7777 - HF','student_691ebfa2dde830.91720259.png','02:20:11','2025-11-26','2025-11-28 01:38:34',2025,'2025'),
(57,'1613431433',65,'jennabie','sanjuan','Senior High School','Grade 12','Section I','7777 - HF','student_691ebfa2dde830.91720259.png','04:34:46','2025-11-26','2025-11-28 01:38:34',2025,'2025'),
(58,'1764426377',64,'ralphjames','tacorda','Senior High School','Grade 12','Section I','1111 - HF','student_691ebea33b1198.63390402.png','16:53:01','2025-11-16','2025-11-28 01:38:34',2025,'2025'),
(59,'1764426377',64,'ralphjames','tacorda','Senior High School','Grade 12','Section I','1111 - HF','student_691ebea33b1198.63390402.png','16:54:23','2025-11-16','2025-11-28 01:38:34',2025,'2025'),
(60,'1764426377',64,'ralphjames','tacorda','Senior High School','Grade 12','Section I','1111 - HF','student_691ebea33b1198.63390402.png','16:55:45','2025-11-16','2025-11-28 01:38:34',2025,'2025'),
(61,'1764426377',64,'ralphjames','tacorda','Senior High School','Grade 12','Section I','1111 - HF','student_691ebea33b1198.63390402.png','15:09:51','2025-11-20','2025-11-28 01:38:34',2025,'2025'),
(62,'1764426377',64,'ralphjames','tacorda','Senior High School','Grade 12','Section I','1111 - HF','student_691ebea33b1198.63390402.png','01:12:55','2025-11-26','2025-11-28 01:38:34',2025,'2025'),
(63,'1764426377',64,'ralphjames','tacorda','Senior High School','Grade 12','Section I','1111 - HF','student_691ebea33b1198.63390402.png','01:17:50','2025-11-26','2025-11-28 01:38:34',2025,'2025'),
(64,'1764426377',64,'ralphjames','tacorda','Senior High School','Grade 12','Section I','1111 - HF','student_691ebea33b1198.63390402.png','01:18:10','2025-11-26','2025-11-28 01:38:34',2025,'2025'),
(65,'1764426377',64,'ralphjames','tacorda','Senior High School','Grade 12','Section I','1111 - HF','student_691ebea33b1198.63390402.png','01:43:17','2025-11-26','2025-11-28 01:38:34',2025,'2025'),
(66,'1764426377',64,'ralphjames','tacorda','Senior High School','Grade 12','Section I','1111 - HF','student_691ebea33b1198.63390402.png','01:43:37','2025-11-26','2025-11-28 01:38:34',2025,'2025'),
(67,'1764426377',64,'ralphjames','tacorda','Senior High School','Grade 12','Section I','1111 - HF','student_691ebea33b1198.63390402.png','02:07:06','2025-11-26','2025-11-28 01:38:34',2025,'2025'),
(68,'1764426377',64,'ralphjames','tacorda','Senior High School','Grade 12','Section I','1111 - HF','student_691ebea33b1198.63390402.png','02:11:50','2025-11-26','2025-11-28 01:38:34',2025,'2025'),
(69,'1764426377',64,'ralphjames','tacorda','Senior High School','Grade 12','Section I','1111 - HF','student_691ebea33b1198.63390402.png','02:11:59','2025-11-26','2025-11-28 01:38:34',2025,'2025'),
(70,'1764426377',64,'ralphjames','tacorda','Senior High School','Grade 12','Section I','1111 - HF','student_691ebea33b1198.63390402.png','02:12:21','2025-11-26','2025-11-28 01:38:34',2025,'2025'),
(71,'1764426377',64,'ralphjames','tacorda','Senior High School','Grade 12','Section I','1111 - HF','student_691ebea33b1198.63390402.png','02:14:40','2025-11-26','2025-11-28 01:38:34',2025,'2025'),
(72,'1764426377',64,'ralphjames','tacorda','Senior High School','Grade 12','Section I','1111 - HF','student_691ebea33b1198.63390402.png','02:20:03','2025-11-26','2025-11-28 01:38:34',2025,'2025'),
(73,'1764426377',64,'ralphjames','tacorda','Senior High School','Grade 12','Section I','1111 - HF','student_691ebea33b1198.63390402.png','04:34:42','2025-11-26','2025-11-28 01:38:34',2025,'2025'),
(85,'0110587745',60,'Wanz','Gregorio','Senior High School','Grade 12','Section H','110 - HF','student_691d661e6f9ea5.49947771.png','18:24:58','2025-11-28','2025-11-29 12:12:18',2025,'2025'),
(98,'1062771486',80,'Benedict','Boco','Senior High School','Grade 12','Section G','99 - HF','student_692bf0f9111352.12980808.png','15:25:45','2025-11-30','2025-11-30 16:15:40',2025,'2025'),
(99,'1062771486',80,'Benedict','Boco','Senior High School','Grade 12','Section G','99 - HF','student_692bf0f9111352.12980808.png','15:26:20','2025-11-30','2025-11-30 16:15:40',2025,'2025'),
(100,'1062771486',80,'Benedict','Boco','Senior High School','Grade 12','Section G','99 - HF','student_692bf0f9111352.12980808.png','15:31:27','2025-11-30','2025-11-30 16:15:40',2025,'2025'),
(101,'1062771486',80,'Benedict','Boco','Senior High School','Grade 12','Section G','99 - HF','student_692bf0f9111352.12980808.png','15:51:37','2025-11-30','2025-11-30 16:15:40',2025,'2025'),
(102,'1062771486',80,'Benedict','Boco','Senior High School','Grade 12','Section G','99 - HF','student_692bf0f9111352.12980808.png','15:52:42','2025-11-30','2025-11-30 16:15:40',2025,'2025'),
(103,'1062771486',80,'Benedict','Boco','Senior High School','Grade 12','Section G','99 - HF','student_692bf0f9111352.12980808.png','16:06:45','2025-11-30','2025-11-30 16:15:40',2025,'2025');

/*Table structure for table `unauthorized_attempts` */

DROP TABLE IF EXISTS `unauthorized_attempts`;

CREATE TABLE `unauthorized_attempts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `rfid_code` varchar(50) NOT NULL,
  `attempt_time` datetime NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=99 DEFAULT CHARSET=utf8;

/*Data for the table `unauthorized_attempts` */

insert  into `unauthorized_attempts`(`id`,`rfid_code`,`attempt_time`,`reason`) values 
(1,'0037979131','2025-07-16 04:19:45','RFID not registered'),
(2,'1613431433','2025-07-16 04:20:54','RFID not registered'),
(3,'1764426377','2025-07-26 22:50:02','RFID not registered'),
(4,'1764426377','2025-07-26 22:50:22','RFID not registered'),
(5,'1764426377','2025-07-27 00:02:40','RFID not registered'),
(6,'1764426377','2025-07-27 00:03:40','RFID not registered'),
(7,'1613431433','2025-07-27 00:05:36','RFID not registered'),
(8,'1764426377','2025-07-27 00:21:56','RFID not registered'),
(9,'11111111111111111111111111111111111111111100379563','2025-08-12 21:00:13','RFID not registered'),
(10,'0037956354','2025-08-12 21:00:33','RFID not registered'),
(11,'0066524076','2025-10-30 20:27:03','RFID not registered'),
(12,'0695737187','2025-11-16 16:54:01','RFID not registered'),
(13,'0695737187','2025-11-16 16:54:40','RFID not registered'),
(14,'0695737187','2025-11-16 16:55:13','RFID not registered'),
(15,'0036536327','2025-11-16 16:58:07','RFID not registered'),
(16,'0037956354','2025-11-16 17:26:24','RFID not registered'),
(17,'1412104841','2025-11-16 17:26:29','RFID not registered'),
(18,'0037956354','2025-11-16 17:26:35','RFID not registered'),
(19,'1613431433','2025-11-16 17:26:39','RFID not registered'),
(20,'1764426377','2025-11-16 17:26:43','RFID not registered'),
(21,'0037924486','2025-11-16 17:26:47','RFID not registered'),
(22,'1697317513','2025-11-16 17:26:51','RFID not registered'),
(23,'1697317513','2025-11-16 17:26:56','RFID not registered'),
(24,'0037979131','2025-11-16 17:27:00','RFID not registered'),
(25,'0037979131','2025-11-16 17:27:10','RFID not registered'),
(26,'1697317513','2025-11-16 17:27:14','RFID not registered'),
(27,'1697317513','2025-11-16 17:27:19','RFID not registered'),
(28,'0037924486','2025-11-16 17:27:23','RFID not registered'),
(29,'1764426377','2025-11-16 17:27:28','RFID not registered'),
(30,'1613431433','2025-11-16 17:27:32','RFID not registered'),
(31,'0037956354','2025-11-16 17:27:36','RFID not registered'),
(32,'1412104841','2025-11-16 17:27:41','RFID not registered'),
(33,'14121048411412104841','2025-11-16 18:41:10','RFID not registered'),
(34,'0037956354','2025-11-19 14:16:22','RFID not registered'),
(35,'0037956354','2025-11-19 14:22:45','RFID not registered'),
(36,'0037956354','2025-11-19 14:25:51','RFID not registered'),
(37,'0037956354','2025-11-19 14:27:45','RFID not registered'),
(38,'0037956354','2025-11-19 14:27:56','RFID not registered'),
(39,'0695737187','2025-11-19 14:34:25','RFID not registered'),
(40,'1697317513','2025-11-26 01:11:03','RFID not registered'),
(41,'1412104841','2025-11-26 01:18:05','RFID not registered'),
(42,'176','2025-11-26 02:06:12','RFID not registered'),
(43,'442','2025-11-26 02:06:12','RFID not registered'),
(44,'637','2025-11-26 02:06:12','RFID not registered'),
(45,'716','2025-11-26 02:06:21','RFID not registered'),
(46,'134','2025-11-26 02:06:21','RFID not registered'),
(47,'314','2025-11-26 02:06:21','RFID not registered'),
(48,'330','2025-11-26 02:06:25','RFID not registered'),
(49,'956','2025-11-26 02:06:25','RFID not registered'),
(50,'037','2025-11-26 02:06:25','RFID not registered'),
(51,'354','2025-11-26 02:06:25','RFID not registered'),
(52,'343','2025-11-26 02:06:28','RFID not registered'),
(53,'161','2025-11-26 02:06:28','RFID not registered'),
(54,'143','2025-11-26 02:06:28','RFID not registered'),
(55,'1412104841','2025-11-26 02:27:17','RFID not registered'),
(56,'1412104841','2025-11-26 02:37:47','RFID not registered'),
(57,'1412104841','2025-11-26 02:42:47','Old RFID code (student RFID updated)'),
(58,'1412104841','2025-11-26 02:43:18','Old RFID code (student RFID updated)'),
(59,'1412104841','2025-11-26 02:50:44','Old RFID code (student RFID updated)'),
(60,'1412104841','2025-11-26 02:52:14','Old RFID code (student RFID updated)'),
(61,'1412104841','2025-11-26 03:02:17','Old RFID code (student RFID updated)'),
(62,'1412104841','2025-11-26 03:03:50','Old RFID code (student RFID updated)'),
(63,'1412104841','2025-11-26 03:18:17','RFID not registered'),
(64,'1412104841','2025-11-26 03:18:49','RFID not registered'),
(65,'0037979131','2025-11-26 03:20:53','RFID not registered'),
(66,'0036536327','2025-11-26 03:22:46','RFID not registered'),
(67,'0037924486','2025-11-26 03:22:50','RFID not registered'),
(68,'0036465006','2025-11-26 03:24:32','RFID not registered'),
(69,'1412104841','2025-11-26 03:24:37','RFID not registered'),
(70,'0036465006','2025-11-26 03:38:43','RFID not registered'),
(71,'1412104841','2025-11-26 03:39:12','RFID not registered'),
(72,'0037924486','2025-11-26 14:51:23','RFID not registered'),
(73,'0036465006','2025-11-26 15:12:27','RFID not registered'),
(74,'1412104841','2025-11-30 12:59:54','RFID not registered'),
(75,'0037979131','2025-11-30 13:00:21','RFID not registered'),
(76,'0037979131','2025-11-30 13:08:44','RFID not registered'),
(77,'1412104841','2025-11-30 13:14:48','RFID not registered'),
(78,'0037979131','2025-11-30 13:14:52','RFID not registered'),
(79,'0037979131','2025-11-30 14:25:33','RFID not registered'),
(80,'1412104841','2025-11-30 14:25:38','RFID not registered'),
(81,'1412104841','2025-11-30 14:30:09','RFID not registered'),
(82,'1412104841','2025-11-30 14:30:24','RFID not registered'),
(83,'1412104841','2025-11-30 14:35:21','RFID not registered'),
(84,'1412104841','2025-11-30 14:47:14','RFID not registered'),
(85,'1412104841','2025-11-30 15:18:37','RFID not registered'),
(86,'1062771486','2025-11-30 15:22:36','RFID not registered'),
(87,'1412104841','2025-11-30 15:26:17','RFID not registered'),
(88,'1412104841','2025-11-30 15:41:13','RFID not registered'),
(89,'1412104841','2025-11-30 16:06:44','RFID not registered'),
(90,'1412104841','2025-11-30 16:06:46','RFID not registered'),
(91,'0036536327','2025-12-03 21:53:23','RFID not registered'),
(92,'1697317513','2025-12-03 21:53:29','RFID not registered'),
(93,'0695737187','2025-12-03 21:53:35','RFID not registered'),
(94,'1697317513','2025-12-03 21:53:40','RFID not registered'),
(95,'1412104841','2025-12-04 09:58:36','RFID not registered'),
(96,'1412104841','2025-12-04 10:05:08','RFID not registered'),
(97,'1412104841','2025-12-04 10:05:50','RFID not registered'),
(98,'1412104841','2025-12-04 10:06:02','RFID not registered');

/*Table structure for table `unregistered_rfids` */

DROP TABLE IF EXISTS `unregistered_rfids`;

CREATE TABLE `unregistered_rfids` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `rfid_code` varchar(50) DEFAULT NULL,
  `tap_time` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

/*Data for the table `unregistered_rfids` */

/*Table structure for table `visitors` */

DROP TABLE IF EXISTS `visitors`;

CREATE TABLE `visitors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `visitor_name` varchar(100) NOT NULL,
  `rfid_code` varchar(50) NOT NULL,
  `purpose` varchar(255) DEFAULT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `registered_at` datetime NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  PRIMARY KEY (`id`),
  UNIQUE KEY `rfid_code` (`rfid_code`),
  KEY `idx_status` (`status`),
  KEY `idx_registered_at` (`registered_at`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

/*Data for the table `visitors` */

insert  into `visitors`(`id`,`visitor_name`,`rfid_code`,`purpose`,`contact_number`,`registered_at`,`status`) values 
(1,'Visitor 0037979131','0037979131','General Visit',NULL,'2025-11-30 14:24:46','active');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
