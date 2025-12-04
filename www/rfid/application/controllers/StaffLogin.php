<?php
class StaffLogin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Staff_model');
        $this->load->model('Teacher_model');
        $this->load->library('session');
        $this->load->database();
    }

    public function index()
    {
        $this->load->view('stafflogin/staff_auth');
    }

    public function login()
    {
        $username = trim($this->input->post('username'));
        $password = $this->input->post('password');
        $login_type = $this->input->post('login_type'); // 'staff' or 'teacher'

        if (empty($username) || empty($password)) {
            // Show error in the correct box based on which form was submitted
            if ($login_type === 'teacher') {
                $this->session->set_flashdata('teacher_error', 'Please enter username and password');
            } else {
                $this->session->set_flashdata('error', 'Please enter username and password');
            }
            redirect('StaffLogin');
            return;
        }

        // If submitted from Teacher Portal
        if ($login_type === 'teacher') {
            // Try teacher login
            $teacher = $this->Teacher_model->check_login($username, $password);
            
            if ($teacher) {
                $this->session->set_userdata([
                    'teacher_id' => $teacher->teacher_id,
                    'user_type' => 'teacher',
                    'username' => $teacher->username,
                    'first_name' => $teacher->first_name,
                    'last_name' => $teacher->last_name
                ]);
                redirect('TeacherAccess');
            } else {
                // Show error in Teacher Portal
                $this->session->set_flashdata('teacher_error', 'Invalid username or password');
                redirect('StaffLogin');
            }
        } 
        // If submitted from Staff Login
        else {
            // Try staff login
            $staff = $this->Staff_model->check_login($username, $password);

            if ($staff) {
                $this->session->set_userdata([
                    'staff_id' => $staff->id,
                    'user_type' => 'staff',
                    'username' => $staff->username
                ]);
                redirect('Dashboard');
            } else {
                // Show error in Staff box
                $this->session->set_flashdata('error', 'Invalid username or password');
                redirect('StaffLogin');
            }
        }
    }

    public function register_view() {
        $this->load->view('stafflogin/register_form');
    }
    
    // Teacher forgot password handler
    public function teacher_reset_password() {
        $username = trim($this->input->post('username'));
        $new_password = $this->input->post('new_password');
        $confirm_password = $this->input->post('confirm_password');

        // Basic validation
        if (empty($username) || empty($new_password) || empty($confirm_password)) {
            $this->session->set_flashdata('teacher_error', 'Please fill in all fields.');
            redirect('StaffLogin');
            return;
        }

        if ($new_password !== $confirm_password) {
            $this->session->set_flashdata('teacher_error', 'Passwords do not match.');
            redirect('StaffLogin');
            return;
        }

        if (strlen($new_password) < 6) {
            $this->session->set_flashdata('teacher_error', 'Password must be at least 6 characters.');
            redirect('StaffLogin');
            return;
        }

        // Check teacher exists
        if (!$this->Teacher_model->username_exists($username)) {
            $this->session->set_flashdata('teacher_error', 'Username not found.');
            redirect('StaffLogin');
            return;
        }

        // Hash and update
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $this->db->where('username', $username);
        $updated = $this->db->update('teachers', ['password' => $hashed]);

        if ($updated) {
            $this->session->set_flashdata('teacher_success', 'Password updated successfully. You can now login.');
        } else {
            $this->session->set_flashdata('teacher_error', 'Failed to update password. Please try again.');
        }
        redirect('StaffLogin');
    }
    
    public function register() {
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
            redirect('StaffLogin/register_view');
            return;
        }

        // Validate name fields (letters only)
        if (!preg_match('/^[a-zA-Z\s]+$/', $first_name)) {
            $this->session->set_flashdata('error', 'First name can only contain letters.');
            redirect('StaffLogin/register_view');
            return;
        }

        if (!preg_match('/^[a-zA-Z\s]+$/', $middle_name)) {
            $this->session->set_flashdata('error', 'Middle name can only contain letters.');
            redirect('StaffLogin/register_view');
            return;
        }

        if (!preg_match('/^[a-zA-Z\s]+$/', $last_name)) {
            $this->session->set_flashdata('error', 'Last name can only contain letters.');
            redirect('StaffLogin/register_view');
            return;
        }

        // Validate username (alphanumeric and underscore only)
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
            $this->session->set_flashdata('error', 'Username can only contain letters, numbers, and underscores.');
            redirect('StaffLogin/register_view');
            return;
        }
    
        if ($password !== $confirm_password) {
            $this->session->set_flashdata('error', 'Passwords do not match.');
            redirect('StaffLogin/register_view');
            return;
        }
    
        if (strlen($password) < 6) {
            $this->session->set_flashdata('error', 'Password must be at least 6 characters long.');
            redirect('StaffLogin/register_view');
            return;
        }
    
        // Check if username already exists
        if ($this->Teacher_model->username_exists($username)) {
            $this->session->set_flashdata('error', 'Username already exists. Please choose a different one.');
            redirect('StaffLogin/register_view');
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
            $this->session->set_flashdata('teacher_success', 'Teacher account created successfully! You can now login with your credentials.');
            redirect('StaffLogin');
        } else {
            $this->session->set_flashdata('error', 'Failed to create teacher account. Please try again.');
            redirect('StaffLogin/register_view');
        }
    }
    
    
}
