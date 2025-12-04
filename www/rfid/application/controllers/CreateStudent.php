<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CreateStudent extends CI_Controller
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
        $this->load->view('createstudent/index');
    }

    public function add()
    {
        // ✅ Validation Rules
        $this->form_validation->set_rules('student_ids', 'Student ID', 'required|numeric|exact_length[4]');
        $this->form_validation->set_rules('rfid_code', 'RFID Code', 'required|numeric|min_length[3]|max_length[20]');
        $this->form_validation->set_rules('first_name', 'First Name', 'required|min_length[2]|max_length[50]|regex_match[/^[A-Za-z\s]+$/]');
        $this->form_validation->set_rules('middle_name', 'Middle Name', 'trim|max_length[50]|regex_match[/^[A-Za-z\s]*$/]');
        $this->form_validation->set_rules('last_name', 'Last Name', 'required|min_length[2]|max_length[50]|regex_match[/^[A-Za-z\s]+$/]');
        $this->form_validation->set_rules('suffix', 'Suffix', 'min_length[1]|max_length[20]|regex_match[/^[A-Za-z\s]*$/]');
        $this->form_validation->set_rules('grade_level', 'Grade Level', 'required|in_list[Elementary,Junior High School,Senior High School]');
        $this->form_validation->set_rules('grade', 'Grade', 'required');
        $this->form_validation->set_rules('section', 'Section', 'required');
        $this->form_validation->set_rules('guardian_first_name', 'Guardian First Name', 'required|min_length[2]|max_length[50]|regex_match[/^[A-Za-z\s]+$/]');
        $this->form_validation->set_rules('guardian_middle_name', 'Guardian Middle Name', 'trim|max_length[50]|regex_match[/^[A-Za-z\s]*$/]');
        $this->form_validation->set_rules('guardian_last_name', 'Guardian Last Name', 'required|min_length[2]|max_length[50]|regex_match[/^[A-Za-z\s]+$/]');
        $this->form_validation->set_rules('guardian_suffix', 'Guardian Suffix', 'min_length[1]|max_length[20]|regex_match[/^[A-Za-z\s]*$/]');
        $this->form_validation->set_rules('guardian_relationship', 'Guardian Relationship', 'required|min_length[2]|max_length[50]|regex_match[/^[A-Za-z\s]+$/]');
        $this->form_validation->set_rules('guardian_contact', 'Guardian Contact', 'required|exact_length[11]|numeric|regex_match[/^09\d{9}$/]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('validation_errors', validation_errors());
            $this->session->set_flashdata('old_input', $this->input->post());
            redirect('CreateStudent');
            return;
        }

        // ✅ Handle Camera Image (Base64)
        $image_name = null;
        $captured_image = $this->input->post('captured_image');

        if (empty($captured_image)) {
            $this->session->set_flashdata('error', 'Student photo is required. Please capture an image using the camera.');
            $this->session->set_flashdata('old_input', $this->input->post());
            redirect('CreateStudent');
            return;
        }

        $image_parts = explode(";base64,", $captured_image);
        if (count($image_parts) !== 2) {
            $this->session->set_flashdata('error', 'Invalid image format. Please recapture.');
            $this->session->set_flashdata('old_input', $this->input->post());
            redirect('CreateStudent');
            return;
        }

        $image_base64 = base64_decode($image_parts[1]);
        $file_name = uniqid('student_', true) . '.png';
        $upload_path = FCPATH . 'uploads/students/';

        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, true);
        }

        if (!file_put_contents($upload_path . $file_name, $image_base64)) {
            $this->session->set_flashdata('error', 'Failed to save image. Please try again.');
            $this->session->set_flashdata('old_input', $this->input->post());
            redirect('CreateStudent');
            return;
        }

        $image_name = $file_name;

        // ✅ Format Student ID
        $raw_id = $this->input->post('student_ids');
        $numeric_id = intval($raw_id);
        $formatted_id = $numeric_id . ' - HF';

        // ✅ Check duplicate RFID (numeric only)
        $rfid_code = trim($this->input->post('rfid_code'));

        // Double-check backend validation (redundant safety)
        if (!ctype_digit($rfid_code)) {
            $this->session->set_flashdata('error', 'RFID code must contain numbers only.');
            $this->session->set_flashdata('old_input', $this->input->post());
            redirect('CreateStudent');
            return;
        }

        // Check if RFID already exists in students table
        if ($this->db->get_where('students', ['rfid_code' => $rfid_code])->row()) {
            $this->session->set_flashdata('error', 'RFID Code already exists in students. Please use a different RFID code.');
            $this->session->set_flashdata('old_input', $this->input->post());
            redirect('CreateStudent');
            return;
        }

        // Check if RFID already exists in visitors table
        if ($this->db->table_exists('visitors')) {
            if ($this->db->get_where('visitors', ['rfid_code' => $rfid_code])->row()) {
                $this->session->set_flashdata('error', 'RFID Code already exists in visitors. Please use a different RFID code.');
                $this->session->set_flashdata('old_input', $this->input->post());
                redirect('CreateStudent');
                return;
            }
        }

        // ✅ Auto-increment Student ID if exists
        while ($this->db->get_where('students', ['student_ids' => $formatted_id])->row()) {
            $numeric_id++;
            $formatted_id = $numeric_id . ' - HF';
        }

        if ($formatted_id !== $raw_id . ' - HF') {
            $this->session->set_flashdata('info', 'Student ID exists. Auto-assigned new ID: ' . $formatted_id);
        }

        // ✅ Prepare Data
        $data = [
            'student_ids'      => $formatted_id,
            'rfid_code'        => $rfid_code,
            'first_name'       => $this->input->post('first_name'),
            'middle_name'      => $this->input->post('middle_name'),
            'last_name'        => $this->input->post('last_name'),
            'suffix'           => $this->input->post('suffix'),
            'grade_level'      => $this->input->post('grade_level'),
            'grade'            => $this->input->post('grade'),
            'section'          => $this->input->post('section'),
            'guardian_first_name' => $this->input->post('guardian_first_name'),
            'guardian_middle_name' => $this->input->post('guardian_middle_name'),
            'guardian_last_name' => $this->input->post('guardian_last_name'),
            'guardian_suffix'  => $this->input->post('guardian_suffix'),
            'guardian_contact' => $this->input->post('guardian_contact'),
            'guardian_relationship' => $this->input->post('guardian_relationship'),
            'student_image'    => $image_name,
            'created_at'       => date('Y-m-d H:i:s')
        ];

        // ✅ Insert into DB
        if ($this->Student_model->insert_student($data)) {
            $this->session->set_flashdata('success', '✅ Student registered successfully! Student ID: ' . $formatted_id);
            
            // Redirect to StudentInfo with section details
            $grade_level = $this->input->post('grade_level');
            $grade = $this->input->post('grade');
            $section = $this->input->post('section');
            
            redirect('StudentInfo?level=' . urlencode($grade_level) . '&grade=' . urlencode($grade) . '&section=' . urlencode($section));
        } else {
            $this->session->set_flashdata('error', '❌ Failed to register student. Please try again.');
            redirect('CreateStudent');
        }
    }

    public function update() {}
    public function delete() {}
}
