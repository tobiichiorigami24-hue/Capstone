<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Teacher_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Create a new teacher account
     */
    public function create_teacher($data)
    {
        return $this->db->insert('teachers', $data);
    }

    /**
     * Check if username already exists
     * Returns the teacher object if exists, false otherwise
     */
    public function username_exists($username)
    {
        $this->db->where('username', $username);
        $query = $this->db->get('teachers');
        if ($query->num_rows() > 0) {
            return $query->row();
        }
        return false;
    }

    /**
     * Check teacher login credentials
     */
    public function check_login($username, $password)
    {
        $this->db->where('username', $username);
        $this->db->where('status', 'active');
        $query = $this->db->get('teachers');
        
        if ($query->num_rows() == 1) {
            $teacher = $query->row();
            if (password_verify($password, $teacher->password)) {
                return $teacher;
            }
        }
        return false;
    }

    /**
     * Get teacher by ID
     */
    public function get_teacher_by_id($teacher_id)
    {
        $this->db->where('teacher_id', $teacher_id);
        $query = $this->db->get('teachers');
        return $query->row();
    }

    /**
     * Get all teachers (active and inactive)
     */
    public function get_all_teachers()
    {
        $this->db->order_by('last_name', 'ASC');
        $query = $this->db->get('teachers');
        return $query->result();
    }

    /**
     * Update teacher information
     */
    public function update_teacher($teacher_id, $data)
    {
        $this->db->where('teacher_id', $teacher_id);
        return $this->db->update('teachers', $data);
    }

    /**
     * Delete teacher (hard delete - permanently remove from database)
     */
    public function delete_teacher($teacher_id)
    {
        $this->db->where('teacher_id', $teacher_id);
        return $this->db->delete('teachers');
    }
}

