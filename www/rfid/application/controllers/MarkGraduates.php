<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MarkGraduates extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Student_model');
        $this->load->library(['session', 'form_validation']);
        $this->load->helper(['url', 'form']);
        
        // Check if admin is logged in
        if (!$this->session->userdata('staff_id')) {
            redirect('StaffLogin');
        }
    }

    /**
     * Main page - shows students ready to graduate
     */
    public function index()
    {
        // Check if archive system is set up
        $has_status_column = $this->db->field_exists('status', 'students');
        if (!$has_status_column) {
            $this->session->set_flashdata('error', 'Archive system not set up yet. Please run SetupArchive first.');
            redirect('SetupArchive');
        }
        
        // Get filter parameters
        $grade_level = $this->input->get('grade_level');
        $grade = $this->input->get('grade');
        $section = $this->input->get('section');
        
        // Get active students (not yet graduated)
        $this->db->where('status', 'active');
        if ($grade_level) {
            $this->db->where('grade_level', $grade_level);
        }
        if ($grade) {
            $this->db->where('grade', $grade);
        }
        if ($section) {
            $this->db->where('section', $section);
        }
        $this->db->order_by('grade_level', 'ASC');
        $this->db->order_by('grade', 'ASC');
        $this->db->order_by('section', 'ASC');
        $this->db->order_by('last_name', 'ASC');
        
        $data['students'] = $this->db->get('students')->result();
        
        // Get statistics
        $data['total_active'] = $this->db->where('status', 'active')->count_all_results('students');
        $data['total_graduated'] = $this->db->where('status', 'graduated')->count_all_results('students');
        
        // Get counts by grade level
        $this->db->select('grade_level, COUNT(*) as count');
        $this->db->where('status', 'active');
        $this->db->group_by('grade_level');
        $data['by_grade_level'] = $this->db->get('students')->result();
        
        // Get unique grade levels, grades, sections for filters
        $this->db->distinct();
        $this->db->select('grade_level');
        $this->db->where('status', 'active');
        $this->db->where('grade_level IS NOT NULL');
        $this->db->where("grade_level != ''");
        $data['grade_levels'] = $this->db->get('students')->result();
        
        // Get all grades and sections grouped by grade level (for instant filtering)
        $data['grades_by_level'] = $this->get_all_grades_by_level();
        $data['sections_by_level_grade'] = $this->get_all_sections_by_level_grade();
        
        $data['filters'] = [
            'grade_level' => $grade_level,
            'grade' => $grade,
            'section' => $section
        ];
        
        $this->load->view('markgraduates/index', $data);
    }

    /**
     * Get available grades for a grade level (AJAX endpoint)
     */
    public function get_grades()
    {
        $grade_level = $this->input->get('grade_level');
        $grades = $this->get_available_grades($grade_level);
        echo json_encode($grades);
    }

    /**
     * Get available sections for a grade level and grade (AJAX endpoint)
     */
    public function get_sections()
    {
        $grade_level = $this->input->get('grade_level');
        $grade = $this->input->get('grade');
        $sections = $this->get_available_sections($grade_level, $grade);
        echo json_encode($sections);
    }

    /**
     * Get available grades for dropdown filter
     */
    private function get_available_grades($grade_level = '')
    {
        $grades = [];
        
        $this->db->distinct();
        $this->db->select('grade');
        $this->db->where('status', 'active');
        $this->db->where('grade IS NOT NULL');
        $this->db->where("grade != ''");
        if (!empty($grade_level)) {
            $this->db->where('grade_level', $grade_level);
        }
        $this->db->order_by('grade', 'ASC');
        $result = $this->db->get('students')->result();
        
        foreach ($result as $row) {
            if (!empty($row->grade)) {
                $grades[] = $row->grade;
            }
        }
        
        // Sort grades naturally (Grade 1, Grade 2, ..., Grade 12)
        usort($grades, function($a, $b) {
            preg_match('/(\d+)/', $a, $matches_a);
            preg_match('/(\d+)/', $b, $matches_b);
            $num_a = isset($matches_a[1]) ? (int)$matches_a[1] : 999;
            $num_b = isset($matches_b[1]) ? (int)$matches_b[1] : 999;
            return $num_a <=> $num_b;
        });
        
        return $grades;
    }

    /**
     * Get available sections for dropdown filter
     */
    private function get_available_sections($grade_level = '', $grade = '')
    {
        $sections = [];
        
        $this->db->distinct();
        $this->db->select('section');
        $this->db->where('status', 'active');
        $this->db->where('section IS NOT NULL');
        $this->db->where("section != ''");
        if (!empty($grade_level)) {
            $this->db->where('grade_level', $grade_level);
        }
        if (!empty($grade)) {
            $this->db->where('grade', $grade);
        }
        $this->db->order_by('section', 'ASC');
        $result = $this->db->get('students')->result();
        
        foreach ($result as $row) {
            if (!empty($row->section)) {
                $sections[] = $row->section;
            }
        }
        
        sort($sections);
        return $sections;
    }

    /**
     * Get all grades grouped by grade level (for instant client-side filtering)
     */
    private function get_all_grades_by_level()
    {
        $grades_by_level = [];
        
        $this->db->distinct();
        $this->db->select('grade_level, grade');
        $this->db->where('status', 'active');
        $this->db->where('grade_level IS NOT NULL');
        $this->db->where("grade_level != ''");
        $this->db->where('grade IS NOT NULL');
        $this->db->where("grade != ''");
        $this->db->order_by('grade_level', 'ASC');
        $this->db->order_by('grade', 'ASC');
        $result = $this->db->get('students')->result();
        
        foreach ($result as $row) {
            if (!empty($row->grade_level) && !empty($row->grade)) {
                if (!isset($grades_by_level[$row->grade_level])) {
                    $grades_by_level[$row->grade_level] = [];
                }
                if (!in_array($row->grade, $grades_by_level[$row->grade_level])) {
                    $grades_by_level[$row->grade_level][] = $row->grade;
                }
            }
        }
        
        // Sort grades naturally within each level
        foreach ($grades_by_level as $level => $grades) {
            usort($grades_by_level[$level], function($a, $b) {
                preg_match('/(\d+)/', $a, $matches_a);
                preg_match('/(\d+)/', $b, $matches_b);
                $num_a = isset($matches_a[1]) ? (int)$matches_a[1] : 999;
                $num_b = isset($matches_b[1]) ? (int)$matches_b[1] : 999;
                return $num_a <=> $num_b;
            });
        }
        
        return $grades_by_level;
    }

    /**
     * Get all sections grouped by grade level and grade (for instant client-side filtering)
     */
    private function get_all_sections_by_level_grade()
    {
        $sections_by_level_grade = [];
        
        $this->db->distinct();
        $this->db->select('grade_level, grade, section');
        $this->db->where('status', 'active');
        $this->db->where('grade_level IS NOT NULL');
        $this->db->where("grade_level != ''");
        $this->db->where('grade IS NOT NULL');
        $this->db->where("grade != ''");
        $this->db->where('section IS NOT NULL');
        $this->db->where("section != ''");
        $this->db->order_by('grade_level', 'ASC');
        $this->db->order_by('grade', 'ASC');
        $this->db->order_by('section', 'ASC');
        $result = $this->db->get('students')->result();
        
        foreach ($result as $row) {
            if (!empty($row->grade_level) && !empty($row->grade) && !empty($row->section)) {
                $key = $row->grade_level . '|' . $row->grade;
                if (!isset($sections_by_level_grade[$key])) {
                    $sections_by_level_grade[$key] = [];
                }
                if (!in_array($row->section, $sections_by_level_grade[$key])) {
                    $sections_by_level_grade[$key][] = $row->section;
                }
            }
        }
        
        // Sort sections alphabetically within each level-grade combination
        foreach ($sections_by_level_grade as $key => $sections) {
            sort($sections_by_level_grade[$key]);
        }
        
        return $sections_by_level_grade;
    }

    /**
     * Mark students as graduated
     */
    public function mark_graduated()
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }
        
        $student_ids = $this->input->post('student_ids');
        $graduation_year = $this->input->post('graduation_year');
        $graduation_date = $this->input->post('graduation_date');
        $grade_level = $this->input->post('grade_level');
        
        // Debug logging
        log_message('debug', 'Mark Graduated - Student IDs: ' . print_r($student_ids, true));
        log_message('debug', 'Mark Graduated - Graduation Year: ' . $graduation_year);
        log_message('debug', 'Mark Graduated - Graduation Date: ' . $graduation_date);
        log_message('debug', 'Mark Graduated - Grade Level: ' . $grade_level);
        
        if (empty($student_ids) || !is_array($student_ids)) {
            $this->session->set_flashdata('error', 'No students selected.');
            redirect('ArchiveLogs');
        }
        
        if (empty($graduation_year)) {
            $graduation_year = date('Y');
        }
        
        if (empty($graduation_date)) {
            $graduation_date = date('Y-m-d');
        }
        
        // Start transaction
        $this->db->trans_start();
        
        $marked_count = 0;
        $entry_logs_count = 0;
        $exit_logs_count = 0;
        
        foreach ($student_ids as $student_id) {
            // Get student info
            $student = $this->Student_model->get_student_by_id($student_id);
            if (!$student) continue;
            
            // Mark student as graduated
            $this->db->where('student_id', $student_id);
            $this->db->update('students', [
                'status' => 'graduated',
                'graduation_year' => $graduation_year,
                'graduation_date' => $graduation_date,
                'archived_at' => date('Y-m-d H:i:s')
            ]);
            
            // Archive entry logs - get by RFID code
            $this->db->where('rfid_code', $student->rfid_code);
            $entry_logs = $this->db->get('topup_logs')->result();
            
            foreach ($entry_logs as $log) {
                // Extract date and time from topup_time (datetime field)
                $log_datetime = $log->topup_time;
                $log_date = date('Y-m-d', strtotime($log_datetime));
                $log_time = date('H:i:s', strtotime($log_datetime));
                
                // Check if already archived
                $this->db->where('rfid_code', $student->rfid_code);
                $this->db->where('log_date', $log_date);
                $this->db->where('log_time', $log_time);
                $exists = $this->db->get('topup_logs_archive')->row();
                
                if (!$exists) {
                    $archive_data = [
                        'rfid_code' => $log->rfid_code,
                        'student_id' => $student_id,
                        'first_name' => $log->first_name ?? $student->first_name,
                        'last_name' => $log->last_name ?? $student->last_name,
                        'grade_level' => $log->grade_level ?? $student->grade_level,
                        'grade' => $log->grade ?? $student->grade,
                        'section' => $log->section ?? $student->section,
                        'student_ids' => $log->student_ids ?? $student->student_ids,
                        'student_image' => $log->student_image ?? $student->student_image,
                        'log_time' => $log_time,
                        'log_date' => $log_date,
                        'graduation_year' => $graduation_year,
                        'school_year' => date('Y', strtotime($log_datetime))
                    ];
                    $this->db->insert('topup_logs_archive', $archive_data);
                    $entry_logs_count++;
                }
            }
            
            // Archive exit logs - get by RFID code
            $this->db->where('rfid_code', $student->rfid_code);
            $exit_logs = $this->db->get('exit_logs')->result();
            
            foreach ($exit_logs as $log) {
                // Extract date and time from exit_time (datetime field)
                $log_datetime = $log->exit_time;
                $log_date = date('Y-m-d', strtotime($log_datetime));
                $log_time = date('H:i:s', strtotime($log_datetime));
                
                // Check if already archived
                $this->db->where('rfid_code', $student->rfid_code);
                $this->db->where('log_date', $log_date);
                $this->db->where('log_time', $log_time);
                $exists = $this->db->get('exit_logs_archive')->row();
                
                if (!$exists) {
                    $archive_data = [
                        'rfid_code' => $log->rfid_code,
                        'student_id' => $student_id,
                        'first_name' => $log->first_name ?? $student->first_name,
                        'last_name' => $log->last_name ?? $student->last_name,
                        'grade_level' => $log->grade_level ?? $student->grade_level,
                        'grade' => $log->grade ?? $student->grade,
                        'section' => $log->section ?? $student->section,
                        'student_ids' => $log->student_ids ?? $student->student_ids,
                        'student_image' => $log->student_image ?? $student->student_image,
                        'log_time' => $log_time,
                        'log_date' => $log_date,
                        'graduation_year' => $graduation_year,
                        'school_year' => date('Y', strtotime($log_datetime))
                    ];
                    $this->db->insert('exit_logs_archive', $archive_data);
                    $exit_logs_count++;
                }
            }
            
            $marked_count++;
        }
        
        // Create or update archive record
        if ($marked_count > 0) {
            $archive_name = $grade_level ? "{$grade_level} - {$graduation_year}" : "All - {$graduation_year}";
            
            // Check if archive record already exists
            $this->db->where('graduation_year', $graduation_year);
            if ($grade_level) {
                $this->db->where('grade_level', $grade_level);
            } else {
                $this->db->where('grade_level IS NULL');
            }
            $existing_archive = $this->db->get('log_archives')->row();
            
            if ($existing_archive) {
                // Update existing archive record - add to existing counts
                $this->db->where('id', $existing_archive->id);
                $this->db->update('log_archives', [
                    'total_entry_logs' => $existing_archive->total_entry_logs + $entry_logs_count,
                    'total_exit_logs' => $existing_archive->total_exit_logs + $exit_logs_count,
                    'total_students' => $existing_archive->total_students + $marked_count,
                    'description' => "Archived {$marked_count} students and their logs (Updated)"
                ]);
            } else {
                // Insert new archive record
                $this->db->insert('log_archives', [
                    'archive_name' => $archive_name,
                    'graduation_year' => $graduation_year,
                    'grade_level' => $grade_level,
                    'total_entry_logs' => $entry_logs_count,
                    'total_exit_logs' => $exit_logs_count,
                    'total_students' => $marked_count,
                    'archived_by' => $this->session->userdata('staff_id'),
                    'description' => "Archived {$marked_count} students and their logs"
                ]);
            }
        }
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Failed to mark students as graduated. Please try again.');
            redirect('ArchiveLogs');
        } else {
            $this->session->set_flashdata('success', "Successfully marked {$marked_count} students as graduated. Archived {$entry_logs_count} entry logs and {$exit_logs_count} exit logs.");
            redirect('ArchiveLogs');
        }
    }

    /**
     * Quick mark by grade level
     */
    public function mark_by_grade_level()
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }
        
        $grade_level = $this->input->post('grade_level');
        $grade = $this->input->post('grade');
        $graduation_year = $this->input->post('graduation_year');
        
        if (empty($grade_level)) {
            $this->session->set_flashdata('error', 'Grade level is required.');
            redirect('ArchiveLogs');
        }
        
        if (empty($graduation_year)) {
            $graduation_year = date('Y');
        }
        
        // Get all active students in this grade level (and grade if specified)
        $this->db->where('status', 'active');
        $this->db->where('grade_level', $grade_level);
        if (!empty($grade)) {
            $this->db->where('grade', $grade);
        }
        $students = $this->db->get('students')->result();
        
        if (empty($students)) {
            $this->session->set_flashdata('error', 'No active students found for this criteria.');
            redirect('ArchiveLogs');
        }
        
        $student_ids = array_column($students, 'student_id');
        
        // Use the mark_graduated method
        $_POST['student_ids'] = $student_ids;
        $_POST['graduation_year'] = $graduation_year;
        $_POST['graduation_date'] = date('Y-m-d');
        $_POST['grade_level'] = $grade_level;
        
        $this->mark_graduated();
    }

    /**
     * Mark graduating students (Grade 6, Grade 10, Grade 12)
     */
    public function mark_graduating()
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }
        
        $grade_level = $this->input->post('grade_level');
        $grade = $this->input->post('grade');
        $graduation_year = $this->input->post('graduation_year');
        
        if (empty($grade_level) || empty($grade)) {
            $this->session->set_flashdata('error', 'Grade level and grade are required.');
            redirect('ArchiveLogs');
        }
        
        if (empty($graduation_year)) {
            $graduation_year = date('Y');
        }
        
        // Get all active students matching the criteria
        $this->db->where('status', 'active');
        $this->db->where('grade_level', $grade_level);
        $this->db->where('grade', $grade);
        $students = $this->db->get('students')->result();
        
        if (empty($students)) {
            $this->session->set_flashdata('error', 'No active students found matching the criteria.');
            redirect('ArchiveLogs');
        }
        
        $student_ids = array_column($students, 'student_id');
        
        // Use the mark_graduated method
        $_POST['student_ids'] = $student_ids;
        $_POST['graduation_year'] = $graduation_year;
        $_POST['graduation_date'] = date('Y-m-d');
        $_POST['grade_level'] = $grade_level;
        
        $this->mark_graduated();
    }

    /**
     * Restore graduated students back to active
     */
    public function restore()
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }
        
        $student_ids = $this->input->post('student_ids');
        
        if (empty($student_ids) || !is_array($student_ids)) {
            $this->session->set_flashdata('error', 'No students selected.');
            redirect('ArchiveLogs');
        }
        
        // Start transaction
        $this->db->trans_start();
        
        $restored_count = 0;
        
        foreach ($student_ids as $student_id) {
            // Restore student to active status
            $this->db->where('student_id', $student_id);
            $this->db->where('status', 'graduated'); // Only restore if currently graduated
            $this->db->update('students', [
                'status' => 'active',
                'archived_at' => NULL
                // Keep graduation_year and graduation_date for reference, but set status to active
            ]);
            
            if ($this->db->affected_rows() > 0) {
                $restored_count++;
            }
        }
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Failed to restore students. Please try again.');
            redirect('ArchiveLogs');
        } else {
            $this->session->set_flashdata('success', "Successfully restored {$restored_count} student(s) to active status.");
            redirect('ArchiveLogs');
        }
    }
}

