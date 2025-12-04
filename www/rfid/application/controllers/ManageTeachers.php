<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ManageTeachers extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Teacher_model');
        $this->load->library(['session', 'form_validation']);
        $this->load->helper(['url', 'form']);
        
        // Check if admin is logged in (you may need to adjust this based on your admin authentication)
        if (!$this->session->userdata('staff_id')) {
            redirect('StaffLogin');
        }
    }

    public function index()
    {
        // Get all teachers for display
        $data['teachers'] = $this->Teacher_model->get_all_teachers();
        $this->load->view('manageteachers/index', $data);
    }

    public function register_view()
    {
        $this->load->view('manageteachers/register_form');
    }
    
    public function register()
    {
        // Get form data
        $first_name = trim($this->input->post('first_name'));
        $middle_name = trim($this->input->post('middle_name'));
        $last_name = trim($this->input->post('last_name'));
        $username = trim($this->input->post('username'));
        $password = $this->input->post('password');
        $confirm_password = $this->input->post('confirm_password');
    
        // Validation
        if (empty($first_name) || empty($middle_name) || empty($last_name) || empty($username) || empty($password)) {
            $this->session->set_flashdata('error', 'All required fields must be filled.');
            redirect('ManageTeachers/register_view');
            return;
        }

        // Validate name fields (letters only)
        if (!preg_match('/^[a-zA-Z\s]+$/', $first_name)) {
            $this->session->set_flashdata('error', 'First name can only contain letters.');
            redirect('ManageTeachers/register_view');
            return;
        }

        if (!preg_match('/^[a-zA-Z\s]+$/', $middle_name)) {
            $this->session->set_flashdata('error', 'Middle name can only contain letters.');
            redirect('ManageTeachers/register_view');
            return;
        }

        if (!preg_match('/^[a-zA-Z\s]+$/', $last_name)) {
            $this->session->set_flashdata('error', 'Last name can only contain letters.');
            redirect('ManageTeachers/register_view');
            return;
        }

        // Validate username (alphanumeric and underscore only)
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
            $this->session->set_flashdata('error', 'Username can only contain letters, numbers, and underscores.');
            redirect('ManageTeachers/register_view');
            return;
        }
    
        if ($password !== $confirm_password) {
            $this->session->set_flashdata('error', 'Passwords do not match.');
            redirect('ManageTeachers/register_view');
            return;
        }
    
        if (strlen($password) < 6) {
            $this->session->set_flashdata('error', 'Password must be at least 6 characters long.');
            redirect('ManageTeachers/register_view');
            return;
        }
    
        // Check if username already exists
        $existing_teacher = $this->Teacher_model->username_exists($username);
        if ($existing_teacher) {
            $this->session->set_flashdata('error', 'Username already exists. Please choose a different one.');
            redirect('ManageTeachers/register_view');
            return;
        }
    
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
        // Prepare data for insertion
        $data = array(
            'first_name' => $first_name,
            'middle_name' => $middle_name,
            'last_name' => $last_name,
            'username' => $username,
            'password' => $hashed_password,
            'status' => 'active'
        );
    
        // Insert into database
        if ($this->Teacher_model->create_teacher($data)) {
            $this->session->set_flashdata('success', 'Teacher account created successfully!');
            redirect('ManageTeachers');
        } else {
            $this->session->set_flashdata('error', 'Failed to create teacher account. Please try again.');
            redirect('ManageTeachers/register_view');
        }
    }

    public function edit($teacher_id)
    {
        $data['teacher'] = $this->Teacher_model->get_teacher_by_id($teacher_id);
        if (!$data['teacher']) {
            $this->session->set_flashdata('error', 'Teacher not found.');
            redirect('ManageTeachers');
        }
        $this->load->view('manageteachers/edit_form', $data);
    }

    public function update($teacher_id)
    {
        $first_name = trim($this->input->post('first_name'));
        $middle_name = trim($this->input->post('middle_name'));
        $last_name = trim($this->input->post('last_name'));
        $username = trim($this->input->post('username'));
        $password = $this->input->post('password');
        $status = $this->input->post('status');

        // Basic validation
        if (empty($first_name) || empty($middle_name) || empty($last_name) || empty($username)) {
            $this->session->set_flashdata('error', 'All required fields must be filled.');
            redirect('ManageTeachers/edit/' . $teacher_id);
            return;
        }

        // Validate name fields
        if (!preg_match('/^[a-zA-Z\s]+$/', $first_name) || 
            !preg_match('/^[a-zA-Z\s]+$/', $middle_name) || 
            !preg_match('/^[a-zA-Z\s]+$/', $last_name)) {
            $this->session->set_flashdata('error', 'Names can only contain letters.');
            redirect('ManageTeachers/edit/' . $teacher_id);
            return;
        }

        // Validate username
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
            $this->session->set_flashdata('error', 'Username can only contain letters, numbers, and underscores.');
            redirect('ManageTeachers/edit/' . $teacher_id);
            return;
        }

        // Check if username exists for other teachers
        $existing_teacher = $this->Teacher_model->username_exists($username);
        if ($existing_teacher && $existing_teacher->teacher_id != $teacher_id) {
            $this->session->set_flashdata('error', 'Username already exists. Please choose a different one.');
            redirect('ManageTeachers/edit/' . $teacher_id);
            return;
        }

        // Prepare data
        $data = array(
            'first_name' => $first_name,
            'middle_name' => $middle_name,
            'last_name' => $last_name,
            'username' => $username,
            'status' => $status
        );

        // Update password if provided
        if (!empty($password)) {
            if (strlen($password) < 6) {
                $this->session->set_flashdata('error', 'Password must be at least 6 characters long.');
                redirect('ManageTeachers/edit/' . $teacher_id);
                return;
            }
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        // Update teacher
        if ($this->Teacher_model->update_teacher($teacher_id, $data)) {
            $this->session->set_flashdata('success', 'Teacher information updated successfully!');
            redirect('ManageTeachers');
        } else {
            $this->session->set_flashdata('error', 'Failed to update teacher information.');
            redirect('ManageTeachers/edit/' . $teacher_id);
        }
    }

    public function delete($teacher_id)
    {
        // Hard delete - permanently delete the teacher
        if ($this->Teacher_model->delete_teacher($teacher_id)) {
            $this->session->set_flashdata('success', 'Teacher account deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete teacher account.');
        }
        
        redirect('ManageTeachers');
    }

    public function activate($teacher_id)
    {
        $data = array('status' => 'active');
        
        if ($this->Teacher_model->update_teacher($teacher_id, $data)) {
            $this->session->set_flashdata('success', 'Teacher account activated successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to activate teacher account.');
        }
        
        redirect('ManageTeachers');
    }
}
