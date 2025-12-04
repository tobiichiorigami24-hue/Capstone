<?php
class ExitLogs extends CI_Controller {

  public function __construct() {
    parent::__construct();
    $this->load->model('Student_model');
    $this->load->model('Exit_model');
    $this->load->helper('url');
    $this->load->library('Sms_helper');
  }

  public function index() {
    // load the scan-listener page
    $this->load->view('exitlogs/scan');
  }

  public function logs() {
    // Get all exit logs with student information
    $data['exits'] = $this->Exit_model->get_all_exits_with_student_info();
    $this->load->view('exitlogs/index', $data);
  }

  public function test() {
    // Simple test method to check if controller works
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'message' => 'ExitLogs controller is working']);
  }

  public function scan() {
    // Turn off error reporting to prevent HTML output
    error_reporting(0);
    ini_set('display_errors', 0);
    
    // Clear any output buffer
    if (ob_get_level()) {
      ob_clean();
    }
    
    $rfid_code = $this->input->post('rfid_code');
    if (!$rfid_code) {
        echo json_encode(['error' => 'No RFID code provided']);
        exit;
    }

    // Fetch student info
    $this->load->model('Student_model');
    $student = $this->Student_model->get_by_rfid($rfid_code);

    if (!$student) {
        // Log unauthorized attempt
        $this->load->database();
        $this->db->insert('unauthorized_attempts', [
            'rfid_code' => $rfid_code,
            'attempt_time' => date('Y-m-d H:i:s'),
            'reason' => 'RFID not registered'
        ]);
        
        // Log failed SMS attempt for unregistered RFID
        $this->sms_helper->logSMS('UNKNOWN', '', 'Unregistered RFID tapped', 'Failed');
        
        echo json_encode(['error' => 'Unauthorized login']);
        exit;
    }

    // Insert into exit_logs
    $this->load->model('Exit_model');
    $data = [
        'rfid_code' => $rfid_code,
        'exit_time' => date('Y-m-d H:i:s'),
        // Add other fields if needed
    ];
    $this->Exit_model->insert_exit($data);

    // Insert into students_logged_out if not already logged out today
    $this->load->database();
    $student_id = $student->student_id;
    $log_time = date('Y-m-d H:i:s');
    $log_date = date('Y-m-d');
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
        
        // Send SMS notification to parent/guardian (EXIT)
        $this->send_exit_sms($student, $log_time);
    }

    // Return student info for UI
    echo json_encode([
        'first_name' => $student->first_name,
        'last_name' => $student->last_name,
        'student_ids' => $student->student_ids,
        'grade' => $student->grade,
        'grade_level' => $student->grade_level,
        'section' => $student->section,
        'image' => base_url('uploads/students/' . $student->student_image)
    ]);
    exit;
}

/**
 * Send exit SMS notification to parent/guardian
 */
private function send_exit_sms($student, $log_time) {
    // Check if guardian number exists
    if (empty($student->guardian_contact)) {
        $this->sms_helper->logSMS(
            $student->student_id,
            '',
            'Exit notification - No guardian number found',
            'Failed'
        );
        return;
    }
    
    // Send exit notification using SMS helper
    $result = $this->sms_helper->sendExitNotification($student, $log_time);
    
    // Log errors if any
    if (!$result['success']) {
        error_log("Exit SMS notification failed for student ID {$student->student_id}: " . (isset($result['error']) ? $result['error'] : 'Unknown error'));
    }
}
}
