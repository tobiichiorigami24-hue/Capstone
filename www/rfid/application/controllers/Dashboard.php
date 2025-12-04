<?php

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Topup_model'); // ✅ Correct model name
        $this->load->model('Exit_model'); // ✅ Add Exit model
        $this->load->model('SMS_model'); // ✅ Add SMS model for notification stats
        $this->load->model('Visitor_model'); // ✅ Add Visitor model
        $this->load->database();
        date_default_timezone_set('Asia/Manila');
    }

    public function index()
    {
        $this->load->view('dashboard/index');
    }

    public function logout()
    {
        // Set success message before destroying session
        $this->session->set_flashdata('logout_success', 'You have been logged out successfully.');
        
        // Clear all session data for staff/admin
        $this->session->unset_userdata('staff_id');
        $this->session->unset_userdata('user_type');
        $this->session->unset_userdata('username');
        
        // Destroy the session completely
        $this->session->sess_destroy();
        
        // Redirect to login page
        redirect('StaffLogin');
    }

    public function add() {}
    public function update() {}
    public function delete() {}
    
    /**
     * Ensure visitors table exists, create if it doesn't
     */
    private function ensure_visitors_table()
    {
        try {
            // Check if table exists (with error handling)
            $table_exists = false;
            try {
                $table_exists = $this->db->table_exists('visitors');
            } catch (Exception $e) {
                // If table_exists fails, assume table doesn't exist and try to create it
                $table_exists = false;
            }
            
            if (!$table_exists) {
                $sql = "CREATE TABLE IF NOT EXISTS `visitors` (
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
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
                
                $result = $this->db->query($sql);
                if ($result === false) {
                    $error = $this->db->error();
                    $error_msg = isset($error['message']) && !empty($error['message']) ? $error['message'] : 'Unknown database error';
                    throw new Exception('Failed to create visitors table: ' . $error_msg);
                }
            }
            return true;
        } catch (Exception $e) {
            log_message('error', 'ensure_visitors_table error: ' . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Register a new visitor via AJAX
     */
    public function register_visitor()
    {
        // Set JSON header
        $this->output->set_content_type('application/json');
        
        // Initialize response
        $response = ['success' => false, 'error' => ''];
        
        try {
            // Ensure models are loaded first
            if (!isset($this->Visitor_model) || !is_object($this->Visitor_model)) {
                $this->load->model('Visitor_model');
            }
            if (!isset($this->Student_model) || !is_object($this->Student_model)) {
                $this->load->model('Student_model');
            }
            
            // Ensure visitors table exists (after models are loaded)
            try {
                $this->ensure_visitors_table();
            } catch (Exception $e) {
                throw new Exception('Failed to setup visitors table: ' . $e->getMessage());
            }
            
            // Get input data - try JSON first, then POST
            $visitor_name = '';
            $visitor_rfid = '';
            $visitor_purpose = '';
            $visitor_contact = '';
            
            $raw_input = file_get_contents('php://input');
            if (!empty($raw_input)) {
                $json_data = json_decode($raw_input, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($json_data)) {
                    $visitor_name = isset($json_data['visitor_name']) ? trim($json_data['visitor_name']) : '';
                    $visitor_rfid = isset($json_data['visitor_rfid']) ? trim($json_data['visitor_rfid']) : '';
                    $visitor_purpose = isset($json_data['visitor_purpose']) ? trim($json_data['visitor_purpose']) : '';
                    $visitor_contact = isset($json_data['visitor_contact']) ? trim($json_data['visitor_contact']) : '';
                }
            }
            
            // Fallback to POST if no JSON data
            if (empty($visitor_rfid)) {
                $visitor_name = $this->input->post('visitor_name') ? trim($this->input->post('visitor_name')) : '';
                $visitor_rfid = $this->input->post('visitor_rfid') ? trim($this->input->post('visitor_rfid')) : '';
                $visitor_purpose = $this->input->post('visitor_purpose') ? trim($this->input->post('visitor_purpose')) : '';
                $visitor_contact = $this->input->post('visitor_contact') ? trim($this->input->post('visitor_contact')) : '';
            }
            
            // Validate RFID code is provided
            if (empty($visitor_rfid)) {
                $response['error'] = 'RFID code is required.';
                $this->output->set_output(json_encode($response));
                return;
            }
            
            // Validate RFID code format (numbers only)
            if (!ctype_digit($visitor_rfid)) {
                $response['error'] = 'RFID code must contain numbers only.';
                $this->output->set_output(json_encode($response));
                return;
            }
            
            // Check if RFID exists in visitors
            try {
                if ($this->Visitor_model->is_rfid_exists($visitor_rfid)) {
                    $response['error'] = 'This RFID code is already registered for a visitor. Please use a different RFID code.';
                    $this->output->set_output(json_encode($response));
                    return;
                }
            } catch (Exception $e) {
                throw new Exception('Error checking visitor RFID: ' . $e->getMessage());
            }
            
            // Check if RFID exists in students
            try {
                $existing_student = $this->Student_model->get_by_rfid($visitor_rfid);
                if ($existing_student) {
                    $response['error'] = 'This RFID code is already registered for a student. Please use a different RFID code.';
                    $this->output->set_output(json_encode($response));
                    return;
                }
            } catch (Exception $e) {
                throw new Exception('Error checking student RFID: ' . $e->getMessage());
            }
            
            // Prepare visitor data
            $visitor_data = [
                'visitor_name' => !empty($visitor_name) ? $visitor_name : ('Visitor ' . $visitor_rfid),
                'rfid_code' => $visitor_rfid,
                'purpose' => !empty($visitor_purpose) ? $visitor_purpose : null,
                'contact_number' => !empty($visitor_contact) ? $visitor_contact : null,
                'registered_at' => date('Y-m-d H:i:s'),
                'status' => 'active'
            ];
            
            // Insert visitor
            try {
                $insert_result = $this->Visitor_model->insert_visitor($visitor_data);
                
                if ($insert_result) {
                    $response['success'] = true;
                    $response['message'] = 'Visitor registered successfully!';
                } else {
                    // Get database error details
                    $db_error = $this->db->error();
                    $error_msg = 'Failed to register visitor.';
                    if (!empty($db_error['message']) && $db_error['message'] !== '') {
                        $error_msg .= ' Error: ' . $db_error['message'];
                    }
                    $response['error'] = $error_msg;
                }
            } catch (Exception $e) {
                throw new Exception('Error inserting visitor: ' . $e->getMessage());
            }
            
        } catch (Exception $e) {
            $response['error'] = 'An error occurred: ' . $e->getMessage();
            log_message('error', 'Register visitor exception: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
        } catch (Error $e) {
            $response['error'] = 'Fatal error: ' . $e->getMessage();
            log_message('error', 'Register visitor fatal error: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
        }
        
        // Output JSON response
        $this->output->set_output(json_encode($response));
    }

    /**
     * Register a visitor with RFID code only (simplified version)
     */
    public function register_visitor_rfid()
    {
        // Set JSON header
        $this->output->set_content_type('application/json');
        
        // Initialize response
        $response = ['success' => false, 'error' => ''];
        
        try {
            // Ensure models are loaded first
            if (!isset($this->Visitor_model) || !is_object($this->Visitor_model)) {
                $this->load->model('Visitor_model');
            }
            if (!isset($this->Student_model) || !is_object($this->Student_model)) {
                $this->load->model('Student_model');
            }
            
            // Ensure visitors table exists (after models are loaded)
            try {
                $this->ensure_visitors_table();
            } catch (Exception $e) {
                throw new Exception('Failed to setup visitors table: ' . $e->getMessage());
            }
            
            // Get RFID from JSON body
            $raw_input = file_get_contents('php://input');
            $visitor_rfid = '';
            
            if (!empty($raw_input)) {
                $json_input = json_decode($raw_input, true);
                if (json_last_error() === JSON_ERROR_NONE && isset($json_input['visitor_rfid'])) {
                    $visitor_rfid = trim($json_input['visitor_rfid']);
                }
            }
            
            // Fallback to POST
            if (empty($visitor_rfid)) {
                $visitor_rfid = trim($this->input->post('visitor_rfid'));
            }
            
            // Clean RFID code (remove whitespace)
            $visitor_rfid = preg_replace('/\s+/', '', $visitor_rfid);
            
            // Validate RFID code
            if (empty($visitor_rfid)) {
                $response['error'] = 'RFID code is required.';
                $this->output->set_output(json_encode($response));
                return;
            }
            
            // Validate numbers only
            if (!ctype_digit($visitor_rfid)) {
                $response['error'] = 'RFID code must contain numbers only.';
                $this->output->set_output(json_encode($response));
                return;
            }
            
            // Check if RFID exists in visitors
            try {
                if ($this->Visitor_model->is_rfid_exists($visitor_rfid)) {
                    $response['error'] = 'This RFID code is already registered for a visitor.';
                    $this->output->set_output(json_encode($response));
                    return;
                }
            } catch (Exception $e) {
                throw new Exception('Error checking visitor RFID: ' . $e->getMessage());
            }
            
            // Check if RFID exists in students
            try {
                $existing_student = $this->Student_model->get_by_rfid($visitor_rfid);
                if ($existing_student) {
                    $response['error'] = 'This RFID code is already registered for a student.';
                    $this->output->set_output(json_encode($response));
                    return;
                }
            } catch (Exception $e) {
                throw new Exception('Error checking student RFID: ' . $e->getMessage());
            }
            
            // Prepare data
            $visitor_data = [
                'visitor_name' => 'Visitor ' . $visitor_rfid,
                'rfid_code' => $visitor_rfid,
                'purpose' => 'General Visit',
                'contact_number' => null,
                'registered_at' => date('Y-m-d H:i:s'),
                'status' => 'active'
            ];
            
            // Insert
            try {
                $result = $this->Visitor_model->insert_visitor($visitor_data);
                
                if ($result) {
                    $response['success'] = true;
                    $response['message'] = 'Visitor RFID registered successfully!';
                } else {
                    $db_error = $this->db->error();
                    $error_msg = 'Failed to register visitor RFID.';
                    if (!empty($db_error['message']) && $db_error['message'] !== '') {
                        $error_msg .= ' Error: ' . $db_error['message'];
                    }
                    $response['error'] = $error_msg;
                }
            } catch (Exception $e) {
                throw new Exception('Error inserting visitor: ' . $e->getMessage());
            }
            
        } catch (Exception $e) {
            $response['error'] = 'An error occurred: ' . $e->getMessage();
            log_message('error', 'Register visitor RFID exception: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
        } catch (Error $e) {
            $response['error'] = 'Fatal error: ' . $e->getMessage();
            log_message('error', 'Register visitor RFID fatal error: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
        }
        
        // Output JSON response
        $this->output->set_output(json_encode($response));
    }

    // ✅ Get recent scans for live dashboard (both entry and exit)
    public function get_recent_scans()
    {
        header('Content-Type: application/json');
        $today = date('Y-m-d');
        
        // Get recent entry scans
        $entry_scans = $this->Topup_model->get_recent_scans(10);
        if (!$entry_scans) $entry_scans = [];
        foreach($entry_scans as $scan) {
            $scan->log_time = $scan->topup_time;
            
            // Determine if it's entry or re-entry based on time and SMS logs
            $student_id = $scan->student_id;
            $scan_time = strtotime($scan->log_time);
            $scan_date = date('Y-m-d', $scan_time);
            
            // Get grade level time settings
            $grade_level = $scan->grade_level ?? '';
            $grade_level_normalized = strtolower(str_replace(' ', '_', $grade_level));
            $time_out_key = 'time_out_' . $grade_level_normalized;
            $time_out_setting = $this->db->where('setting_key', $time_out_key)->get('sms_settings')->row();
            $time_out = $time_out_setting ? $time_out_setting->setting_value : '15:00';
            $time_out_seconds = strtotime($time_out);
            $scan_time_seconds = strtotime(date('H:i:s', $scan_time));
            
            // Check if scan is before or after time out
            if ($scan_time_seconds < $time_out_seconds) {
                // Before time out = Entry
                $scan->action = 'entry';
            } else {
                // After time out - check SMS logs to determine if exit or re-entry
                $time_out_datetime = $scan_date . ' ' . $time_out . ':00';
                $sms_after_timeout = $this->db->where('student_id', $student_id)
                                              ->where('DATE(sent_at)', $scan_date)
                                              ->where('sent_at >=', $time_out_datetime)
                                              ->where('sent_at <=', $scan->log_time)
                                              ->where('success', 1)
                                              ->count_all_results('sms_logs');
                
                // Odd count (1, 3, 5...) = Exit, Even count (2, 4, 6...) = Re-entry
                // But for entry scans, we need to check if this would be exit or re-entry
                // Count SMS sent before this scan time
                $sms_before_scan = $this->db->where('student_id', $student_id)
                                            ->where('DATE(sent_at)', $scan_date)
                                            ->where('sent_at >=', $time_out_datetime)
                                            ->where('sent_at <', $scan->log_time)
                                            ->where('success', 1)
                                            ->count_all_results('sms_logs');
                
                if ($sms_before_scan % 2 == 0) {
                    // This would trigger an exit SMS = Exit action
                    $scan->action = 'exit';
                } else {
                    // This would trigger a re-entry SMS = Re-entry action
                    $scan->action = 're-entry';
                }
            }
        }
        
        // Get recent exit scans
        $exit_scans = [];
        try {
            // Check if exit_logs table exists first
            $table_exists = $this->db->table_exists('exit_logs');
            if ($table_exists) {
                $exit_scans = $this->Exit_model->get_recent_scans(10);
                if (!$exit_scans) $exit_scans = [];
                foreach($exit_scans as $scan) {
                    $scan->log_time = $scan->exit_time;
                    $scan->action = 'exit';
                }
            }
        } catch (Exception $e) {
            // If exit_logs table doesn't exist, just use empty array
            $exit_scans = [];
        }
        
        // Combine and sort by time
        $all_scans = array_merge($entry_scans, $exit_scans);
        usort($all_scans, function($a, $b) {
            return strtotime($b->log_time) - strtotime($a->log_time);
        });
        
        // Return top 10 most recent
        $recent_scans = array_slice($all_scans, 0, 10);
        echo json_encode($recent_scans);
    }

    // ✅ Get summary statistics for dashboard cards
    public function get_summary_stats()
    {
        header('Content-Type: application/json');
        
        $today = date('Y-m-d');
        
        // Get students logged today
        $students_logged = 0;
        try {
            $query = $this->db->query("SELECT COUNT(DISTINCT student_id) AS total FROM students_logged WHERE log_date = '" . $today . "'");
            $students_logged = $query->row()->total;
        } catch (Exception $e) {
            $students_logged = 0;
        }
        
        $students_exited = 0;
        try {
            // Check if students_logged_out table exists first
            if ($this->db->table_exists('students_logged_out')) {
                $query_exits = $this->db->query("SELECT COUNT(DISTINCT student_id) AS total FROM students_logged_out WHERE log_date = '" . $today . "'");
                $students_exited = $query_exits->row()->total;
            }
        } catch (Exception $e) {
            // If students_logged_out table doesn't exist, use 0
            $students_exited = 0;
        }
        
        $unauth_attempts = 0;
        try {
            $unauth_attempts = $this->db->where('DATE(attempt_time)', $today)->count_all_results('unauthorized_attempts');
        } catch (Exception $e) {
            $unauth_attempts = 0;
        }

        // Recent scans (both entry and exit)
        $recent_scans = [];
        try {
            $entry_scans = $this->Topup_model->get_recent_scans(5);
            if (!$entry_scans) $entry_scans = [];
            foreach($entry_scans as $scan) {
                $scan->log_type = 'entry';
                $scan->log_time = $scan->topup_time;
            }
            
            $exit_scans = [];
            try {
                // Check if exit_logs table exists first
                $table_exists = $this->db->table_exists('exit_logs');
                if ($table_exists) {
                    $exit_scans = $this->Exit_model->get_recent_scans(5);
                    if (!$exit_scans) $exit_scans = [];
                    foreach($exit_scans as $scan) {
                        $scan->log_type = 'exit';
                        $scan->log_time = $scan->exit_time;
                    }
                }
            } catch (Exception $e) {
                // If exit_logs table doesn't exist, just use empty array
                $exit_scans = [];
            }
            
            $all_scans = array_merge($entry_scans, $exit_scans);
            usort($all_scans, function($a, $b) {
                return strtotime($b->log_time) - strtotime($a->log_time);
            });
            
            $recent_scans = array_slice($all_scans, 0, 5);
        } catch (Exception $e) {
            $recent_scans = [];
        }

        // Get SMS notification statistics
        $sms_stats = [
            'today' => 0,
            'month' => 0,
            'failed_today' => 0
        ];
        try {
            if ($this->db->table_exists('sms_logs')) {
                $sms_stats = $this->SMS_model->get_sms_stats();
            }
        } catch (Exception $e) {
            // If SMS logs table doesn't exist or error occurs, use default values
            $sms_stats = [
                'today' => 0,
                'month' => 0,
                'failed_today' => 0
            ];
        }

        // Calculate unique students who tapped today (distinct students from topup_logs)
        $unique_students_tapped = 0;
        try {
            // Get distinct student IDs from topup_logs by joining with students table
            $query = $this->db->select('COUNT(DISTINCT students.student_id) AS total')
                             ->from('topup_logs')
                             ->join('students', 'topup_logs.rfid_code = students.rfid_code', 'left')
                             ->where('DATE(topup_logs.topup_time)', $today)
                             ->where('students.student_id IS NOT NULL')
                             ->get();
            $unique_students_tapped = $query->row() ? $query->row()->total : 0;
        } catch (Exception $e) {
            $unique_students_tapped = 0;
        }
        
        echo json_encode([
            'students_logged' => $students_logged, // Keep for backward compatibility
            'students_exited' => $students_exited, // Keep for backward compatibility
            'total_scans' => $unique_students_tapped, // Unique students tapped today
            'unique_students_tapped' => $unique_students_tapped, // Unique students tapped today
            'unauth_attempts' => $unauth_attempts,
            'latest_scan_time' => $latest_scan_time,
            'recent_scans' => $recent_scans,
            'sms_stats' => $sms_stats,
            'timestamp' => $current_time
        ]);
    }

    // ✅ Real-time updates endpoint
    public function get_realtime_updates()
    {
        header('Content-Type: application/json');
        $today = date('Y-m-d');
        $current_time = date('Y-m-d H:i:s');

        // Get summary
        $students_logged = 0;
        try {
            $query = $this->db->query("SELECT COUNT(DISTINCT student_id) AS total FROM students_logged WHERE log_date = '" . $today . "'");
            $students_logged = $query->row()->total;
        } catch (Exception $e) {
            $students_logged = 0;
        }
        
        $students_exited = 0;
        try {
            // Check if students_logged_out table exists first
            if ($this->db->table_exists('students_logged_out')) {
                $query_exits = $this->db->query("SELECT COUNT(DISTINCT student_id) AS total FROM students_logged_out WHERE log_date = '" . $today . "'");
                $students_exited = $query_exits->row()->total;
            }
        } catch (Exception $e) {
            // If students_logged_out table doesn't exist, use 0
            $students_exited = 0;
        }
        
        $unauth_attempts = 0;
        try {
            $unauth_attempts = $this->db->where('DATE(attempt_time)', $today)->count_all_results('unauthorized_attempts');
        } catch (Exception $e) {
            $unauth_attempts = 0;
        }

        // Latest scan
        $latest_scan_time = null;
        try {
            $latest_scan = $this->db->select('MAX(topup_time) as latest_time')->from('topup_logs')->get()->row();
            $latest_scan_time = $latest_scan ? $latest_scan->latest_time : null;
        } catch (Exception $e) {
            $latest_scan_time = null;
        }

        // Recent scans (both entry and exit)
        $recent_scans = [];
        try {
            $entry_scans = $this->Topup_model->get_recent_scans(5);
            if (!$entry_scans) $entry_scans = [];
            foreach($entry_scans as $scan) {
                $scan->log_type = 'entry';
                $scan->log_time = $scan->topup_time;
            }
            
            $exit_scans = [];
            try {
                // Check if exit_logs table exists first
                $table_exists = $this->db->table_exists('exit_logs');
                if ($table_exists) {
                    $exit_scans = $this->Exit_model->get_recent_scans(5);
                    if (!$exit_scans) $exit_scans = [];
                    foreach($exit_scans as $scan) {
                        $scan->log_type = 'exit';
                        $scan->log_time = $scan->exit_time;
                    }
                }
            } catch (Exception $e) {
                // If exit_logs table doesn't exist, just use empty array
                $exit_scans = [];
            }
            
            $all_scans = array_merge($entry_scans, $exit_scans);
            usort($all_scans, function($a, $b) {
                return strtotime($b->log_time) - strtotime($a->log_time);
            });
            
            $recent_scans = array_slice($all_scans, 0, 5);
        } catch (Exception $e) {
            $recent_scans = [];
        }

        // Get SMS notification statistics
        $sms_stats = [
            'today' => 0,
            'month' => 0,
            'failed_today' => 0
        ];
        try {
            if ($this->db->table_exists('sms_logs')) {
                $sms_stats = $this->SMS_model->get_sms_stats();
            }
        } catch (Exception $e) {
            // If SMS logs table doesn't exist or error occurs, use default values
            $sms_stats = [
                'today' => 0,
                'month' => 0,
                'failed_today' => 0
            ];
        }

        // Calculate unique students who tapped today (distinct students from topup_logs)
        $unique_students_tapped = 0;
        try {
            // Get distinct student IDs from topup_logs by joining with students table
            $query = $this->db->select('COUNT(DISTINCT students.student_id) AS total')
                             ->from('topup_logs')
                             ->join('students', 'topup_logs.rfid_code = students.rfid_code', 'left')
                             ->where('DATE(topup_logs.topup_time)', $today)
                             ->where('students.student_id IS NOT NULL')
                             ->get();
            $unique_students_tapped = $query->row() ? $query->row()->total : 0;
        } catch (Exception $e) {
            $unique_students_tapped = 0;
        }
        
        echo json_encode([
            'students_logged' => $students_logged, // Keep for backward compatibility
            'students_exited' => $students_exited, // Keep for backward compatibility
            'total_scans' => $unique_students_tapped, // Unique students tapped today
            'unique_students_tapped' => $unique_students_tapped, // Unique students tapped today
            'unauth_attempts' => $unauth_attempts,
            'latest_scan_time' => $latest_scan_time,
            'recent_scans' => $recent_scans,
            'sms_stats' => $sms_stats,
            'timestamp' => $current_time
        ]);
    }

    // ✅ Checks if new entries exist (AJAX auto-refresh)
    public function check_new_entries()
    {
        
    }
}
