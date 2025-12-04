<?php
class Staff_model extends CI_Model
{
    public function check_login($username, $password)
    {
        $this->db->where('username', $username);
        $query = $this->db->get('staff_users'); // Querying from staff_users table
        $user = $query->row();

        if ($user && password_verify($password, $user->password)) {
            return $user;
        }
        return false;
    }

    public function create_staff($data) 
    {
        return $this->db->insert('staff_users', $data); // Inserting into staff_users table
    }

    public function username_exists($username)
    {
        $this->db->where('username', $username);
        $query = $this->db->get('staff_users');
        return $query->num_rows() > 0;
    }

    public function teacher_id_exists($teacher_id)
    {
        $this->db->where('teacher_id', $teacher_id);
        $query = $this->db->get('staff_users');
        return $query->num_rows() > 0;
    }

    public function rfid_identifier_exists($rfid_identifier)
    {
        $this->db->where('rfid_identifier', $rfid_identifier);
        $query = $this->db->get('staff_users');
        return $query->num_rows() > 0;
    }
}
