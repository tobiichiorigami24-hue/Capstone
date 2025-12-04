<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SMS extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('SMS_model');
        $this->load->model('Student_model');
        $this->load->database();
        $this->load->helper('url');
        
        // Check if staff is logged in
        if (!$this->session->userdata('staff_id')) {
            redirect('StaffLogin');
        }
    }

    /**
     * SMS Dashboard
     */
    public function index() {
        $data['sms_stats'] = $this->SMS_model->get_sms_stats();
        $data['recent_logs'] = $this->SMS_model->get_sms_logs(null, 10);
        $data['students'] = $this->Student_model->get_all_students();
        
        $this->load->view('sms/index', $data);
    }

    /**
     * Test automatic SMS from RFID tap (for debugging)
     */
    public function test_rfid_sms() {
        header('Content-Type: application/json');
        
        // Get a test student with guardian contact
        $student = $this->db->where('guardian_contact IS NOT NULL')
                           ->where("guardian_contact != ''")
                           ->get('students')
                           ->row();
        
        if (!$student) {
            echo json_encode([
                'success' => false,
                'error' => 'No student found with guardian contact number'
            ]);
            return;
        }
        
        // Load SMS helper
        $this->load->library('Sms_helper');
        
        // Test entry notification
        $log_time = date('Y-m-d H:i:s');
        $result = $this->sms_helper->sendEntryNotification($student, $log_time);
        
        echo json_encode([
            'success' => $result['success'],
            'student_id' => $student->student_id,
            'student_name' => $student->first_name . ' ' . $student->last_name,
            'guardian_contact' => $student->guardian_contact,
            'result' => $result,
            'message' => $result['success'] ? 'SMS sent successfully!' : ($result['error'] ?? 'Unknown error')
        ]);
    }

    /**
     * Send manual SMS notification
     */
    public function send_manual() {
        if ($this->input->post()) {
            $phone_number = $this->input->post('phone_number');
            $message = $this->input->post('message');
            $student_id = $this->input->post('student_id');
            $message_type = $this->input->post('message_type');
            
            // Validate required fields
            if (empty($phone_number) || empty($message)) {
                $this->session->set_flashdata('error', 'Phone number and message are required');
                redirect('SMS/send_manual');
                return;
            }
            
            // Use SMS Gateway to send SMS (settings are loaded in the model)
            $result = $this->SMS_model->send_sms_via_gateway($phone_number, $message, $student_id);
            
            if ($result['success']) {
                $this->session->set_flashdata('success', 'SMS sent successfully! Message ID: ' . ($result['message_id'] ?? 'N/A'));
            } else {
                $this->session->set_flashdata('error', 'SMS failed: ' . ($result['error'] ?? 'Unknown error'));
            }
            
            redirect('SMS/send_manual');
        }
        
        $data['students'] = $this->Student_model->get_all_students();
        
        // Get unique filter options
        $data['grade_levels'] = $this->db->distinct()->select('grade_level')->where('grade_level IS NOT NULL')->where("grade_level != ''")->order_by('grade_level')->get('students')->result();
        $data['grades'] = $this->db->distinct()->select('grade')->where('grade IS NOT NULL')->where("grade != ''")->order_by('grade')->get('students')->result();
        $data['sections'] = $this->db->distinct()->select('section')->where('section IS NOT NULL')->where("section != ''")->order_by('section')->get('students')->result();
        
        $this->load->view('sms/send_manual', $data);
    }

    /**
     * Send manual SMS via AJAX (optimized)
     */
    public function send_manual_ajax() {
        $phone_number = $this->input->post('phone_number');
        $message = $this->input->post('message');
        $student_id = $this->input->post('student_id');
        
        // Validate required fields
        if (empty($phone_number) || empty($message)) {
            $this->output->set_content_type('application/json');
            echo json_encode([
                'success' => false,
                'error' => 'Phone number and message are required'
            ]);
            return;
        }
        
        // Use SMS Gateway to send SMS
        $result = $this->SMS_model->send_sms_via_gateway($phone_number, $message, $student_id);
        
        $this->output->set_content_type('application/json');
        if ($result['success']) {
            echo json_encode([
                'success' => true,
                'message' => 'SMS sent successfully! Message ID: ' . ($result['message_id'] ?? 'N/A'),
                'message_id' => $result['message_id'] ?? null
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'error' => $result['error'] ?? 'Unknown error'
            ]);
        }
    }

    /**
     * Send bulk SMS via AJAX (optimized)
     */
    public function send_bulk_manual_ajax() {
        $student_ids = $this->input->post('student_ids');
        $additional_phones = $this->input->post('additional_phones');
        $message = $this->input->post('bulk_message');
        
        if (empty($message)) {
            $this->output->set_content_type('application/json');
            echo json_encode([
                'success' => false,
                'error' => 'Message is required'
            ]);
            return;
        }
        
        $phone_numbers = [];
        
        // Load SMS Gateway library for phone formatting
        $this->load->library('SmsGateway');
        
        // Get gateway settings
        $settings = $this->get_sms_settings();
        $gateway_url = $settings['gateway_url'] ?? 'http://192.168.100.47:8080';
        $gateway_api_key = $settings['gateway_api_key'] ?? 'EKW1a8jLPnOBYlgtusspMwLFpfpSR2qk';
        
        $gateway = new SmsGateway($gateway_url, $gateway_api_key);
        
        // Get phone numbers from selected students
        if (!empty($student_ids) && is_array($student_ids)) {
            foreach ($student_ids as $student_id) {
                $student = $this->db->where('student_id', $student_id)->get('students')->row();
                if ($student && !empty($student->guardian_contact)) {
                    $phone_numbers[] = $gateway->formatPhoneNumber($student->guardian_contact);
                }
            }
        }
        
        // Get additional phone numbers from textarea
        if (!empty($additional_phones)) {
            $lines = explode("\n", $additional_phones);
            foreach ($lines as $line) {
                $line = trim($line);
                if (!empty($line)) {
                    $phone_numbers[] = $gateway->formatPhoneNumber($line);
                }
            }
        }
        
        // Remove duplicates
        $phone_numbers = array_unique($phone_numbers);
        
        if (empty($phone_numbers)) {
            $this->output->set_content_type('application/json');
            echo json_encode([
                'success' => false,
                'error' => 'No valid phone numbers found'
            ]);
            return;
        }
        
        // Prepare filter criteria for logging
        $filter_criteria = [
            'grade_level' => $this->input->post('filter_grade_level') ?: null,
            'grade' => $this->input->post('filter_grade') ?: null,
            'section' => $this->input->post('filter_section') ?: null,
            'status' => $this->input->post('filter_status') ?: null,
            'additional_phones' => !empty($additional_phones) ? explode("\n", $additional_phones) : []
        ];
        
        // Send bulk SMS
        $result = $this->SMS_model->send_bulk_sms_via_gateway($phone_numbers, $message, $filter_criteria);
        
        $this->output->set_content_type('application/json');
        if ($result['success']) {
            $count = count($phone_numbers);
            $response = [
                'success' => true,
                'message' => "Bulk SMS sent to {$count} recipients successfully!",
                'count' => $count
            ];
            
            // Add debug info about bulk log
            if (isset($result['bulk_log_error'])) {
                $response['debug'] = [
                    'bulk_log_saved' => false,
                    'error' => is_array($result['bulk_log_error']) ? json_encode($result['bulk_log_error']) : $result['bulk_log_error'],
                    'filter_criteria' => $filter_criteria
                ];
            } elseif (isset($result['bulk_log_saved']) && $result['bulk_log_saved']) {
                $response['debug'] = [
                    'bulk_log_saved' => true,
                    'bulk_log_id' => $result['bulk_log_id'] ?? 'N/A'
                ];
            } else {
                $response['debug'] = [
                    'bulk_log_saved' => false,
                    'error' => 'Unknown error - check if insert was attempted',
                    'filter_criteria' => $filter_criteria
                ];
            }
            
            echo json_encode($response);
        } else {
            echo json_encode([
                'success' => false,
                'error' => $result['error'] ?? 'Unknown error'
            ]);
        }
    }

    /**
     * Send bulk manual SMS
     */
    public function send_bulk_manual() {
        if ($this->input->post()) {
            $student_ids = $this->input->post('student_ids');
            $additional_phones = $this->input->post('additional_phones');
            $message = $this->input->post('bulk_message');
            
            if (empty($message)) {
                $this->session->set_flashdata('error', 'Message is required');
                redirect('SMS/send_manual');
                return;
            }
            
            $phone_numbers = [];
            
            // Load SMS Gateway library for phone formatting
            $this->load->library('SmsGateway');
            
            // Get gateway settings
            $settings = $this->get_sms_settings();
            $gateway_url = $settings['gateway_url'] ?? 'http://192.168.100.47:8080';
            $gateway_api_key = $settings['gateway_api_key'] ?? 'EKW1a8jLPnOBYlgtusspMwLFpfpSR2qk';
            
            $gateway = new SmsGateway($gateway_url, $gateway_api_key);
            
            // Get phone numbers from selected students
            if (!empty($student_ids) && is_array($student_ids)) {
                foreach ($student_ids as $student_id) {
                    $student = $this->db->where('student_id', $student_id)->get('students')->row();
                    if ($student && !empty($student->guardian_contact)) {
                        $phone_numbers[] = $gateway->formatPhoneNumber($student->guardian_contact);
                    }
                }
            }
            
            // Get additional phone numbers from textarea
            if (!empty($additional_phones)) {
                $lines = explode("\n", $additional_phones);
                foreach ($lines as $line) {
                    $line = trim($line);
                    if (!empty($line)) {
                        $phone_numbers[] = $gateway->formatPhoneNumber($line);
                    }
                }
            }
            
            // Remove duplicates
            $phone_numbers = array_unique($phone_numbers);
            
            if (empty($phone_numbers)) {
                $this->session->set_flashdata('error', 'No valid phone numbers found');
                redirect('SMS/send_manual');
                return;
            }
            
            // Prepare filter criteria for logging
            $filter_criteria = [
                'grade_level' => $this->input->post('filter_grade_level') ?: null,
                'grade' => $this->input->post('filter_grade') ?: null,
                'section' => $this->input->post('filter_section') ?: null,
                'status' => $this->input->post('filter_status') ?: null,
                'additional_phones' => !empty($additional_phones) ? explode("\n", $additional_phones) : []
            ];
            
            // Send bulk SMS
            $result = $this->SMS_model->send_bulk_sms_via_gateway($phone_numbers, $message, $filter_criteria);
            
            if ($result['success']) {
                $count = count($phone_numbers);
                $this->session->set_flashdata('success', "Bulk SMS sent to {$count} recipients successfully!");
            } else {
                $this->session->set_flashdata('error', 'Bulk SMS failed: ' . ($result['error'] ?? 'Unknown error'));
            }
            
            redirect('SMS/send_manual');
        }
        
        redirect('SMS/send_manual');
    }

    /**
     * Check message status
     */
    public function check_status() {
        $message_id = $this->input->post('message_id');
        
        if (empty($message_id)) {
            $this->output->set_content_type('application/json');
            echo json_encode(['success' => false, 'error' => 'Message ID is required']);
            return;
        }
        
        $this->load->library('SmsGateway');
        $gateway = new SmsGateway();
        $result = $gateway->getMessageStatus($message_id);
        
        $this->output->set_content_type('application/json');
        echo json_encode($result);
    }

    /**
     * Get SMS statistics
     */
    public function get_statistics() {
        $this->load->library('SmsGateway');
        
        // Get gateway settings
        $settings = $this->get_sms_settings();
        $gateway_url = $settings['gateway_url'] ?? 'http://192.168.100.47:8080';
        $gateway_api_key = $settings['gateway_api_key'] ?? 'EKW1a8jLPnOBYlgtusspMwLFpfpSR2qk';
        
        // Get statistics from gateway
        $gateway = new SmsGateway($gateway_url, $gateway_api_key);
        $gateway_stats = $gateway->getStatistics();
        
        // Get local statistics
        $local_stats = $this->SMS_model->get_sms_stats();
        
        // Combine statistics
        $stats = [
            'today' => $local_stats['today'] ?? 0,
            'month' => $local_stats['month'] ?? 0,
            'failed_today' => $local_stats['failed_today'] ?? 0
        ];
        
        // Add gateway statistics if available
        if ($gateway_stats['success'] && isset($gateway_stats['data'])) {
            $stats['gateway'] = $gateway_stats['data'];
        }
        
        $this->output->set_content_type('application/json');
        echo json_encode([
            'success' => true,
            'statistics' => $stats
        ]);
    }

    /**
     * Test SMS Gateway connection
     */
    public function test_gateway() {
        $gateway_url = $this->input->post('gateway_url');
        $api_key = $this->input->post('api_key');
        
        if (empty($gateway_url) || empty($api_key)) {
            $this->output->set_content_type('application/json');
            echo json_encode([
                'success' => false,
                'error' => 'Gateway URL and API key are required'
            ]);
            return;
        }
        
        $this->load->library('SmsGateway');
        $gateway = new SmsGateway($gateway_url, $api_key);
        
        // Try to get health status (no auth required)
        $health_url = rtrim($gateway_url, '/') . '/health';
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $health_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_error = curl_error($ch);
        curl_close($ch);
        
        if ($curl_error) {
            $this->output->set_content_type('application/json');
            echo json_encode([
                'success' => false,
                'error' => 'Connection error: ' . $curl_error
            ]);
            return;
        }
        
        if ($http_code == 200) {
            $this->output->set_content_type('application/json');
            echo json_encode([
                'success' => true,
                'message' => 'Gateway is accessible and responding'
            ]);
        } else {
            $this->output->set_content_type('application/json');
            echo json_encode([
                'success' => false,
                'error' => 'Gateway returned HTTP ' . $http_code
            ]);
        }
    }

    /**
     * View SMS logs
     */
    public function logs($student_id = null) {
        $data['logs'] = $this->SMS_model->get_sms_logs($student_id, 100);
        $data['students'] = $this->Student_model->get_all_students();
        $data['selected_student'] = $student_id;
        
        $this->load->view('sms/logs', $data);
    }

    /**
     * SMS Settings
     */
    public function settings() {
        if ($this->input->post()) {
            $settings = [
                'sms_provider' => $this->input->post('sms_provider'),
                'sms_enabled' => $this->input->post('sms_enabled') ? '1' : '0',
                'entry_notifications' => $this->input->post('entry_notifications') ? '1' : '0',
                'exit_notifications' => $this->input->post('exit_notifications') ? '1' : '0',
                'late_notifications' => $this->input->post('late_notifications') ? '1' : '0',
                'absent_notifications' => $this->input->post('absent_notifications') ? '1' : '0',
                'late_threshold' => $this->input->post('late_threshold'),
                'school_name' => $this->input->post('school_name'),
                'twilio_account_sid' => $this->input->post('twilio_account_sid'),
                'twilio_auth_token' => $this->input->post('twilio_auth_token'),
                'twilio_from_number' => $this->input->post('twilio_from_number'),
                'semaphore_api_key' => $this->input->post('semaphore_api_key'),
                'semaphore_from_name' => $this->input->post('semaphore_from_name'),
                'gateway_url' => $this->input->post('gateway_url'),
                'gateway_api_key' => $this->input->post('gateway_api_key'),
                'entry_template' => $this->input->post('entry_template'),
                'exit_template' => $this->input->post('exit_template'),
                'reentry_template' => $this->input->post('reentry_template'),
                'time_in_elementary' => $this->input->post('time_in_elementary'),
                'time_out_elementary' => $this->input->post('time_out_elementary'),
                'time_in_junior_high' => $this->input->post('time_in_junior_high'),
                'time_out_junior_high' => $this->input->post('time_out_junior_high'),
                'time_in_senior_high' => $this->input->post('time_in_senior_high'),
                'time_out_senior_high' => $this->input->post('time_out_senior_high'),
                'retry_attempts' => $this->input->post('retry_attempts') ?: '3',
                'retry_delay' => $this->input->post('retry_delay') ?: '60',
                'rate_limit' => $this->input->post('rate_limit') ?: '100'
            ];
            
            foreach ($settings as $key => $value) {
                // Check if setting exists
                $existing = $this->db->where('setting_key', $key)->get('sms_settings')->row();
                
                if ($existing) {
                    // Update existing setting
                    $this->db->where('setting_key', $key);
                    $this->db->update('sms_settings', ['setting_value' => $value]);
                } else {
                    // Insert new setting
                    $this->db->insert('sms_settings', [
                        'setting_key' => $key,
                        'setting_value' => $value,
                        'description' => 'Auto-generated setting'
                    ]);
                }
            }
            
            $this->session->set_flashdata('success', 'SMS settings updated successfully!');
            redirect('SMS/settings');
        }
        
        $data['settings'] = $this->get_sms_settings();
        $this->load->view('sms/settings', $data);
    }

    /**
     * Get SMS settings from database
     */
    private function get_sms_settings() {
        $settings = [];
        $results = $this->db->get('sms_settings')->result();
        
        foreach ($results as $row) {
            $settings[$row->setting_key] = $row->setting_value;
        }
        
        return $settings;
    }

    /**
     * API endpoint for sending SMS (for external integrations)
     */
    public function api_send() {
        // Check if it's a POST request
        if ($this->input->method() !== 'post') {
            $this->output->set_status_header(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }
        
        $student_id = $this->input->post('student_id');
        $message_type = $this->input->post('message_type');
        $additional_data = $this->input->post('additional_data') ?: [];
        
        if (!$student_id || !$message_type) {
            $this->output->set_status_header(400);
            echo json_encode(['error' => 'student_id and message_type are required']);
            return;
        }
        
        $result = $this->SMS_model->send_notification($student_id, $message_type, $additional_data);
        
        $this->output->set_content_type('application/json');
        echo json_encode($result);
    }

    /**
     * View SMS logs with comprehensive filtering
     */
    public function view_local_logs() {
        // Get filter options
        $data['grade_levels'] = $this->db->distinct()->select('students.grade_level')
            ->from('students')
            ->join('sms_logs', 'sms_logs.student_id = students.student_id', 'inner')
            ->where('students.grade_level IS NOT NULL')
            ->where("students.grade_level != ''")
            ->order_by('students.grade_level')
            ->get()->result();
            
        $data['grades'] = $this->db->distinct()->select('students.grade')
            ->from('students')
            ->join('sms_logs', 'sms_logs.student_id = students.student_id', 'inner')
            ->where('students.grade IS NOT NULL')
            ->where("students.grade != ''")
            ->order_by('students.grade')
            ->get()->result();
            
        $data['sections'] = $this->db->distinct()->select('students.section')
            ->from('students')
            ->join('sms_logs', 'sms_logs.student_id = students.student_id', 'inner')
            ->where('students.section IS NOT NULL')
            ->where("students.section != ''")
            ->order_by('students.section')
            ->get()->result();
        
        // Check if bulk logs table exists
        $data['bulk_logs_enabled'] = $this->db->table_exists('sms_bulk_logs');
        
        $this->load->view('sms/view_local_logs', $data);
    }

    /**
     * Get filtered bulk SMS logs via AJAX
     */
    public function get_bulk_logs() {
        $period = $this->input->get('period') ?: 'all'; // day, week, month, all (default to all)
        $grade_level = $this->input->get('grade_level');
        $grade = $this->input->get('grade');
        $section = $this->input->get('section');
        
        if (!$this->db->table_exists('sms_bulk_logs')) {
            $this->output->set_content_type('application/json');
            echo json_encode([
                'success' => false,
                'error' => 'Bulk logs table does not exist. Please run the SQL script to create it.'
            ]);
            return;
        }
        
        // First, let's check if there are any records at all (for debugging)
        $total_count = $this->db->count_all_results('sms_bulk_logs');
        
        // Build query
        $this->db->select('*')
            ->from('sms_bulk_logs')
            ->order_by('sent_at', 'DESC');
        
        // Time period filter
        if ($period === 'day') {
            $this->db->where('DATE(sent_at)', date('Y-m-d'));
        } elseif ($period === 'week') {
            $this->db->where('sent_at >=', date('Y-m-d H:i:s', strtotime('-7 days')));
        } elseif ($period === 'month') {
            $this->db->where('MONTH(sent_at)', date('m'));
            $this->db->where('YEAR(sent_at)', date('Y'));
        }
        // If period is 'all' or empty, don't add date filter
        
        // Student filters
        if (!empty($grade_level)) {
            $this->db->where('grade_level', $grade_level);
        }
        if (!empty($grade)) {
            $this->db->where('grade', $grade);
        }
        if (!empty($section)) {
            $this->db->where('section', $section);
        }
        
        $logs = $this->db->get()->result();
        
        // Format logs for JSON
        $formatted_logs = [];
        foreach ($logs as $log) {
            $additional_phones = !empty($log->additional_phones) ? json_decode($log->additional_phones, true) : [];
            
            $formatted_logs[] = [
                'id' => $log->id,
                'message' => $log->message,
                'recipient_count' => (int)$log->recipient_count,
                'success_count' => (int)$log->success_count,
                'failed_count' => (int)$log->failed_count,
                'success_rate' => $log->recipient_count > 0 ? round(($log->success_count / $log->recipient_count) * 100, 1) : 0,
                'grade_level' => $log->grade_level ?? 'N/A',
                'grade' => $log->grade ?? 'N/A',
                'section' => $log->section ?? 'N/A',
                'status_filter' => $log->status_filter ?? 'N/A',
                'additional_phones_count' => count($additional_phones),
                'message_id' => $log->message_id,
                'error_message' => $log->error_message,
                'sent_at' => $log->sent_at,
                'sent_at_formatted' => date('M d, Y g:i A', strtotime($log->sent_at)),
                'provider' => $log->provider ?? 'gateway'
            ];
        }
        
        // Get statistics
        $stats = $this->get_bulk_logs_statistics($period, $grade_level, $grade, $section);
        
        $this->output->set_content_type('application/json');
        echo json_encode([
            'success' => true,
            'logs' => $formatted_logs,
            'stats' => $stats,
            'count' => count($formatted_logs),
            'debug_info' => [
                'total_in_table' => $total_count,
                'period_used' => $period,
                'records_found' => count($logs)
            ]
        ]);
    }

    /**
     * Debug method to check bulk logs table (for troubleshooting)
     */
    public function debug_bulk_logs() {
        echo "<h2>Bulk SMS Logs Debug</h2>";
        
        // Check if table exists
        if (!$this->db->table_exists('sms_bulk_logs')) {
            echo "<p style='color: red; font-size: 18px;'>❌ Table 'sms_bulk_logs' does not exist!</p>";
            echo "<p>Please run the SQL script to create it.</p>";
            return;
        }
        echo "<p style='color: green;'>✅ Table 'sms_bulk_logs' exists</p>";
        
        // Count records
        $total = $this->db->count_all_results('sms_bulk_logs');
        echo "<h3>Total records: <strong>{$total}</strong></h3>";
        
        // Test insert
        echo "<hr><h3>Testing Insert...</h3>";
        $test_data = [
            'message' => 'TEST MESSAGE - Debug Insert',
            'recipient_count' => 5,
            'success_count' => 5,
            'failed_count' => 0,
            'grade_level' => 'Elementary',
            'grade' => '1',
            'section' => 'A',
            'sent_at' => date('Y-m-d H:i:s'),
            'provider' => 'gateway'
        ];
        
        $this->db->reset_query();
        $test_insert = $this->db->insert('sms_bulk_logs', $test_data);
        
        if ($test_insert) {
            $test_id = $this->db->insert_id();
            echo "<p style='color: green;'>✅ Test insert successful! ID: {$test_id}</p>";
            
            // Delete test record
            $this->db->where('id', $test_id)->delete('sms_bulk_logs');
            echo "<p>Test record deleted.</p>";
        } else {
            $error = $this->db->error();
            echo "<p style='color: red;'>❌ Test insert FAILED!</p>";
            echo "<pre>" . print_r($error, true) . "</pre>";
            echo "<p>Data attempted:</p>";
            echo "<pre>" . print_r($test_data, true) . "</pre>";
        }
        
        echo "<hr>";
        
        // Show existing records
        if ($total == 0) {
            echo "<p style='color: orange;'>⚠️ No records found in the table.</p>";
            echo "<p>This means bulk SMS logs are not being saved when you send bulk SMS.</p>";
        } else {
            $all_logs = $this->db->order_by('sent_at', 'DESC')->limit(20)->get('sms_bulk_logs')->result();
            
            echo "<h3>Recent Records (Last 20):</h3>";
            echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
            echo "<tr style='background: #f0f0f0;'><th>ID</th><th>Message</th><th>Recipients</th><th>Success</th><th>Failed</th><th>Grade Level</th><th>Grade</th><th>Section</th><th>Sent At</th></tr>";
            foreach ($all_logs as $log) {
                echo "<tr>";
                echo "<td>" . $log->id . "</td>";
                echo "<td>" . htmlspecialchars(substr($log->message, 0, 40)) . "...</td>";
                echo "<td>" . $log->recipient_count . "</td>";
                echo "<td style='color: green;'>" . $log->success_count . "</td>";
                echo "<td style='color: red;'>" . $log->failed_count . "</td>";
                echo "<td>" . ($log->grade_level ?? '<em>NULL</em>') . "</td>";
                echo "<td>" . ($log->grade ?? '<em>NULL</em>') . "</td>";
                echo "<td>" . ($log->section ?? '<em>NULL</em>') . "</td>";
                echo "<td>" . $log->sent_at . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
    }

    /**
     * Get statistics for bulk logs
     */
    private function get_bulk_logs_statistics($period = 'all', $grade_level = null, $grade = null, $section = null) {
        if (!$this->db->table_exists('sms_bulk_logs')) {
            return ['total' => 0, 'total_recipients' => 0, 'total_success' => 0, 'total_failed' => 0, 'avg_success_rate' => 0];
        }
        
        $this->db->select('COUNT(*) as total, SUM(recipient_count) as total_recipients, SUM(success_count) as total_success, SUM(failed_count) as total_failed')
            ->from('sms_bulk_logs');
        
        // Apply same filters
        if ($period === 'day') {
            $this->db->where('DATE(sent_at)', date('Y-m-d'));
        } elseif ($period === 'week') {
            $this->db->where('sent_at >=', date('Y-m-d', strtotime('-7 days')));
        } elseif ($period === 'month') {
            $this->db->where('MONTH(sent_at)', date('m'));
            $this->db->where('YEAR(sent_at)', date('Y'));
        }
        
        if (!empty($grade_level)) {
            $this->db->where('grade_level', $grade_level);
        }
        if (!empty($grade)) {
            $this->db->where('grade', $grade);
        }
        if (!empty($section)) {
            $this->db->where('section', $section);
        }
        
        $result = $this->db->get()->row();
        
        $stats = [
            'total' => (int)$result->total,
            'total_recipients' => (int)$result->total_recipients,
            'total_success' => (int)$result->total_success,
            'total_failed' => (int)$result->total_failed,
            'avg_success_rate' => $result->total_recipients > 0 ? round(($result->total_success / $result->total_recipients) * 100, 1) : 0
        ];
        
        return $stats;
    }

    /**
     * Get filtered SMS logs via AJAX
     */
    public function get_filtered_logs() {
        $period = $this->input->get('period'); // day, week, month, all
        $grade_level = $this->input->get('grade_level');
        $grade = $this->input->get('grade');
        $section = $this->input->get('section');
        $status = $this->input->get('status'); // all, success, failed
        
        // Build query
        $this->db->select('sms_logs.*, students.first_name, students.last_name, students.grade_level, students.grade, students.section, students.guardian_contact')
            ->from('sms_logs')
            ->join('students', 'students.student_id = sms_logs.student_id', 'left')
            ->order_by('sms_logs.sent_at', 'DESC');
        
        // Time period filter
        if ($period === 'day') {
            $this->db->where('DATE(sms_logs.sent_at)', date('Y-m-d'));
        } elseif ($period === 'week') {
            $this->db->where('sms_logs.sent_at >=', date('Y-m-d', strtotime('-7 days')));
        } elseif ($period === 'month') {
            $this->db->where('MONTH(sms_logs.sent_at)', date('m'));
            $this->db->where('YEAR(sms_logs.sent_at)', date('Y'));
        }
        
        // Student filters
        if (!empty($grade_level)) {
            $this->db->where('students.grade_level', $grade_level);
        }
        if (!empty($grade)) {
            $this->db->where('students.grade', $grade);
        }
        if (!empty($section)) {
            $this->db->where('students.section', $section);
        }
        
        // Status filter
        if ($status === 'success') {
            $this->db->where('sms_logs.success', 1);
        } elseif ($status === 'failed') {
            $this->db->where('sms_logs.success', 0);
        }
        
        $logs = $this->db->get()->result();
        
        // Format logs for JSON
        $formatted_logs = [];
        foreach ($logs as $log) {
            $student_name = trim(($log->first_name ?? '') . ' ' . ($log->last_name ?? ''));
            if (empty($student_name)) {
                $student_name = 'N/A';
            }
            
            $formatted_logs[] = [
                'id' => $log->id,
                'student_name' => $student_name,
                'student_id' => $log->student_id,
                'grade_level' => $log->grade_level ?? 'N/A',
                'grade' => $log->grade ?? 'N/A',
                'section' => $log->section ?? 'N/A',
                'phone_number' => $log->phone_number,
                'message' => $log->message,
                'success' => (bool)$log->success,
                'error_message' => $log->error_message,
                'message_id' => $log->message_id,
                'sent_at' => $log->sent_at,
                'sent_at_formatted' => date('M d, Y g:i A', strtotime($log->sent_at)),
                'provider' => $log->provider ?? 'gateway'
            ];
        }
        
        // Get statistics
        $stats = $this->get_logs_statistics($period, $grade_level, $grade, $section);
        
        $this->output->set_content_type('application/json');
        echo json_encode([
            'success' => true,
            'logs' => $formatted_logs,
            'stats' => $stats,
            'count' => count($formatted_logs)
        ]);
    }

    /**
     * Get statistics for filtered logs
     */
    private function get_logs_statistics($period = 'all', $grade_level = null, $grade = null, $section = null) {
        $stats = [];
        
        // Build base query
        $this->db->select('COUNT(*) as total, SUM(CASE WHEN success = 1 THEN 1 ELSE 0 END) as sent, SUM(CASE WHEN success = 0 THEN 1 ELSE 0 END) as failed')
            ->from('sms_logs')
            ->join('students', 'students.student_id = sms_logs.student_id', 'left');
        
        // Apply same filters
        if ($period === 'day') {
            $this->db->where('DATE(sms_logs.sent_at)', date('Y-m-d'));
        } elseif ($period === 'week') {
            $this->db->where('sms_logs.sent_at >=', date('Y-m-d', strtotime('-7 days')));
        } elseif ($period === 'month') {
            $this->db->where('MONTH(sms_logs.sent_at)', date('m'));
            $this->db->where('YEAR(sms_logs.sent_at)', date('Y'));
        }
        
        if (!empty($grade_level)) {
            $this->db->where('students.grade_level', $grade_level);
        }
        if (!empty($grade)) {
            $this->db->where('students.grade', $grade);
        }
        if (!empty($section)) {
            $this->db->where('students.section', $section);
        }
        
        $result = $this->db->get()->row();
        
        $stats['total'] = (int)$result->total;
        $stats['sent'] = (int)$result->sent;
        $stats['failed'] = (int)$result->failed;
        $stats['success_rate'] = $stats['total'] > 0 ? round(($stats['sent'] / $stats['total']) * 100, 1) : 0;
        
        return $stats;
    }

    /**
     * Export filtered SMS logs
     */
    public function export_logs() {
        $period = $this->input->get('period');
        $grade_level = $this->input->get('grade_level');
        $grade = $this->input->get('grade');
        $section = $this->input->get('section');
        $status = $this->input->get('status');
        
        // Build query (same as get_filtered_logs)
        $this->db->select('sms_logs.*, students.first_name, students.last_name, students.grade_level, students.grade, students.section')
            ->from('sms_logs')
            ->join('students', 'students.student_id = sms_logs.student_id', 'left')
            ->order_by('sms_logs.sent_at', 'DESC');
        
        if ($period === 'day') {
            $this->db->where('DATE(sms_logs.sent_at)', date('Y-m-d'));
        } elseif ($period === 'week') {
            $this->db->where('sms_logs.sent_at >=', date('Y-m-d', strtotime('-7 days')));
        } elseif ($period === 'month') {
            $this->db->where('MONTH(sms_logs.sent_at)', date('m'));
            $this->db->where('YEAR(sms_logs.sent_at)', date('Y'));
        }
        
        if (!empty($grade_level)) {
            $this->db->where('students.grade_level', $grade_level);
        }
        if (!empty($grade)) {
            $this->db->where('students.grade', $grade);
        }
        if (!empty($section)) {
            $this->db->where('students.section', $section);
        }
        
        if ($status === 'success') {
            $this->db->where('sms_logs.success', 1);
        } elseif ($status === 'failed') {
            $this->db->where('sms_logs.success', 0);
        }
        
        $logs = $this->db->get()->result();
        
        $filename = 'sms_logs_' . date('Y-m-d_H-i-s') . '.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // CSV headers
        fputcsv($output, ['ID', 'Student Name', 'Grade Level', 'Grade', 'Section', 'Phone Number', 'Message', 'Status', 'Error Message', 'Message ID', 'Sent At', 'Provider']);
        
        // CSV data
        foreach ($logs as $log) {
            fputcsv($output, [
                $log->id,
                ($log->first_name ?? '') . ' ' . ($log->last_name ?? ''),
                $log->grade_level ?? 'N/A',
                $log->grade ?? 'N/A',
                $log->section ?? 'N/A',
                $log->phone_number,
                $log->message,
                $log->success ? 'Sent' : 'Failed',
                $log->error_message ?? '',
                $log->message_id ?? '',
                $log->sent_at,
                $log->provider ?? 'gateway'
            ]);
        }
        
        fclose($output);
    }

    /**
     * Clear local SMS logs
     */
    public function clear_local_logs() {
        $logs_dir = FCPATH . 'logs';
        $txt_log_file = $logs_dir . '/sms_log.txt';
        $json_log_file = $logs_dir . '/sms_log.json';
        
        if (file_exists($txt_log_file)) {
            unlink($txt_log_file);
        }
        
        if (file_exists($json_log_file)) {
            unlink($json_log_file);
        }
        
        $this->session->set_flashdata('success', 'Local SMS logs cleared successfully!');
        redirect('SMS/view_local_logs');
    }
} 