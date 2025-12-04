<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SMS Helper Library
 * Holy Family Academy RFID System
 * 
 * This library provides SMS sending functionality with mock support
 * for testing and easy switching to Semaphore API when approved.
 */
class Sms_helper {

    private $CI;
    
    // Message templates (loaded from database)
    private $entryMessage = "Good day! Your child, {name}, has ENTERED Holy Family Academy at {time}. - HFA";
    private $exitMessage = "Good day! Your child, {name}, has EXITED Holy Family Academy at {time}. - HFA";
    private $reentryMessage = "Good day! Your child, {name}, has RE-ENTERED Holy Family Academy at {time}. - HFA";
    
    // SMS Configuration - Set to 'mock' for testing, 'gateway' for live SMS Gateway
    private $sms_mode = 'gateway'; // Options: 'mock', 'gateway'
    
    // SMS Gateway configuration (loaded from database)
    private $gateway_url = '';
    private $gateway_api_key = '';

    public function __construct() {
        $this->CI =& get_instance();
        $this->CI->load->database();
        $this->loadGatewaySettings();
        $this->loadMessageTemplates();
    }
    
    /**
     * Load SMS Gateway settings from database
     */
    private function loadGatewaySettings() {
        try {
            $gateway_url = $this->CI->db->where('setting_key', 'gateway_url')->get('sms_settings')->row();
            $gateway_api_key = $this->CI->db->where('setting_key', 'gateway_api_key')->get('sms_settings')->row();
            
            $this->gateway_url = $gateway_url ? $gateway_url->setting_value : 'http://192.168.100.87:8080';
            $this->gateway_api_key = $gateway_api_key ? $gateway_api_key->setting_value : 'EKW1a8jLPnOBYlgtusspMwLFpfpSR2qk';
            
            error_log("SMS Gateway Settings: URL = {$this->gateway_url}, API Key = " . substr($this->gateway_api_key, 0, 10) . "...");
        } catch (Exception $e) {
            error_log("SMS Gateway: Error loading settings: " . $e->getMessage());
            // Use defaults
            $this->gateway_url = 'http://192.168.100.87:8080';
            $this->gateway_api_key = 'EKW1a8jLPnOBYlgtusspMwLFpfpSR2qk';
        }
    }
    
    /**
     * Load message templates from database
     */
    private function loadMessageTemplates() {
        try {
            $entry_template = $this->CI->db->where('setting_key', 'entry_template')->get('sms_settings')->row();
            $exit_template = $this->CI->db->where('setting_key', 'exit_template')->get('sms_settings')->row();
            $reentry_template = $this->CI->db->where('setting_key', 'reentry_template')->get('sms_settings')->row();
            
            // Use database templates if available, otherwise use defaults
            if ($entry_template && !empty($entry_template->setting_value)) {
                $this->entryMessage = $entry_template->setting_value;
            }
            
            if ($exit_template && !empty($exit_template->setting_value)) {
                $this->exitMessage = $exit_template->setting_value;
            }
            
            if ($reentry_template && !empty($reentry_template->setting_value)) {
                $this->reentryMessage = $reentry_template->setting_value;
            }
            
            error_log("SMS Templates: Entry = " . substr($this->entryMessage, 0, 50) . "...");
        } catch (Exception $e) {
            error_log("SMS Templates: Error loading templates: " . $e->getMessage());
            // Use defaults (already set in class properties)
        }
    }

    /**
     * Send SMS notification
     * 
     * @param string $number Guardian phone number
     * @param string $message SMS message content
     * @return array Response with status information
     */
    public function sendSMS($number, $message) {
        if ($this->sms_mode === 'mock') {
            return $this->sendMockSMS($number, $message);
        } else {
            return $this->sendGatewaySMS($number, $message);
        }
    }

    /**
     * Mock SMS function for testing (simulates sending)
     * 
     * @param string $number Phone number
     * @param string $message Message content
     * @return array Mock response
     */
    private function sendMockSMS($number, $message) {
        // Simulate SMS sending - log to error_log instead of echo to avoid breaking JSON responses
        error_log("📨 SMS (Simulated) → {$number}: {$message}");
        
        // Simulate a small delay
        usleep(rand(100000, 300000)); // 0.1 to 0.3 seconds
        
        return [
            'status' => 'Simulated',
            'success' => true,
            'response' => 'This is a simulated SMS message (Semaphore API pending approval).'
        ];
    }

    /**
     * Send SMS via SMS Gateway (for production use)
     * 
     * @param string $number Phone number
     * @param string $message Message content
     * @return array API response
     */
    private function sendGatewaySMS($number, $message) {
        // Reload gateway settings in case they were updated
        $this->loadGatewaySettings();
        
        // Log attempt
        error_log("SMS Gateway: Attempting to send SMS. URL: {$this->gateway_url}, Number: {$number}, Message length: " . strlen($message));
        
        // Load SMS Gateway library
        $this->CI->load->library('SmsGateway');
        
        // Create gateway instance with settings from database
        $gateway = new SmsGateway($this->gateway_url, $this->gateway_api_key);
        
        // Format phone number to 09xxxxxxxxx format
        $formatted_number = $gateway->formatPhoneNumber($number);
        error_log("SMS Gateway: Formatted number from '{$number}' to '{$formatted_number}'");
        
        // Send SMS via gateway
        $result = $gateway->sendSms($formatted_number, $message);
        
        // Log full result for debugging
        error_log("SMS Gateway: Result: " . json_encode($result));
        
        // Return result in expected format
        if ($result['success']) {
            return [
                'status' => 'Sent',
                'success' => true,
                'message_id' => isset($result['message_id']) ? $result['message_id'] : null,
                'response' => $result
            ];
        } else {
            $error_msg = isset($result['error']) ? $result['error'] : 'Unknown error';
            error_log("SMS Gateway: Error - {$error_msg}");
            return [
                'status' => 'Failed',
                'success' => false,
                'error' => $error_msg,
                'response' => $result
            ];
        }
    }

    /**
     * Log SMS to database using SMS_model
     * 
     * @param string $student_id Student ID
     * @param string $guardian_number Guardian phone number
     * @param string $message Message content
     * @param string $status Status (Sent, Simulated, Failed, Pending)
     */
    public function logSMS($student_id, $guardian_number, $message, $status, $error_message = null) {
        // Use SMS_model for proper logging
        $this->CI->load->model('SMS_model');
        
        // Format phone number if provided
        if (!empty($guardian_number)) {
            $this->CI->load->library('SmsGateway');
            $gateway = new SmsGateway($this->gateway_url, $this->gateway_api_key);
            $guardian_number = $gateway->formatPhoneNumber($guardian_number);
        }
        
        // Prepare detailed error message if failed
        $detailed_error = null;
        if ($status === 'Failed') {
            if ($error_message) {
                $detailed_error = $error_message;
            } else {
                // Default error messages based on context
                if (empty($guardian_number)) {
                    $detailed_error = 'Failed: No guardian contact number available for this student';
                } else {
                    $detailed_error = 'Failed: SMS gateway connection error - Gateway may be disconnected or unreachable';
                }
            }
        }
        
        // Log to database - use phone_number column (matching actual database structure)
        $data = [
            'student_id' => $student_id,
            'phone_number' => $guardian_number,
            'message' => $message,
            'success' => ($status === 'Sent' || $status === 'Simulated') ? 1 : 0,
            'error_message' => $detailed_error,
            'sent_at' => date('Y-m-d H:i:s'),
            'provider' => $this->sms_mode === 'mock' ? 'mock' : 'gateway'
        ];

        $this->CI->db->insert('sms_logs', $data);
    }

    /**
     * Generate entry message
     * 
     * @param string $student_name Student first name
     * @param string $time Time in 12-hour format (e.g., "2:30 PM")
     * @return string Formatted message
     */
    public function getEntryMessage($student_name, $time) {
        $message = $this->entryMessage;
        $message = str_replace('{name}', $student_name, $message);
        $message = str_replace('{time}', $time, $message);
        return $message;
    }

    /**
     * Generate exit message
     * 
     * @param string $student_name Student first name
     * @param string $time Time in 12-hour format (e.g., "2:30 PM")
     * @return string Formatted message
     */
    public function getExitMessage($student_name, $time) {
        $message = $this->exitMessage;
        $message = str_replace('{name}', $student_name, $message);
        $message = str_replace('{time}', $time, $message);
        return $message;
    }

    /**
     * Generate re-entry message
     * 
     * @param string $student_name Student first name
     * @param string $time Time in 12-hour format (e.g., "2:30 PM")
     * @return string Formatted message
     */
    public function getReentryMessage($student_name, $time) {
        $message = $this->reentryMessage;
        $message = str_replace('{name}', $student_name, $message);
        $message = str_replace('{time}', $time, $message);
        return $message;
    }

    /**
     * Format time for SMS (12-hour format)
     * 
     * @param string $timestamp Database timestamp or date string
     * @return string Formatted time (e.g., "2:30 PM")
     */
    public function formatTime($timestamp) {
        return date('g:i A', strtotime($timestamp));
    }

    /**
     * Send entry notification for a student
     * 
     * @param object $student Student object from database
     * @param string $log_time Timestamp of entry
     * @return array Result of SMS sending
     */
    public function sendEntryNotification($student, $log_time) {
        // Check if guardian number exists
        if (empty($student->guardian_contact)) {
            $this->logSMS(
                $student->student_id,
                '',
                'Entry notification - No guardian number found',
                'Failed',
                'Failed: No guardian contact number available for this student'
            );
            return [
                'success' => false,
                'error' => 'No guardian contact number available for this student.'
            ];
        }

        // Generate message - use first name only
        $student_name = trim($student->first_name);
        $time = $this->formatTime($log_time);
        $message = $this->getEntryMessage($student_name, $time);

        // Send SMS
        $result = $this->sendSMS($student->guardian_contact, $message);

        // Log to database with detailed error message
        $status = $result['success'] ? ($this->sms_mode === 'mock' ? 'Simulated' : 'Sent') : 'Failed';
        $error_msg = $result['success'] ? null : (isset($result['error']) ? $result['error'] : 'SMS gateway connection failed - Gateway may be disconnected or unreachable');
        $this->logSMS($student->student_id, $student->guardian_contact, $message, $status, $error_msg);

        return $result;
    }

    /**
     * Send exit notification for a student
     * 
     * @param object $student Student object from database
     * @param string $log_time Timestamp of exit
     * @return array Result of SMS sending
     */
    public function sendExitNotification($student, $log_time) {
        // Check if guardian number exists
        if (empty($student->guardian_contact)) {
            $this->logSMS(
                $student->student_id,
                '',
                'Exit notification - No guardian number found',
                'Failed',
                'Failed: No guardian contact number available for this student'
            );
            return [
                'success' => false,
                'error' => 'No guardian contact number available for this student.'
            ];
        }

        // Generate message - use first name only
        $student_name = trim($student->first_name);
        $time = $this->formatTime($log_time);
        $message = $this->getExitMessage($student_name, $time);

        // Send SMS
        $result = $this->sendSMS($student->guardian_contact, $message);

        // Log to database with detailed error message
        $status = $result['success'] ? ($this->sms_mode === 'mock' ? 'Simulated' : 'Sent') : 'Failed';
        $error_msg = $result['success'] ? null : (isset($result['error']) ? $result['error'] : 'SMS gateway connection failed - Gateway may be disconnected or unreachable');
        $this->logSMS($student->student_id, $student->guardian_contact, $message, $status, $error_msg);

        return $result;
    }

    /**
     * Send re-entry notification for a student
     * 
     * @param object $student Student object from database
     * @param string $log_time Timestamp of re-entry
     * @return array Result of SMS sending
     */
    public function sendReentryNotification($student, $log_time) {
        // Check if guardian number exists
        if (empty($student->guardian_contact)) {
            $this->logSMS(
                $student->student_id,
                '',
                'Re-entry notification - No guardian number found',
                'Failed',
                'Failed: No guardian contact number available for this student'
            );
            return [
                'success' => false,
                'error' => 'No guardian contact number available for this student.'
            ];
        }

        // Generate message
        $student_name = trim($student->first_name);
        $time = $this->formatTime($log_time);
        $message = $this->getReentryMessage($student_name, $time);

        // Send SMS
        $result = $this->sendSMS($student->guardian_contact, $message);

        // Log to database with detailed error message
        $status = $result['success'] ? ($this->sms_mode === 'mock' ? 'Simulated' : 'Sent') : 'Failed';
        $error_msg = $result['success'] ? null : (isset($result['error']) ? $result['error'] : 'SMS gateway connection failed - Gateway may be disconnected or unreachable');
        $this->logSMS($student->student_id, $student->guardian_contact, $message, $status, $error_msg);

        return $result;
    }

    /**
     * Set SMS mode (mock or gateway)
     * 
     * @param string $mode 'mock' or 'gateway'
     */
    public function setMode($mode) {
        $this->sms_mode = $mode;
    }
}

