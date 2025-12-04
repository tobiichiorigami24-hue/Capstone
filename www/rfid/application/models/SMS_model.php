<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SMS_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        
        // SMS Configuration
        $this->sms_config = [
            'provider' => 'local', // Options: twilio, globe, semaphore, local
            'twilio' => [
                'account_sid' => 'YOUR_TWILIO_ACCOUNT_SID',
                'auth_token' => 'YOUR_TWILIO_AUTH_TOKEN',
                'from_number' => 'YOUR_TWILIO_PHONE_NUMBER'
            ],
            'globe' => [
                'app_id' => 'YOUR_GLOBE_APP_ID',
                'app_secret' => 'YOUR_GLOBE_APP_SECRET',
                'short_code' => 'YOUR_GLOBE_SHORT_CODE'
            ],
            'semaphore' => [
                'api_key' => 'YOUR_SEMAPHORE_API_KEY',
                'from_name' => 'Holy Family Academy'
            ]
        ];
    }

    /**
     * Send SMS notification to parent/guardian
     */
    public function send_notification($student_id, $message_type, $additional_data = []) {
        // Get student and guardian information
        $student = $this->get_student_with_guardian($student_id);
        
        if (!$student || empty($student->guardian_contact)) {
            return [
                'success' => false,
                'error' => 'No guardian contact information found'
            ];
        }

        // Format phone number
        $phone_number = $this->format_phone_number($student->guardian_contact);
        
        // Generate message based on type
        $message = $this->generate_message($message_type, $student, $additional_data);
        
        // Send SMS
        $result = $this->send_sms($phone_number, $message);
        
        // Log the SMS attempt
        $this->log_sms_attempt($student_id, $phone_number, $message, $result);
        
        return $result;
    }

    /**
     * Get student information with guardian details
     */
    private function get_student_with_guardian($student_id) {
        return $this->db->select('students.*, guardian_name, guardian_contact')
                       ->from('students')
                       ->where('student_id', $student_id)
                       ->get()
                       ->row();
    }

    /**
     * Format phone number for SMS
     * Returns local format: 09xxxxxxxxx (Philippines)
     */
    public function format_phone_number($phone) {
        // Remove all non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Convert to local format (09xxxxxxxxx)
        if (strlen($phone) == 12 && substr($phone, 0, 2) == '63') {
            // International format: 639xxxxxxxxx -> 09xxxxxxxxx
            $phone = '0' . substr($phone, 2);
        } elseif (strlen($phone) == 11 && substr($phone, 0, 2) == '63') {
            // International format: 63xxxxxxxxx -> 09xxxxxxxxx
            $phone = '0' . substr($phone, 2);
        } elseif (strlen($phone) == 10 && substr($phone, 0, 1) == '9') {
            // 10 digits starting with 9: 9xxxxxxxxx -> 09xxxxxxxxx
            $phone = '0' . $phone;
        } elseif (strlen($phone) == 11 && substr($phone, 0, 2) != '09') {
            // 11 digits but not 09 format
            if (substr($phone, 0, 2) == '63') {
                $phone = '0' . substr($phone, 2);
            }
        }
        
        // Ensure it's in 09xxxxxxxxx format (11 digits starting with 09)
        if (strlen($phone) == 11 && substr($phone, 0, 2) == '09') {
            return $phone;
        } elseif (strlen($phone) == 10 && substr($phone, 0, 1) == '9') {
            return '0' . $phone;
        }
        
        // Return as-is if already in correct format
        return $phone;
    }

    /**
     * Generate SMS message based on type
     */
    private function generate_message($type, $student, $additional_data = []) {
        $student_name = $student->first_name . ' ' . $student->last_name;
        $time = date('h:i A');
        $date = date('M d, Y');
        
        switch ($type) {
            case 'entry':
                return "✅ {$student_name} has entered Holy Family Academy at {$time} on {$date}. Have a great day!";
                
            case 'exit':
                return "🚪 {$student_name} has left Holy Family Academy at {$time} on {$date}. Safe travels!";
                
            case 'late':
                $late_time = isset($additional_data['late_time']) ? $additional_data['late_time'] : $time;
                return "⚠️ {$student_name} arrived late at {$late_time} on {$date}. Please ensure punctuality.";
                
            case 'absent':
                return "❌ {$student_name} was absent on {$date}. Please contact the school if this is unexpected.";
                
            case 'emergency':
                $emergency_msg = isset($additional_data['message']) ? $additional_data['message'] : 'Emergency situation';
                return "🚨 EMERGENCY: {$student_name} - {$emergency_msg}. Please contact the school immediately.";
                
            case 'reminder':
                $reminder_msg = isset($additional_data['message']) ? $additional_data['message'] : 'Important reminder';
                return "📝 REMINDER: {$student_name} - {$reminder_msg}";
                
            default:
                return "📱 {$student_name}: " . (isset($additional_data['message']) ? $additional_data['message'] : 'School notification');
        }
    }

    /**
     * Send SMS using configured provider
     */
    private function send_sms($to_number, $message) {
        $provider = $this->sms_config['provider'];
        
        switch ($provider) {
            case 'twilio':
                return $this->send_via_twilio($to_number, $message);
            case 'globe':
                return $this->send_via_globe($to_number, $message);
            case 'semaphore':
                return $this->send_via_semaphore($to_number, $message);
            case 'local':
                return $this->send_via_local($to_number, $message);
            default:
                return ['success' => false, 'error' => 'Invalid SMS provider'];
        }
    }

    /**
     * Send SMS via Twilio
     */
    private function send_via_twilio($to_number, $message) {
        try {
            $account_sid = $this->sms_config['twilio']['account_sid'];
            $auth_token = $this->sms_config['twilio']['auth_token'];
            $from_number = $this->sms_config['twilio']['from_number'];
            
            $url = "https://api.twilio.com/2010-04-01/Accounts/{$account_sid}/Messages.json";
            
            $data = [
                'To' => $to_number,
                'From' => $from_number,
                'Body' => $message
            ];
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_USERPWD, "{$account_sid}:{$auth_token}");
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
            
            $response = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($http_code == 201) {
                return ['success' => true, 'message_id' => json_decode($response)->sid];
            } else {
                return ['success' => false, 'error' => 'Twilio API error: ' . $http_code];
            }
            
        } catch (Exception $e) {
            return ['success' => false, 'error' => 'Twilio error: ' . $e->getMessage()];
        }
    }

    /**
     * Send SMS via Globe Labs
     */
    private function send_via_globe($to_number, $message) {
        try {
            $app_id = $this->sms_config['globe']['app_id'];
            $app_secret = $this->sms_config['globe']['app_secret'];
            $short_code = $this->sms_config['globe']['short_code'];
            
            // Get access token
            $token_url = "https://developer.globelabs.com.ph/oauth/access_token";
            $token_data = [
                'app_id' => $app_id,
                'app_secret' => $app_secret,
                'code' => 'authorization_code' // You'll need to implement OAuth flow
            ];
            
            // For now, return a placeholder
            return ['success' => false, 'error' => 'Globe Labs integration requires OAuth setup'];
            
        } catch (Exception $e) {
            return ['success' => false, 'error' => 'Globe error: ' . $e->getMessage()];
        }
    }

    /**
     * Send SMS via Semaphore
     */
    private function send_via_semaphore($to_number, $message) {
        try {
            $api_key = $this->sms_config['semaphore']['api_key'];
            $from_name = $this->sms_config['semaphore']['from_name'];
            
            $url = "https://api.semaphore.co/api/v4/messages";
            
            $data = [
                'apikey' => $api_key,
                'number' => $to_number,
                'message' => $message,
                'sendername' => $from_name
            ];
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            
            $response = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($http_code == 200) {
                $result = json_decode($response, true);
                if (isset($result[0]['status']) && $result[0]['status'] == 'QUEUED') {
                    return ['success' => true, 'message_id' => $result[0]['message_id']];
                }
            }
            
            return ['success' => false, 'error' => 'Semaphore API error: ' . $http_code];
            
        } catch (Exception $e) {
            return ['success' => false, 'error' => 'Semaphore error: ' . $e->getMessage()];
        }
    }

    /**
     * Send SMS via local gateway (for development/testing)
     */
    private function send_via_local($to_number, $message) {
        // This is for development/testing purposes
        // In production, you would integrate with a local SMS gateway
        
        // Create logs directory if it doesn't exist
        $logs_dir = FCPATH . 'logs';
        if (!is_dir($logs_dir)) {
            mkdir($logs_dir, 0755, true);
        }
        
        // Log the SMS locally with detailed information
        $log_file = $logs_dir . '/sms_log.txt';
        $timestamp = date('Y-m-d H:i:s');
        $log_entry = "[{$timestamp}] LOCAL SMS\n";
        $log_entry .= "TO: {$to_number}\n";
        $log_entry .= "MESSAGE: {$message}\n";
        $log_entry .= "STATUS: ✅ SIMULATED SUCCESS\n";
        $log_entry .= "MESSAGE ID: local_" . time() . "\n";
        $log_entry .= str_repeat("-", 50) . "\n";
        
        file_put_contents($log_file, $log_entry, FILE_APPEND | LOCK_EX);
        
        // Also create a JSON log for easier parsing
        $json_log_file = $logs_dir . '/sms_log.json';
        $json_entry = [
            'timestamp' => $timestamp,
            'to_number' => $to_number,
            'message' => $message,
            'status' => 'success',
            'message_id' => 'local_' . time(),
            'provider' => 'local',
            'simulated' => true
        ];
        
        $existing_logs = [];
        if (file_exists($json_log_file)) {
            $existing_content = file_get_contents($json_log_file);
            if (!empty($existing_content)) {
                $existing_logs = json_decode($existing_content, true) ?: [];
            }
        }
        
        $existing_logs[] = $json_entry;
        
        // Keep only last 1000 entries to prevent file from getting too large
        if (count($existing_logs) > 1000) {
            $existing_logs = array_slice($existing_logs, -1000);
        }
        
        file_put_contents($json_log_file, json_encode($existing_logs, JSON_PRETTY_PRINT));
        
        // Simulate a small delay to mimic real SMS sending
        usleep(rand(100000, 500000)); // 0.1 to 0.5 seconds
        
        return ['success' => true, 'message_id' => 'local_' . time()];
    }

    /**
     * Log SMS attempt to database
     */
    private function log_sms_attempt($student_id, $phone_number, $message, $result) {
        $log_data = [
            'student_id' => $student_id,
            'phone_number' => $phone_number,
            'message' => $message,
            'success' => $result['success'] ? 1 : 0,
            'error_message' => isset($result['error']) ? $result['error'] : null,
            'message_id' => isset($result['message_id']) ? $result['message_id'] : null,
            'sent_at' => date('Y-m-d H:i:s'),
            'provider' => $this->sms_config['provider']
        ];
        
        $this->db->insert('sms_logs', $log_data);
    }

    /**
     * Get SMS logs for a student
     */
    public function get_sms_logs($student_id = null, $limit = 50) {
        if ($student_id) {
            $this->db->where('student_id', $student_id);
        }
        
        return $this->db->order_by('sent_at', 'DESC')
                       ->limit($limit)
                       ->get('sms_logs')
                       ->result();
    }

    /**
     * Get SMS statistics
     */
    public function get_sms_stats() {
        $stats = [];
        
        // Total SMS sent today
        $stats['today'] = $this->db->where('DATE(sent_at)', date('Y-m-d'))
                                  ->where('success', 1)
                                  ->count_all_results('sms_logs');
        
        // Total SMS sent this month
        $stats['month'] = $this->db->where('MONTH(sent_at)', date('m'))
                                  ->where('YEAR(sent_at)', date('Y'))
                                  ->where('success', 1)
                                  ->count_all_results('sms_logs');
        
        // Failed SMS today
        $stats['failed_today'] = $this->db->where('DATE(sent_at)', date('Y-m-d'))
                                         ->where('success', 0)
                                         ->count_all_results('sms_logs');
        
        return $stats;
    }

    /**
     * Test SMS functionality
     */
    public function test_sms($phone_number, $message = 'Test SMS from Holy Family Academy RFID System') {
        $formatted_number = $this->format_phone_number($phone_number);
        return $this->send_sms($formatted_number, $message);
    }

    /**
     * Send SMS via SMS Gateway
     * 
     * @param string $phone_number Phone number
     * @param string $message SMS message
     * @param int|null $student_id Optional student ID for logging
     * @return array Result array
     */
    public function send_sms_via_gateway($phone_number, $message, $student_id = null) {
        $this->load->library('SmsGateway');
        
        // Get gateway settings from database
        $gateway_url = $this->db->where('setting_key', 'gateway_url')->get('sms_settings')->row();
        $gateway_api_key = $this->db->where('setting_key', 'gateway_api_key')->get('sms_settings')->row();
        
        $url = $gateway_url ? $gateway_url->setting_value : 'http://192.168.100.47:8080';
        $api_key = $gateway_api_key ? $gateway_api_key->setting_value : 'EKW1a8jLPnOBYlgtusspMwLFpfpSR2qk';
        
        $gateway = new SmsGateway($url, $api_key);
        
        // Format phone number
        $formatted_number = $gateway->formatPhoneNumber($phone_number);
        
        // Send SMS via gateway
        $result = $gateway->sendSms($formatted_number, $message);
        
        // Log the SMS attempt
        if ($student_id) {
            $this->log_sms_attempt($student_id, $formatted_number, $message, $result);
        } else {
            // Log without student ID
            $log_data = [
                'student_id' => null,
                'phone_number' => $formatted_number,
                'message' => $message,
                'success' => $result['success'] ? 1 : 0,
                'error_message' => isset($result['error']) ? $result['error'] : null,
                'message_id' => isset($result['message_id']) ? $result['message_id'] : null,
                'sent_at' => date('Y-m-d H:i:s'),
                'provider' => 'gateway'
            ];
            $this->db->insert('sms_logs', $log_data);
        }
        
        return $result;
    }

    /**
     * Send bulk SMS via SMS Gateway
     * 
     * @param array $phone_numbers Array of phone numbers
     * @param string $message SMS message
     * @param array $filter_criteria Optional filter criteria (grade_level, grade, section, etc.)
     * @return array Result array
     */
    public function send_bulk_sms_via_gateway($phone_numbers, $message, $filter_criteria = []) {
        $this->load->library('SmsGateway');
        
        // Get gateway settings from database
        $gateway_url = $this->db->where('setting_key', 'gateway_url')->get('sms_settings')->row();
        $gateway_api_key = $this->db->where('setting_key', 'gateway_api_key')->get('sms_settings')->row();
        
        $url = $gateway_url ? $gateway_url->setting_value : 'http://192.168.100.47:8080';
        $api_key = $gateway_api_key ? $gateway_api_key->setting_value : 'EKW1a8jLPnOBYlgtusspMwLFpfpSR2qk';
        
        $gateway = new SmsGateway($url, $api_key);
        
        // Format phone numbers
        $recipients = [];
        foreach ($phone_numbers as $phone) {
            $formatted_number = $gateway->formatPhoneNumber($phone);
            $recipients[] = $formatted_number;
        }
        
        // Send bulk SMS via gateway (API expects recipients array and single message)
        $result = $gateway->sendBulkSms($recipients, $message);
        
        // Track success/failure counts
        $success_count = 0;
        $failed_count = 0;
        
        // For bulk SMS, we skip individual sms_logs entries to avoid student_id NULL errors
        // We'll only log to sms_bulk_logs which doesn't require student_id
        // Count successes/failures from API response
        if (isset($result['data']['results']) && is_array($result['data']['results']) && count($result['data']['results']) > 0) {
            // API returned individual results for each recipient
            foreach ($result['data']['results'] as $index => $sms_result) {
                // Check various possible success indicators
                $is_success = false;
                if (isset($sms_result['success'])) {
                    $is_success = (bool)$sms_result['success'];
                } elseif (isset($sms_result['status'])) {
                    $status = strtolower($sms_result['status']);
                    $is_success = in_array($status, ['sent', 'success', 'delivered', 'queued', 'pending']);
                } elseif (isset($sms_result['error']) && empty($sms_result['error'])) {
                    $is_success = true; // No error means success
                } elseif (!isset($sms_result['error'])) {
                    $is_success = true; // No error field might mean success
                }
                
                if ($is_success) {
                    $success_count++;
                } else {
                    $failed_count++;
                }
            }
        } else {
            // Bulk API doesn't return individual results - use overall success status
            // If the API call was successful (HTTP 200 and result['success'] = true), assume all messages succeeded
            if ($result['success'] && isset($result['http_code']) && $result['http_code'] >= 200 && $result['http_code'] < 300) {
                // API accepted the bulk request successfully - assume all succeeded
                $success_count = count($phone_numbers);
                $failed_count = 0;
            } else {
                // API call failed - assume all failed
                $success_count = 0;
                $failed_count = count($phone_numbers);
            }
        }
        
        // Log bulk SMS send with filter criteria (only if table exists)
        $table_exists = $this->db->table_exists('sms_bulk_logs');
        
        // Always attempt to log - don't rely on log_message which might be disabled
        if ($table_exists) {
            // Clean filter criteria - convert empty strings to null
            $grade_level = isset($filter_criteria['grade_level']) && $filter_criteria['grade_level'] !== '' ? $filter_criteria['grade_level'] : null;
            $grade = isset($filter_criteria['grade']) && $filter_criteria['grade'] !== '' ? $filter_criteria['grade'] : null;
            $section = isset($filter_criteria['section']) && $filter_criteria['section'] !== '' ? $filter_criteria['section'] : null;
            $status_filter = isset($filter_criteria['status']) && $filter_criteria['status'] !== '' ? $filter_criteria['status'] : null;
            
            $bulk_log_data = [
                'message' => $message,
                'recipient_count' => count($phone_numbers),
                'success_count' => $success_count,
                'failed_count' => $failed_count,
                'grade_level' => $grade_level,
                'grade' => $grade,
                'section' => $section,
                'status_filter' => $status_filter,
                'additional_phones' => isset($filter_criteria['additional_phones']) && !empty($filter_criteria['additional_phones']) ? json_encode($filter_criteria['additional_phones']) : null,
                'message_id' => isset($result['data']['message_id']) ? $result['data']['message_id'] : null,
                'error_message' => isset($result['error']) ? $result['error'] : null,
                'sent_at' => date('Y-m-d H:i:s'),
                'provider' => 'gateway'
            ];
            
            // Reset query builder to ensure clean state
            $this->db->reset_query();
            
            // Attempt insert
            $insert_result = $this->db->insert('sms_bulk_logs', $bulk_log_data);
            
            if (!$insert_result) {
                $error = $this->db->error();
                // Store error in result for debugging
                $result['bulk_log_error'] = $error;
                $result['bulk_log_data'] = $bulk_log_data;
            } else {
                $insert_id = $this->db->insert_id();
                $result['bulk_log_id'] = $insert_id;
                $result['bulk_log_saved'] = true;
            }
        } else {
            $result['bulk_log_error'] = 'Table does not exist';
        }
        
        return $result;
    }
} 