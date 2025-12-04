<?php
class Student_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();  
    }
    
    public function insert_student($data)
    {
        return $this->db->insert('students', $data);
    }

    public function get_all_students()
    {
        // Get ALL students regardless of status for Student Information page
        // This includes active, graduated, and any other status
        return $this->db->get('students')->result();
    }

    public function get_student_by_id($id) 
    {
        return $this->db->get_where('students', ['student_id' => $id])->row();
    }
    
    public function update_student($id, $data) 
    {
        $this->db->where('student_id', $id);
        return $this->db->update('students', $data);
    }
    
    public function delete_student($id) 
    {
        $this->db->where('student_id', $id);
        return $this->db->delete('students');
    }

    public function get_by_rfid($rfid_code) 
    {
        return $this->db
                    ->get_where('students', ['rfid_code' => $rfid_code])
                    ->row();
    }

    public function get_students_by_section($section) 
    {
        return $this->db->get_where('students', ['section' => $section])->result();
    }

    // NEW METHODS ADDED FOR BETTER FUNCTIONALITY
    
    /**
     * Get students by grade level
     */
    public function get_students_by_grade_level($grade_level)
    {
        return $this->db->get_where('students', ['grade_level' => $grade_level])->result();
    }
    
    /**
     * Get students by grade
     */
    public function get_students_by_grade($grade)
    {
        return $this->db->get_where('students', ['grade' => $grade])->result();
    }
    
    /**
     * Check if RFID code already exists (for update)
     */
    public function is_rfid_exists($rfid_code, $exclude_student_id = null)
    {
        $this->db->where('rfid_code', $rfid_code);
        if ($exclude_student_id) {
            $this->db->where('student_id !=', $exclude_student_id);
        }
        return $this->db->get('students')->row();
    }
    
    /**
     * Check if student ID already exists (for update)
     */
    public function is_student_id_exists($student_ids, $exclude_student_id = null)
    {
        $this->db->where('student_ids', $student_ids);
        if ($exclude_student_id) {
            $this->db->where('student_id !=', $exclude_student_id);
        }
        return $this->db->get('students')->row();
    }
    
    /**
     * Get student count by section
     */
    public function get_student_count_by_section($section)
    {
        $this->db->where('section', $section);
        $this->db->from('students');
        return $this->db->count_all_results();
    }
    
    /**
     * Get student count by grade level
     */
    public function get_student_count_by_grade_level($grade_level)
    {
        $this->db->where('grade_level', $grade_level);
        $this->db->from('students');
        return $this->db->count_all_results();
    }
    
    /**
     * Search students by multiple criteria
     */
    public function search_students($search_term)
    {
        $this->db->like('first_name', $search_term);
        $this->db->or_like('last_name', $search_term);
        $this->db->or_like('student_ids', $search_term);
        $this->db->or_like('rfid_code', $search_term);
        $this->db->or_like('guardian_name', $search_term);
        $this->db->or_like('section', $search_term);
        return $this->db->get('students')->result();
    }
    
    /**
     * Get all unique sections
     */
    public function get_all_sections()
    {
        $this->db->distinct();
        $this->db->select('section');
        $this->db->where('section IS NOT NULL');
        $this->db->where("section != ''");
        return $this->db->get('students')->result();
    }
    
    /**
     * Get all unique grade levels
     */
    public function get_all_grade_levels()
    {
        $this->db->distinct();
        $this->db->select('grade_level');
        $this->db->where('grade_level IS NOT NULL');
        $this->db->where("grade_level != ''");
        return $this->db->get('students')->result();
    }
    
    /**
     * Get students with pagination
     */
    public function get_students_paginated($limit, $offset)
    {
        $this->db->limit($limit, $offset);
        return $this->db->get('students')->result();
    }
    
    /**
     * Get total student count
     */
    public function get_total_students()
    {
        return $this->db->count_all('students');
    }

    /**
     * Count all students
     */
    public function count_all_students()
    {
        return $this->db->count_all('students');
    }

    /**
     * Count students by grade level
     */
    public function count_by_grade_level($grade_level)
    {
        $this->db->where('grade_level', $grade_level);
        return $this->db->count_all_results('students');
    }

    /**
     * Get recent students (for dashboard)
     */
    public function get_recent_students($limit = 10)
    {
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get('students');
        return $query->result();
    }
}