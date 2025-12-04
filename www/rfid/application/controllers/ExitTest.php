<?php
class ExitTest extends CI_Controller {

  public function scan() {
    $rfid_code = $this->input->post('rfid_code');
    if (!$rfid_code) {
        echo json_encode(['error' => 'No RFID code provided']);
        exit;
    }

    // Try to get real student data
    $this->load->model('Student_model');
    $student = $this->Student_model->get_by_rfid($rfid_code);
    
    if (!$student) {
        // No student found
        echo json_encode(['error' => 'Unauthorized login']);
        exit;
    }
    
    if ($student) {
        // Try to save to exit_logs table
        try {
            $this->load->model('Exit_model');
            $this->load->database();
            
            $this->Exit_model->insert_exit([
                'rfid_code' => $rfid_code,
                'exit_time' => date('Y-m-d H:i:s'),
            ]);
        } catch (Exception $e) {
            // Continue even if database fails
        }

        // Insert into students_logged_out if not already logged out today (like TopupLogs does for entries)
        try {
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
            }
        } catch (Exception $e) {
            // Continue even if database fails
        }

        // Return real student data
        echo json_encode([
            'first_name' => $student->first_name,
            'last_name' => $student->last_name,
            'student_ids' => $student->student_ids,
            'grade' => $student->grade,
            'grade_level' => $student->grade_level,
            'section' => $student->section,
            'image' => 'http://localhost:81/rfid/uploads/students/' . $student->student_image
        ]);
    } else {
        // No student found
        echo json_encode(['error' => 'Unauthorized login']);
    }
    exit;
  }
}
