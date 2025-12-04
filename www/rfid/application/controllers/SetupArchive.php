<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SetupArchive extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library(['session']);
        $this->load->helper(['url']);
        
        // Check if admin is logged in
        if (!$this->session->userdata('staff_id')) {
            redirect('StaffLogin');
        }
    }

    /**
     * Setup archive system - runs SQL commands
     */
    public function index()
    {
        $results = [];
        $errors = [];
        
        try {
            // 1. Add status and graduation fields to students table
            if (!$this->db->field_exists('status', 'students')) {
                $this->db->query("ALTER TABLE `students` ADD COLUMN `status` ENUM('active', 'graduated', 'transferred', 'archived') DEFAULT 'active' AFTER `section`");
                $results[] = "✓ Added 'status' column to students table";
            } else {
                $results[] = "✓ 'status' column already exists";
            }
            
            if (!$this->db->field_exists('graduation_year', 'students')) {
                $this->db->query("ALTER TABLE `students` ADD COLUMN `graduation_year` YEAR NULL AFTER `status`");
                $results[] = "✓ Added 'graduation_year' column to students table";
            } else {
                $results[] = "✓ 'graduation_year' column already exists";
            }
            
            if (!$this->db->field_exists('graduation_date', 'students')) {
                $this->db->query("ALTER TABLE `students` ADD COLUMN `graduation_date` DATE NULL AFTER `graduation_year`");
                $results[] = "✓ Added 'graduation_date' column to students table";
            } else {
                $results[] = "✓ 'graduation_date' column already exists";
            }
            
            if (!$this->db->field_exists('archived_at', 'students')) {
                $this->db->query("ALTER TABLE `students` ADD COLUMN `archived_at` DATETIME NULL AFTER `graduation_date`");
                $results[] = "✓ Added 'archived_at' column to students table";
            } else {
                $results[] = "✓ 'archived_at' column already exists";
            }
            
            // Add indexes
            try {
                $this->db->query("ALTER TABLE `students` ADD INDEX `idx_status` (`status`)");
                $results[] = "✓ Added index on status column";
            } catch (Exception $e) {
                if (strpos($e->getMessage(), 'Duplicate key name') === false) {
                    $errors[] = "Index idx_status: " . $e->getMessage();
                }
            }
            
            try {
                $this->db->query("ALTER TABLE `students` ADD INDEX `idx_graduation_year` (`graduation_year`)");
                $results[] = "✓ Added index on graduation_year column";
            } catch (Exception $e) {
                if (strpos($e->getMessage(), 'Duplicate key name') === false) {
                    $errors[] = "Index idx_graduation_year: " . $e->getMessage();
                }
            }
            
            // 2. Create archive tables
            if (!$this->db->table_exists('topup_logs_archive')) {
                $this->db->query("CREATE TABLE `topup_logs_archive` (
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
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                $results[] = "✓ Created topup_logs_archive table";
            } else {
                $results[] = "✓ topup_logs_archive table already exists";
            }
            
            if (!$this->db->table_exists('exit_logs_archive')) {
                $this->db->query("CREATE TABLE `exit_logs_archive` (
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
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                $results[] = "✓ Created exit_logs_archive table";
            } else {
                $results[] = "✓ exit_logs_archive table already exists";
            }
            
            if (!$this->db->table_exists('log_archives')) {
                $this->db->query("CREATE TABLE `log_archives` (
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
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                $results[] = "✓ Created log_archives table";
            } else {
                $results[] = "✓ log_archives table already exists";
            }
            
            // Set all existing students to active if status is null
            $this->db->query("UPDATE `students` SET `status` = 'active' WHERE `status` IS NULL");
            $results[] = "✓ Set all existing students to 'active' status";
            
        } catch (Exception $e) {
            $errors[] = "Error: " . $e->getMessage();
        }
        
        $data['results'] = $results;
        $data['errors'] = $errors;
        $data['success'] = empty($errors);
        
        $this->load->view('setuparchive/index', $data);
    }
}


