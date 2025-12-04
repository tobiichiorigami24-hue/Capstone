<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class StudentInfo extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Student_model');
        $this->load->library(['session', 'form_validation']);
        $this->load->helper(['url', 'form']);
    }

    public function index()
    {
        $data['students'] = $this->Student_model->get_all_students();
        $this->load->view('studentinfo/index', $data);
    }

    public function edit($student_id)
    {
        $data['student'] = $this->Student_model->get_student_by_id($student_id);
        if (!$data['student']) {
            show_404();
        }
        $this->load->view('studentinfo/edit', $data);
    }

    public function update()
    {
        // Validation Rules
        $this->form_validation->set_rules('first_name', 'First Name', 'required|min_length[2]|max_length[50]|regex_match[/^[A-Za-z\s]+$/]');
        $this->form_validation->set_rules('middle_name', 'Middle Name', 'trim|max_length[50]|regex_match[/^[A-Za-z\s]*$/]');
        $this->form_validation->set_rules('last_name', 'Last Name', 'required|min_length[2]|max_length[50]|regex_match[/^[A-Za-z\s]+$/]');
        $this->form_validation->set_rules('suffix', 'Suffix', 'min_length[1]|max_length[20]|regex_match[/^[A-Za-z\s]*$/]');
        $this->form_validation->set_rules('grade_level', 'Grade Level', 'required');
        $this->form_validation->set_rules('grade', 'Grade', 'required');
        $this->form_validation->set_rules('section', 'Section', 'required');
        $this->form_validation->set_rules('rfid_code', 'RFID Code', 'required|numeric|min_length[3]|max_length[20]');
        $this->form_validation->set_rules('school_year', 'School Year', 'required|regex_match[/^\d{4}-\d{4}$/]');
        $this->form_validation->set_rules('guardian_first_name', 'Guardian First Name', 'required|min_length[2]|max_length[50]|regex_match[/^[A-Za-z\s]+$/]');
        $this->form_validation->set_rules('guardian_middle_name', 'Guardian Middle Name', 'trim|max_length[50]|regex_match[/^[A-Za-z\s]*$/]');
        $this->form_validation->set_rules('guardian_last_name', 'Guardian Last Name', 'required|min_length[2]|max_length[50]|regex_match[/^[A-Za-z\s]+$/]');
        $this->form_validation->set_rules('guardian_suffix', 'Guardian Suffix', 'min_length[1]|max_length[20]|regex_match[/^[A-Za-z\s]*$/]');
        $this->form_validation->set_rules('guardian_relationship', 'Guardian Relationship', 'required|min_length[2]|max_length[50]|regex_match[/^[A-Za-z\s]+$/]');
        $this->form_validation->set_rules('guardian_contact', 'Guardian Contact', 'required|exact_length[11]|numeric|regex_match[/^09\d{9}$/]');

        $student_id = $this->input->post('student_id');
        
        // Check for duplicate RFID code (excluding current student)
        $rfid_code = trim($this->input->post('rfid_code'));
        
        // Validate RFID code format (numbers only)
        if (!ctype_digit($rfid_code)) {
            $this->session->set_flashdata('error', 'RFID code must contain numbers only.');
            $data['student'] = $this->Student_model->get_student_by_id($student_id);
            $this->load->view('studentinfo/edit', $data);
            return;
        }
        
        // Check if RFID exists in students table (excluding current student)
        $existing_student = $this->Student_model->is_rfid_exists($rfid_code, $student_id);
        if ($existing_student) {
            $this->session->set_flashdata('error', 'RFID Code already exists in students. Please use a different RFID code.');
            $data['student'] = $this->Student_model->get_student_by_id($student_id);
            $this->load->view('studentinfo/edit', $data);
            return;
        }
        
        // Check if RFID exists in visitors table
        if ($this->db->table_exists('visitors')) {
            $existing_visitor = $this->db->get_where('visitors', ['rfid_code' => $rfid_code])->row();
            if ($existing_visitor) {
                $this->session->set_flashdata('error', 'RFID Code already exists in visitors. Please use a different RFID code.');
                $data['student'] = $this->Student_model->get_student_by_id($student_id);
                $this->load->view('studentinfo/edit', $data);
                return;
            }
        }
        
        if ($this->form_validation->run() == FALSE) {
            // Reload edit form with validation errors
            $data['student'] = $this->Student_model->get_student_by_id($student_id);
            $this->load->view('studentinfo/edit', $data);
            return;
        }

        // Handle image update
        $image_name = null;
        $captured_image = $this->input->post('student_image_data');
        
        if (!empty($captured_image)) {
            $image_parts = explode(";base64,", $captured_image);
            if (count($image_parts) === 2) {
                $image_base64 = base64_decode($image_parts[1]);
                $file_name = uniqid('student_', true) . '.png';
                $upload_path = FCPATH . 'uploads/students/';

                if (!is_dir($upload_path)) {
                    mkdir($upload_path, 0777, true);
                }

                if (file_put_contents($upload_path . $file_name, $image_base64)) {
                    $image_name = $file_name;
                }
            }
        }

        // Prepare update data
        $data = [
            'first_name' => $this->input->post('first_name'),
            'middle_name' => $this->input->post('middle_name'),
            'last_name' => $this->input->post('last_name'),
            'suffix' => $this->input->post('suffix'),
            'grade_level' => $this->input->post('grade_level'),
            'grade' => $this->input->post('grade'),
            'section' => $this->input->post('section'),
            'rfid_code' => $rfid_code,
            'school_year' => $this->input->post('school_year'),
            'guardian_first_name' => $this->input->post('guardian_first_name'),
            'guardian_middle_name' => $this->input->post('guardian_middle_name'),
            'guardian_last_name' => $this->input->post('guardian_last_name'),
            'guardian_suffix' => $this->input->post('guardian_suffix'),
            'guardian_contact' => $this->input->post('guardian_contact'),
            'guardian_relationship' => $this->input->post('guardian_relationship')
        ];

        // Add image if new one was captured
        if ($image_name) {
            $data['student_image'] = $image_name;
        }

        // Update student
        if ($this->Student_model->update_student($student_id, $data)) {
            $this->session->set_flashdata('success', '✅ Student updated successfully!');
            
            // Redirect to StudentInfo with section details
            $grade_level = $this->input->post('grade_level');
            $grade = $this->input->post('grade');
            $section = $this->input->post('section');
            
            redirect('StudentInfo?level=' . urlencode($grade_level) . '&grade=' . urlencode($grade) . '&section=' . urlencode($section));
        } else {
            $this->session->set_flashdata('error', '❌ Failed to update student. Please try again.');
            redirect('StudentInfo');
        }
    }

    public function delete($student_id)
    {
        // Get student info before deleting (for redirect)
        $student = $this->Student_model->get_student_by_id($student_id);
        
        if ($this->Student_model->delete_student($student_id)) {
            $this->session->set_flashdata('success', '✅ Student deleted successfully!');
            
            // Redirect to the section where the student was
            if ($student) {
                redirect('StudentInfo?level=' . urlencode($student->grade_level) . 
                         '&grade=' . urlencode($student->grade) . 
                         '&section=' . urlencode($student->section));
            } else {
                redirect('StudentInfo');
            }
        } else {
            $this->session->set_flashdata('error', '❌ Failed to delete student. Please try again.');
            redirect('StudentInfo');
        }
    }

    /**
     * Check if Student ID or RFID Code already exists
     * Used for real-time validation during registration
     */
    public function check_duplicate()
    {
        $type = $this->input->post('type'); // 'student_id' or 'rfid_code'
        $value = $this->input->post('value');
        
        if (!$type || !$value) {
            echo json_encode(['exists' => false, 'error' => 'Invalid parameters']);
            return;
        }
        
        $exists = false;
        $message = '';
        
        if ($type === 'student_id') {
            // Format Student ID (add " - HF" suffix)
            $numeric_id = intval($value);
            $formatted_id = $numeric_id . ' - HF';
            
            $student = $this->Student_model->is_student_id_exists($formatted_id);
            if ($student) {
                $exists = true;
                $message = 'Student ID is already registered';
            }
        } elseif ($type === 'rfid_code') {
            $student = $this->Student_model->is_rfid_exists($value);
            if ($student) {
                $exists = true;
                $message = 'RFID Code is already registered';
            }
        }
        
        echo json_encode([
            'exists' => $exists,
            'message' => $message
        ]);
    }

    
}