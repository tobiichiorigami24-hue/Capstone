<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cleanup extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Student_model');
    }

    /**
     * Clean up unregistered student logs from database
     * Removes ALL logs where RFID code doesn't match any current registered student
     * Only registered students' logs will remain in the database
     */
    public function unregistered_logs()
    {
        header('Content-Type: application/json');
        
        try {
            $deleted_count = 0;
            $details = [];
            
            // Get all current registered RFID codes
            $registered_rfids = $this->db->select('rfid_code')
                                        ->where('rfid_code IS NOT NULL')
                                        ->where("rfid_code != ''")
                                        ->get('students')
                                        ->result_array();
            
            $registered_rfid_list = array_column($registered_rfids, 'rfid_code');
            
            // Delete from topup_logs where RFID doesn't match any current student
            if ($this->db->table_exists('topup_logs')) {
                if (!empty($registered_rfid_list)) {
                    // Delete logs that don't have matching RFID in registered students
                    $this->db->where_not_in('rfid_code', $registered_rfid_list);
                } else {
                    // If no registered students, delete all logs
                    $this->db->where('rfid_code IS NOT NULL');
                }
                $this->db->delete('topup_logs');
                $topup_deleted = $this->db->affected_rows();
                $deleted_count += $topup_deleted;
                $details['topup_logs'] = $topup_deleted;
            }
            
            // Delete from exit_logs where RFID doesn't match any current student
            if ($this->db->table_exists('exit_logs')) {
                if (!empty($registered_rfid_list)) {
                    $this->db->where_not_in('rfid_code', $registered_rfid_list);
                } else {
                    $this->db->where('rfid_code IS NOT NULL');
                }
                $this->db->delete('exit_logs');
                $exit_deleted = $this->db->affected_rows();
                $deleted_count += $exit_deleted;
                $details['exit_logs'] = $exit_deleted;
            }
            
            // Delete SMS logs with UNKNOWN student_id or student_id not in registered students
            if ($this->db->table_exists('sms_logs')) {
                // Get valid student IDs from students table
                $valid_student_ids = $this->db->select('student_id')
                                            ->get('students')
                                            ->result_array();
                $valid_ids = array_column($valid_student_ids, 'student_id');
                
                // Delete UNKNOWN, empty, or NULL student_id
                $this->db->group_start()
                         ->where('student_id', 'UNKNOWN')
                         ->or_where('student_id', '')
                         ->or_where('student_id IS NULL')
                         ->group_end();
                $this->db->delete('sms_logs');
                $sms_unknown_deleted = $this->db->affected_rows();
                $deleted_count += $sms_unknown_deleted;
                
                // Also delete SMS logs where student_id doesn't exist in students table
                if (!empty($valid_ids)) {
                    $this->db->where_not_in('student_id', $valid_ids)
                             ->where('student_id IS NOT NULL')
                             ->where("student_id != ''")
                             ->where("student_id != 'UNKNOWN'");
                    $this->db->delete('sms_logs');
                    $sms_invalid_deleted = $this->db->affected_rows();
                    $deleted_count += $sms_invalid_deleted;
                    $details['sms_logs'] = $sms_unknown_deleted + $sms_invalid_deleted;
                } else {
                    $details['sms_logs'] = $sms_unknown_deleted;
                }
            }
            
            // Delete from students_logged where RFID doesn't match any current student
            if ($this->db->table_exists('students_logged')) {
                if (!empty($registered_rfid_list)) {
                    $this->db->where_not_in('rfid_code', $registered_rfid_list);
                } else {
                    $this->db->where('rfid_code IS NOT NULL');
                }
                $this->db->delete('students_logged');
                $logged_deleted = $this->db->affected_rows();
                $deleted_count += $logged_deleted;
                $details['students_logged'] = $logged_deleted;
            }
            
            // Delete from students_logged_out where RFID doesn't match any current student
            if ($this->db->table_exists('students_logged_out')) {
                if (!empty($registered_rfid_list)) {
                    $this->db->where_not_in('rfid_code', $registered_rfid_list);
                } else {
                    $this->db->where('rfid_code IS NOT NULL');
                }
                $this->db->delete('students_logged_out');
                $logged_out_deleted = $this->db->affected_rows();
                $deleted_count += $logged_out_deleted;
                $details['students_logged_out'] = $logged_out_deleted;
            }
            
            // Also delete logs where student_id doesn't exist in students table (for safety)
            if ($this->db->table_exists('students_logged')) {
                $valid_student_ids = $this->db->select('student_id')->get('students')->result_array();
                $valid_ids = array_column($valid_student_ids, 'student_id');
                
                if (!empty($valid_ids)) {
                    $this->db->where_not_in('student_id', $valid_ids)
                             ->where('student_id IS NOT NULL');
                    $this->db->delete('students_logged');
                    $deleted_count += $this->db->affected_rows();
                }
            }
            
            if ($this->db->table_exists('students_logged_out')) {
                $valid_student_ids = $this->db->select('student_id')->get('students')->result_array();
                $valid_ids = array_column($valid_student_ids, 'student_id');
                
                if (!empty($valid_ids)) {
                    $this->db->where_not_in('student_id', $valid_ids)
                             ->where('student_id IS NOT NULL');
                    $this->db->delete('students_logged_out');
                    $deleted_count += $this->db->affected_rows();
                }
            }
            
            echo json_encode([
                'success' => true,
                'message' => "Successfully deleted {$deleted_count} unregistered student log entries. Only registered students' logs remain.",
                'deleted_count' => $deleted_count,
                'details' => $details
            ]);
            
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Error cleaning up logs: ' . $e->getMessage(),
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Clean up unauthorized attempts (optional - for security logs)
     */
    public function unauthorized_attempts($days_old = 30)
    {
        header('Content-Type: application/json');
        
        try {
            if (!$this->db->table_exists('unauthorized_attempts')) {
                echo json_encode([
                    'success' => false,
                    'message' => 'unauthorized_attempts table does not exist'
                ]);
                return;
            }
            
            $cutoff_date = date('Y-m-d H:i:s', strtotime("-{$days_old} days"));
            
            $this->db->where('attempt_time <', $cutoff_date);
            $this->db->delete('unauthorized_attempts');
            
            $deleted_count = $this->db->affected_rows();
            
            echo json_encode([
                'success' => true,
                'message' => "Successfully deleted {$deleted_count} unauthorized attempts older than {$days_old} days",
                'deleted_count' => $deleted_count
            ]);
            
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Error cleaning up unauthorized attempts: ' . $e->getMessage(),
                'error' => $e->getMessage()
            ]);
        }
    }
}

