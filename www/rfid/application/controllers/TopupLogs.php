<?php
class TopupLogs extends CI_Controller {

  public function __construct() {
    parent::__construct();
    $this->load->model('Student_model');
    $this->load->model('Topupp_model');
    $this->load->helper('url');
    $this->load->library('Sms_helper');
    $this->load->database();
  }
  
  /**
   * Direct database logging for SMS attempts - bypasses SMS helper if it fails
   * This ensures all SMS attempts are logged even if the SMS helper has issues
   */
  private function log_sms_direct($student_id, $phone_number, $message, $status = 'Failed', $error_msg = null) {
    try {
      // Verify database connection
      if (!$this->db->conn_id) {
        error_log("TopupLogs: Database connection not available!");
        $this->load->database();
      }
      
      // Verify table exists
      if (!$this->db->table_exists('sms_logs')) {
        error_log("TopupLogs: ERROR - sms_logs table does not exist!");
        return false;
      }
      
      $insert_data = [
        'student_id' => $student_id,
        'phone_number' => $phone_number ? $phone_number : '',
        'message' => $message,
        'success' => ($status === 'Sent' || $status === 'Simulated') ? 1 : 0,
        'error_message' => $error_msg ? $error_msg : (($status === 'Failed') ? 'SMS sending failed' : null),
        'sent_at' => date('Y-m-d H:i:s'),
        'provider' => 'gateway'
      ];
      
      error_log("TopupLogs: Attempting to insert SMS log - Data: " . json_encode($insert_data));
      
      $result = $this->db->insert('sms_logs', $insert_data);
      
      if ($result) {
        $insert_id = $this->db->insert_id();
        error_log("TopupLogs: Direct SMS log inserted successfully - ID: {$insert_id}, Student ID: {$student_id}, Status: {$status}");
        
        // Verify it was inserted
        $verify = $this->db->where('id', $insert_id)->get('sms_logs')->row();
        if ($verify) {
          error_log("TopupLogs: Verified SMS log exists in database - ID: {$insert_id}");
        } else {
          error_log("TopupLogs: WARNING - SMS log insert returned success but record not found!");
        }
        return true;
      } else {
        error_log("TopupLogs: Database insert returned false - no error thrown but insert failed");
        $db_error = $this->db->error();
        error_log("TopupLogs: Database error: " . json_encode($db_error));
        return false;
      }
    } catch (Exception $e) {
      error_log("TopupLogs: Exception in log_sms_direct - Message: " . $e->getMessage());
      error_log("TopupLogs: Exception in log_sms_direct - Trace: " . $e->getTraceAsString());
      
      // Try one more time with raw SQL as last resort
      try {
        $this->load->database();
        $sql = "INSERT INTO sms_logs (student_id, phone_number, message, success, error_message, sent_at, provider) VALUES (?, ?, ?, ?, ?, NOW(), 'gateway')";
        $this->db->query($sql, [
          $student_id,
          $phone_number ? $phone_number : '',
          $message,
          ($status === 'Sent' || $status === 'Simulated') ? 1 : 0,
          $error_msg ? $error_msg : (($status === 'Failed') ? 'SMS sending failed' : null)
        ]);
        error_log("TopupLogs: SMS log inserted using raw SQL fallback");
        return true;
      } catch (Exception $e2) {
        error_log("TopupLogs: Raw SQL fallback also failed: " . $e2->getMessage());
        return false;
      }
    }
  }

  public function index() {
    // load the scan-listener page
    $this->load->view('topuplogs/scan');
  }

  public function scan() {
    $rfid_code = $this->input->post('rfid_code');
    if (!$rfid_code) {
        echo json_encode(['error' => 'No RFID code provided']);
        return;
    }

    // Fetch student info FIRST - optimize this query
    $this->load->model('Student_model');
    $student = $this->Student_model->get_by_rfid($rfid_code);
    
    // Debug: Log student retrieval
    error_log("TopupLogs: Student retrieved - " . ($student ? "YES (ID: {$student->student_id})" : "NO"));
    if ($student) {
        error_log("TopupLogs: Student guardian_contact: " . (isset($student->guardian_contact) ? $student->guardian_contact : 'NOT SET'));
    }

    if (!$student) {
        // Check if RFID belongs to a visitor
        try {
            $this->load->model('Visitor_model');
            $visitor = $this->Visitor_model->get_by_rfid($rfid_code);
            
            if ($visitor && $visitor->status === 'active') {
                // Return visitor response
                echo json_encode([
                    'type' => 'visitor',
                    'visitor_name' => $visitor->visitor_name,
                    'message' => 'Welcome, Visitor'
                ]);
                return;
            }
        } catch (Exception $e) {
            // If visitor check fails, continue to unauthorized
            error_log("TopupLogs: Visitor check error - " . $e->getMessage());
        }
        
        // Log unauthorized attempt (non-blocking, minimal operations)
        $this->load->database();
        @$this->db->insert('unauthorized_attempts', [
            'rfid_code' => $rfid_code,
            'attempt_time' => date('Y-m-d H:i:s'),
            'reason' => 'RFID not registered'
        ]);
        
        @$this->sms_helper->logSMS('UNKNOWN', '', 'Unregistered RFID tapped', 'Failed', 'Failed: RFID code not registered in system');
        
        echo json_encode(['error' => 'Unauthorized login']);
        return;
    }

    // Return student info IMMEDIATELY - no delay!
    $response = [
        'first_name' => $student->first_name,
        'last_name' => $student->last_name,
        'student_ids' => $student->student_ids,
        'grade' => $student->grade,
        'grade_level' => $student->grade_level,
        'section' => $student->section,
        'image' => base_url('uploads/students/' . $student->student_image)
    ];
    
    // Get time-based Entry/Exit settings BEFORE sending response
    // This ensures we can log SMS attempts even if connection closes
    $this->load->database();
    $grade_level = $student->grade_level;
    $current_time = date('H:i:s');
    $log_time = date('Y-m-d H:i:s');
    $log_date = date('Y-m-d');
    $student_id = $student->student_id;
    
    // Get Time In/Time Out settings for this grade level
    $grade_level_normalized = strtolower(str_replace(' ', '_', $grade_level));
    $time_in_key = 'time_in_' . $grade_level_normalized;
    $time_out_key = 'time_out_' . $grade_level_normalized;
    
    try {
        $time_in_setting = $this->db->where('setting_key', $time_in_key)->get('sms_settings')->row();
        $time_out_setting = $this->db->where('setting_key', $time_out_key)->get('sms_settings')->row();
    } catch (Exception $e) {
        error_log("Error getting time settings: " . $e->getMessage());
        $time_in_setting = null;
        $time_out_setting = null;
    }
    
    $time_in = $time_in_setting ? $time_in_setting->setting_value : '07:00';
    $time_out = $time_out_setting ? $time_out_setting->setting_value : '15:00';
    
    // Convert time strings to comparable format (HH:MM:SS)
    $time_in_seconds = strtotime($time_in);
    $time_out_seconds = strtotime($time_out);
    $current_time_seconds = strtotime($current_time);
    
    // Determine SMS action: 'none', 'entry', 'exit', or 'reentry'
    $sms_action = 'none';
    $is_reentry = false;
    $exists = false; // Initialize variable
    
    // Check if current time is before Time Out
    if ($current_time_seconds < $time_out_seconds) {
        // Before Time Out: Check if this is first entry of the day (send Entry SMS)
        $exists = $this->db->where('student_id', $student_id)
                          ->where('log_date', $log_date)
                          ->count_all_results('students_logged');
        
        if (!$exists) {
            // First tap of the day - Send Entry SMS
            $this->db->insert('students_logged', [
                'student_id' => $student_id,
                'rfid_code' => $rfid_code,
                'log_time' => $log_time,
                'log_date' => $log_date
            ]);
            
            // Always send Entry SMS for first tap of the day (before time out)
            // Check if entry SMS was already sent today to avoid duplicates
            $entry_sms_sent = $this->db->where('student_id', $student_id)
                                      ->where('DATE(sent_at)', $log_date)
                                      ->where('message LIKE', '%ENTERED%')
                                      ->count_all_results('sms_logs');
            
            if ($entry_sms_sent == 0) {
                // First entry of the day - send Entry SMS
                $sms_action = 'entry';
                error_log("TopupLogs: ✅ First tap of day detected for student ID {$student_id} - will send Entry SMS");
                error_log("TopupLogs: Entry SMS count for today: {$entry_sms_sent}");
            } else {
                error_log("TopupLogs: ⚠️ Entry SMS already sent today for student ID {$student_id} - skipping (count: {$entry_sms_sent})");
            }
        } else {
            error_log("TopupLogs: Student ID {$student_id} already logged today - no Entry SMS");
        }
    } else {
        // After Time Out: Determine if Exit or Re-entry based on tap count after time out
        $time_out_datetime = $log_date . ' ' . $time_out . ':00';
        
        // Count how many RFID taps happened after time out BEFORE this current tap
        // We need to count from BOTH topup_logs (re-entries) AND exit_logs (exits)
        // We count BEFORE inserting to get accurate count
        $taps_in_topup = $this->db->where('rfid_code', $rfid_code)
                                  ->where('DATE(topup_time)', $log_date)
                                  ->where('topup_time >=', $time_out_datetime)
                                  ->where('topup_time <', $log_time)
                                  ->count_all_results('topup_logs');
        
        $taps_in_exit = 0;
        if ($this->db->table_exists('exit_logs')) {
            $taps_in_exit = $this->db->where('rfid_code', $rfid_code)
                                    ->where('DATE(exit_time)', $log_date)
                                    ->where('exit_time >=', $time_out_datetime)
                                    ->where('exit_time <', $log_time)
                                    ->count_all_results('exit_logs');
        }
        
        $taps_before_current = $taps_in_topup + $taps_in_exit;
        
        error_log("TopupLogs: Taps after time out ({$time_out_datetime}) BEFORE current tap for student ID {$student_id}: {$taps_before_current}");
        
        // taps_before_current = 0 means this is the 1st tap after time out = Exit SMS
        // taps_before_current = 1 means this is the 2nd tap after time out = Re-entry SMS
        // taps_before_current = 2 means this is the 3rd tap after time out = Exit SMS
        // And so on...
        if ($taps_before_current % 2 == 0) {
            // Even count (0, 2, 4...) = This is 1st, 3rd, 5th tap = Exit SMS
            $sms_action = 'exit';
            error_log("TopupLogs: ✅ Exit SMS will be sent (this is tap #" . ($taps_before_current + 1) . " after time out)");
        } else {
            // Odd count (1, 3, 5...) = This is 2nd, 4th, 6th tap = Re-entry SMS
            $sms_action = 'reentry';
            $is_reentry = true;
            error_log("TopupLogs: ✅ Re-entry SMS will be sent (this is tap #" . ($taps_before_current + 1) . " after time out)");
        }
        
        // Track in students_logged_out for exit tracking (only on first exit)
        if ($this->db->table_exists('students_logged_out') && $sms_action === 'exit' && $taps_before_current == 0) {
            $exists = $this->db->where('student_id', $student_id)
                              ->where('log_date', $log_date)
                              ->count_all_results('students_logged_out');
            
            if (!$exists) {
                $this->db->insert('students_logged_out', [
                    'student_id' => $student_id,
                    'rfid_code' => $rfid_code,
                    'log_time' => $log_time,
                    'log_date' => $log_date
                ]);
            }
        }
    }
    
    // Note: SMS logging will be handled by the SMS helper functions
    // No need to pre-log here to avoid duplicates
    error_log("TopupLogs: SMS action determined: '{$sms_action}' for student ID {$student_id}");
    error_log("TopupLogs: Student guardian_contact: " . (isset($student->guardian_contact) ? $student->guardian_contact : 'NOT SET'));
    
    // Insert into appropriate log table based on action
    // Entry and Re-entry go to topup_logs, Exit goes to exit_logs
    if ($sms_action === 'exit') {
        // Insert into exit_logs for exit taps
        $this->load->model('Exit_model');
        try {
            $this->Exit_model->insert_exit([
                'rfid_code' => $rfid_code,
                'exit_time' => date('Y-m-d H:i:s'),
            ]);
            error_log("TopupLogs: ✅ Exit tap logged to exit_logs");
        } catch (Exception $e) {
            error_log("Error inserting exit log: " . $e->getMessage());
        }
    } else {
        // Insert into topup_logs for entry and re-entry taps
        $this->load->model('Topup_model');
        try {
            $this->Topup_model->insert_topup([
                'rfid_code' => $rfid_code,
                'topup_time' => date('Y-m-d H:i:s'),
            ]);
            error_log("TopupLogs: ✅ " . ($sms_action === 'entry' ? 'Entry' : 'Re-entry') . " tap logged to topup_logs");
        } catch (Exception $e) {
            error_log("Error inserting topup log: " . $e->getMessage());
        }
    }
    
    // Send SMS based on action BEFORE sending response (to ensure it executes)
    error_log("TopupLogs: SMS Action determined: {$sms_action} for student ID {$student_id} at {$log_time}");
    error_log("TopupLogs: About to call SMS function for action: {$sms_action}");
    
    if ($sms_action === 'entry') {
        error_log("TopupLogs: ✅ Calling send_entry_sms for student ID {$student_id}");
        $this->send_entry_sms($student, $log_time);
    } elseif ($sms_action === 'exit') {
        error_log("TopupLogs: ✅ Calling send_exit_sms for student ID {$student_id}");
        $this->send_exit_sms($student, $log_time);
    } elseif ($sms_action === 'reentry') {
        error_log("TopupLogs: ✅ Calling send_reentry_sms for student ID {$student_id}");
        $this->send_reentry_sms($student, $log_time);
    } else {
        error_log("TopupLogs: ⚠️ No SMS action (sms_action = '{$sms_action}') for student ID {$student_id} - SMS will NOT be sent");
    }
    
    // Send response AFTER SMS attempt (to ensure SMS is sent)
    echo json_encode($response);
    
    // Fast close connection so browser gets response immediately
    // Note: SMS should already be sent/attempted by this point
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    }
}

/**
 * Send entry SMS notification to parent/guardian
 */
private function send_entry_sms($student, $log_time) {
    // Debug: Log student object details
    error_log("SMS Entry: Student object received - ID: " . (isset($student->student_id) ? $student->student_id : 'NOT SET'));
    error_log("SMS Entry: Guardian contact value: " . (isset($student->guardian_contact) ? $student->guardian_contact : 'NOT SET'));
    error_log("SMS Entry: Guardian contact empty check: " . (empty($student->guardian_contact) ? 'YES' : 'NO'));
    
    // Check if guardian number exists
    if (empty($student->guardian_contact)) {
        error_log("SMS Entry: No guardian contact for student ID {$student->student_id} - logging failed attempt");
        try {
            $this->sms_helper->logSMS(
                $student->student_id,
                '',
                'Entry notification - No guardian number found',
                'Failed',
                'Failed: No guardian contact number available for this student'
            );
            error_log("SMS Entry: Failed attempt logged to database");
        } catch (Exception $e) {
            error_log("SMS Entry Log Error: " . $e->getMessage());
            error_log("SMS Entry: Attempting direct database log");
            // Direct database logging as fallback
            $this->log_sms_direct(
                $student->student_id,
                '',
                'Entry notification - No guardian number found',
                'Failed',
                'Failed: No guardian contact number available for this student'
            );
        }
        return;
    }
    
    // Log attempt with full details
    error_log("SMS Entry: Attempting to send SMS to {$student->guardian_contact} for student {$student->student_id} at {$log_time}");
    error_log("SMS Entry: SMS Helper loaded: " . (isset($this->sms_helper) ? 'YES' : 'NO'));
    
    // Send entry notification using SMS helper - wrap in try-catch to ensure logging
    try {
        error_log("SMS Entry: Calling sendEntryNotification...");
        $result = $this->sms_helper->sendEntryNotification($student, $log_time);
        error_log("SMS Entry: sendEntryNotification returned: " . json_encode($result));
        
        // Log result (SMS helper already logged to database)
        if (isset($result['success']) && $result['success']) {
            error_log("SMS Entry: ✅ Successfully sent to {$student->guardian_contact} for student {$student->student_id}");
        } else {
            $error_msg = isset($result['error']) ? $result['error'] : 'Unknown error';
            error_log("SMS Entry: ❌ Failed for student ID {$student->student_id}: {$error_msg}");
            error_log("SMS Entry: Full result: " . json_encode($result));
            // Note: SMS helper's logSMS already logged the attempt, no need to log again
        }
    } catch (Exception $e) {
        // If SMS helper throws exception, log it manually
        error_log("SMS Entry Exception: " . $e->getMessage());
        error_log("SMS Entry: Exception trace: " . $e->getTraceAsString());
        
        // Direct database logging as backup
        try {
            $student_name = trim($student->first_name);
            $time = date('g:i A', strtotime($log_time));
            $message = "Good day! Your child, {$student_name}, has ENTERED Holy Family Academy at {$time}. - HFA";
            
            error_log("SMS Entry: Attempting to log failed SMS via SMS helper...");
            // Try SMS helper first with detailed error message
            $this->sms_helper->logSMS(
                $student->student_id,
                $student->guardian_contact,
                $message,
                'Failed',
                'Failed: Exception occurred - ' . $e->getMessage()
            );
            error_log("SMS Entry: Failed attempt logged via SMS helper");
        } catch (Exception $log_error) {
            error_log("SMS Entry Log Error (SMS Helper): " . $log_error->getMessage());
            error_log("SMS Entry: Attempting direct database log...");
            
            // If SMS helper logging fails, use direct database logging
            $student_name = trim($student->first_name);
            $time = date('g:i A', strtotime($log_time));
            $message = "Good day! Your child, {$student_name}, has ENTERED Holy Family Academy at {$time}. - HFA";
            $this->log_sms_direct($student->student_id, $student->guardian_contact, $message, 'Failed', $e->getMessage());
            error_log("SMS Entry: Failed attempt logged via direct database");
        }
    }
}

/**
 * Send exit SMS notification to parent/guardian
 */
private function send_exit_sms($student, $log_time) {
    // Check if guardian number exists
    if (empty($student->guardian_contact)) {
        try {
            $this->sms_helper->logSMS(
                $student->student_id,
                '',
                'Exit notification - No guardian number found',
                'Failed',
                'Failed: No guardian contact number available for this student'
            );
        } catch (Exception $e) {
            error_log("SMS Exit Log Error: " . $e->getMessage());
        }
        error_log("SMS Exit: No guardian contact for student ID {$student->student_id}");
        return;
    }
    
    // Log attempt
    error_log("SMS Exit: Attempting to send SMS to {$student->guardian_contact} for student {$student->student_id}");
    
    // Send exit notification using SMS helper - wrap in try-catch to ensure logging
    try {
        $result = $this->sms_helper->sendExitNotification($student, $log_time);
        
        // Log result (SMS helper already logged to database)
        if ($result['success']) {
            error_log("SMS Exit: Successfully sent to {$student->guardian_contact} for student {$student->student_id}");
        } else {
            $error_msg = isset($result['error']) ? $result['error'] : 'Unknown error';
            error_log("SMS Exit: Failed for student ID {$student->student_id}: {$error_msg}");
            error_log("SMS Exit: Full result: " . json_encode($result));
            // Note: SMS helper's logSMS already logged the attempt, no need to log again
        }
    } catch (Exception $e) {
        // If SMS helper throws exception, log it manually
        error_log("SMS Exit Exception: " . $e->getMessage());
        error_log("SMS Exit: Exception trace: " . $e->getTraceAsString());
        
        // Direct database logging as backup
        try {
            $student_name = trim($student->first_name);
            $time = date('g:i A', strtotime($log_time));
            $message = "Good day! Your child, {$student_name}, has EXITED Holy Family Academy at {$time}. - HFA";
            
            // Try SMS helper first with detailed error message
            $this->sms_helper->logSMS(
                $student->student_id,
                $student->guardian_contact,
                $message,
                'Failed',
                'Failed: Exception occurred - ' . $e->getMessage()
            );
        } catch (Exception $log_error) {
            error_log("SMS Exit Log Error (SMS Helper): " . $log_error->getMessage());
            
            // If SMS helper logging fails, use direct database logging
            $student_name = trim($student->first_name);
            $time = date('g:i A', strtotime($log_time));
            $message = "Good day! Your child, {$student_name}, has EXITED Holy Family Academy at {$time}. - HFA";
            $this->log_sms_direct($student->student_id, $student->guardian_contact, $message, 'Failed', $e->getMessage());
        }
    }
}

/**
 * Send re-entry SMS notification to parent/guardian
 */
private function send_reentry_sms($student, $log_time) {
    // Check if guardian number exists
    if (empty($student->guardian_contact)) {
        try {
            $this->sms_helper->logSMS(
                $student->student_id,
                '',
                'Re-entry notification - No guardian number found',
                'Failed',
                'Failed: No guardian contact number available for this student'
            );
        } catch (Exception $e) {
            error_log("SMS Re-entry Log Error: " . $e->getMessage());
        }
        error_log("SMS Re-entry: No guardian contact for student ID {$student->student_id}");
        return;
    }
    
    // Log attempt
    error_log("SMS Re-entry: Attempting to send SMS to {$student->guardian_contact} for student {$student->student_id}");
    
    // Send re-entry notification using SMS helper - wrap in try-catch to ensure logging
    try {
        $result = $this->sms_helper->sendReentryNotification($student, $log_time);
        
        // Log result (SMS helper already logged to database)
        if ($result['success']) {
            error_log("SMS Re-entry: Successfully sent to {$student->guardian_contact} for student {$student->student_id}");
        } else {
            $error_msg = isset($result['error']) ? $result['error'] : 'Unknown error';
            error_log("SMS Re-entry: Failed for student ID {$student->student_id}: {$error_msg}");
            error_log("SMS Re-entry: Full result: " . json_encode($result));
            // Note: SMS helper's logSMS already logged the attempt, no need to log again
        }
    } catch (Exception $e) {
        // If SMS helper throws exception, log it manually
        error_log("SMS Re-entry Exception: " . $e->getMessage());
        error_log("SMS Re-entry: Exception trace: " . $e->getTraceAsString());
        
        // Direct database logging as backup
        try {
            $student_name = trim($student->first_name);
            $time = date('g:i A', strtotime($log_time));
            $message = "Good day! Your child, {$student_name}, has RE-ENTERED Holy Family Academy at {$time}. - HFA";
            
            // Try SMS helper first with detailed error message
            $this->sms_helper->logSMS(
                $student->student_id,
                $student->guardian_contact,
                $message,
                'Failed',
                'Failed: Exception occurred - ' . $e->getMessage()
            );
        } catch (Exception $log_error) {
            error_log("SMS Re-entry Log Error (SMS Helper): " . $log_error->getMessage());
            
            // If SMS helper logging fails, use direct database logging
            $student_name = trim($student->first_name);
            $time = date('g:i A', strtotime($log_time));
            $message = "Good day! Your child, {$student_name}, has RE-ENTERED Holy Family Academy at {$time}. - HFA";
            $this->log_sms_direct($student->student_id, $student->guardian_contact, $message, 'Failed', $e->getMessage());
        }
    }
}
}
