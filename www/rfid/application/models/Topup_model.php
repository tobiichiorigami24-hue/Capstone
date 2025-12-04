<?php
date_default_timezone_set('Asia/Manila');

class Topup_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database(); // ✅ this is the key part you're missing
    }

    public function insert_topup($data) {
        return $this->db->insert('topup_logs', $data);
    }

    public function get_all_topups_with_student_info() {
        // Check if snapshot columns exist in topup_logs
        $has_snapshot = $this->db->field_exists('first_name', 'topup_logs');
        
        if ($has_snapshot) {
            // Use stored snapshot information (prioritize stored old info)
            $this->db->select('topup_logs.*, 
                              COALESCE(topup_logs.first_name, students.first_name) as first_name,
                              COALESCE(topup_logs.last_name, students.last_name) as last_name,
                              COALESCE(topup_logs.student_ids, students.student_ids) as student_ids,
                              COALESCE(topup_logs.grade_level, students.grade_level) as grade_level,
                              COALESCE(topup_logs.grade, students.grade) as grade,
                              COALESCE(topup_logs.section, students.section) as section,
                              COALESCE(topup_logs.student_image, students.student_image) as student_image');
        } else {
            // Fallback to join if snapshot columns don't exist
            $this->db->select('topup_logs.*, students.first_name, students.last_name, students.student_ids, students.grade_level, students.grade, students.section, students.student_image');
        }
        
        $this->db->from('topup_logs');
        $this->db->join('students', 'topup_logs.rfid_code = students.rfid_code', 'inner'); // Use INNER JOIN to only show logs with matching current students
        $this->db->order_by('topup_logs.topup_time', 'DESC');
        $results = $this->db->get()->result();
        
        return $results;
    }

    public function get_recent_scans($limit = 10) {
        // Check if snapshot columns exist in topup_logs
        $has_snapshot = $this->db->field_exists('first_name', 'topup_logs');
        
        if ($has_snapshot) {
            // Use stored snapshot information (prioritize stored old info)
            $this->db->select('topup_logs.*, 
                              COALESCE(topup_logs.first_name, students.first_name) as first_name,
                              COALESCE(topup_logs.last_name, students.last_name) as last_name,
                              COALESCE(topup_logs.grade_level, students.grade_level) as grade_level,
                              COALESCE(topup_logs.grade, students.grade) as grade,
                              COALESCE(topup_logs.section, students.section) as section,
                              COALESCE(topup_logs.student_image, students.student_image) as student_image,
                              COALESCE(topup_logs.student_ids, students.student_ids) as student_ids');
        } else {
            // Fallback to join if snapshot columns don't exist
            $this->db->select('topup_logs.*, 
                              students.first_name, 
                              students.last_name, 
                              students.grade_level, 
                              students.grade, 
                              students.section, 
                              students.student_image,
                              students.student_ids');
        }
        
        $this->db->from('topup_logs');
        $this->db->join('students', 'topup_logs.rfid_code = students.rfid_code', 'inner'); // Use INNER JOIN to only show logs with matching current students
        
        $this->db->order_by('topup_logs.topup_time', 'DESC');
        $this->db->limit($limit);
        $results = $this->db->get()->result();
        
        return $results;
    }
}
