<?php
class Topupp_model extends CI_Model {
  public function __construct() {
    parent::__construct();
    $this->load->database();
  }

  /** Insert a new top-up log */
  public function insert_entry($rfid_code) {
    // Changed table name from entry_logs → topup_logs
    return $this->db->insert('topup_logs', ['rfid_code' => $rfid_code]);
  }

  /** (Optional) fetch recent top-up logs */
  public function get_recent_entries($limit = 50) {
    return $this->db
                ->order_by('topup_time', 'DESC') // updated column
                ->limit($limit)
                ->get('topup_logs') // updated table
                ->result();
  }

  /** Fetch logs with optional filters and student join */
  public function get_logs($filters = [], $limit = 200, $offset = 0) {
    // Check if snapshot columns exist in topup_logs
    $has_snapshot = $this->db->field_exists('first_name', 'topup_logs');
    
    if ($has_snapshot) {
      // Use stored snapshot information (prioritize stored old info)
      $this->db->select('
        topup_logs.rfid_code, 
        topup_logs.topup_time, 
        COALESCE(topup_logs.student_ids, students.student_ids) as student_ids, 
        COALESCE(topup_logs.first_name, students.first_name) as first_name, 
        students.middle_name, 
        COALESCE(topup_logs.last_name, students.last_name) as last_name, 
        COALESCE(topup_logs.grade_level, students.grade_level) as grade_level, 
        COALESCE(topup_logs.grade, students.grade) as grade, 
        COALESCE(topup_logs.section, students.section) as section,
        COALESCE(topup_logs.student_image, students.student_image) as student_image
      ');
    } else {
      // Fallback to join if snapshot columns don't exist
      $this->db->select('
        topup_logs.rfid_code, 
        topup_logs.topup_time, 
        students.student_ids, 
        students.first_name, 
        students.middle_name, 
        students.last_name, 
        students.grade_level, 
        students.grade, 
        students.section,
        students.student_image
      ');
    }
    
    $this->db->from('topup_logs'); // ✅ updated table
    $this->db->join('students', 'students.rfid_code = topup_logs.rfid_code', 'inner'); // Use INNER JOIN to only show logs with matching current students

    // Filter by name (first, middle, last)
    if (!empty($filters['name'])) {
      $name = $filters['name'];
      $this->db->group_start()
               ->like('students.first_name', $name)
               ->or_like('students.middle_name', $name)
               ->or_like('students.last_name', $name)
               ->group_end();
    }

    // Filter by grade level
    if (!empty($filters['grade_level'])) {
      $this->db->where('students.grade_level', $filters['grade_level']);
    }

    // Filter by grade
    if (!empty($filters['grade'])) {
      $this->db->where('students.grade', $filters['grade']);
    }

    // Filter by section
    if (!empty($filters['section'])) {
      $this->db->where('students.section', $filters['section']);
    }

    // Filter by date
    if (!empty($filters['date'])) {
      // Expecting format YYYY-MM-DD
      $this->db->where('DATE(topup_logs.topup_time) =', $filters['date']);
    }

    // Sort by newest first
    $this->db->order_by('topup_logs.topup_time', 'DESC');

    // Apply limit and offset
    if ($limit) {
      $this->db->limit($limit, $offset);
    }

    $results = $this->db->get()->result();
    
    // For records without student info (old RFID), look up from historical logs
    foreach ($results as $result) {
      if (empty($result->first_name) && !empty($result->rfid_code)) {
        // Try to find student_id from students_logged
        $logged_student = $this->db->where('rfid_code', $result->rfid_code)
                                  ->order_by('log_time', 'DESC')
                                  ->limit(1)
                                  ->get('students_logged')
                                  ->row();
        
        if ($logged_student && !empty($logged_student->student_id)) {
          // Get student info by student_id
          $old_student = $this->db->where('student_id', $logged_student->student_id)
                                 ->get('students')
                                 ->row();
          
          if ($old_student) {
            $result->first_name = $old_student->first_name;
            $result->middle_name = $old_student->middle_name;
            $result->last_name = $old_student->last_name;
            $result->student_ids = $old_student->student_ids;
            $result->grade_level = $old_student->grade_level;
            $result->grade = $old_student->grade;
            $result->section = $old_student->section;
            $result->student_image = $old_student->student_image;
          }
        }
      }
    }
    
    return $results;
  }
}
