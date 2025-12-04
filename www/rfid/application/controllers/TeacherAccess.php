<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TeacherAccess extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Teacher_model');
        $this->load->model('Student_model');
        $this->load->model('Topup_model');
        $this->load->model('Exit_model');
        $this->load->library('session');
        $this->load->database();
        
        // Check if teacher is logged in
        if (!$this->session->userdata('teacher_id')) {
            redirect('StaffLogin');
        }
    }

    public function index()
    {
        $teacher_id = $this->session->userdata('teacher_id');
        $data['teacher'] = $this->Teacher_model->get_teacher_by_id($teacher_id);
        
        // Get statistics
        $data['total_students'] = $this->Student_model->count_all_students();
        $data['elementary_count'] = $this->Student_model->count_by_grade_level('Elementary');
        $data['jhs_count'] = $this->Student_model->count_by_grade_level('Junior High School');
        $data['shs_count'] = $this->Student_model->count_by_grade_level('Senior High School');
        
        // Get recent students
        $data['recent_students'] = $this->Student_model->get_recent_students(10);
        
        $this->load->view('teacheraccess/dashboard', $data);
    }

    public function student_information()
    {
        $teacher_id = $this->session->userdata('teacher_id');
        $data['teacher'] = $this->Teacher_model->get_teacher_by_id($teacher_id);
        
        // Get all students
        $all_students = $this->Student_model->get_all_students();
        
        // Build guardian name for each student
        foreach ($all_students as $student) {
            $guardian_parts = array();
            if (!empty($student->guardian_first_name)) {
                $guardian_parts[] = $student->guardian_first_name;
            }
            if (!empty($student->guardian_middle_name)) {
                $guardian_parts[] = $student->guardian_middle_name;
            }
            if (!empty($student->guardian_last_name)) {
                $guardian_parts[] = $student->guardian_last_name;
            }
            if (!empty($student->guardian_suffix)) {
                $guardian_parts[] = $student->guardian_suffix;
            }
            $student->guardian_name = !empty($guardian_parts) ? implode(' ', $guardian_parts) : 'N/A';
        }
        
        // Organize students by Grade Level > Grade > Section
        $organized_students = array();
        
        foreach ($all_students as $student) {
            $grade_level = $student->grade_level;
            $grade = $student->grade;
            $section = $student->section;
            
            if (!isset($organized_students[$grade_level])) {
                $organized_students[$grade_level] = array();
            }
            
            if (!isset($organized_students[$grade_level][$grade])) {
                $organized_students[$grade_level][$grade] = array();
            }
            
            if (!isset($organized_students[$grade_level][$grade][$section])) {
                $organized_students[$grade_level][$grade][$section] = array();
            }
            
            $organized_students[$grade_level][$grade][$section][] = $student;
        }
        
        // Sort the data
        ksort($organized_students); // Sort grade levels
        foreach ($organized_students as $level => &$grades) {
            uksort($grades, function($a, $b) {
                $num_a = (int) filter_var($a, FILTER_SANITIZE_NUMBER_INT);
                $num_b = (int) filter_var($b, FILTER_SANITIZE_NUMBER_INT);
                return $num_a - $num_b;
            });
            foreach ($grades as $grade => &$sections) {
                ksort($sections); // Sort sections alphabetically
            }
        }
        
        $data['organized_students'] = $organized_students;
        $data['total_students'] = count($all_students);
        
        $this->load->view('teacheraccess/student_information', $data);
    }

    public function activity_logs()
    {
        $teacher_id = $this->session->userdata('teacher_id');
        $data['teacher'] = $this->Teacher_model->get_teacher_by_id($teacher_id);
        
        // Get entry and exit logs
        $data['entry_logs'] = $this->Topup_model->get_all_topups_with_student_info();
        $data['exit_logs'] = $this->Exit_model->get_all_exits_with_student_info();
        
        // Combine entry and exit logs for "All" tab
        $all_logs = array();
        
        // Add entry logs
        foreach ($data['entry_logs'] as $log) {
            $all_logs[] = (object) array(
                'log_type' => 'entry',
                'rfid_code' => $log->rfid_code,
                'student_ids' => $log->student_ids,
                'first_name' => $log->first_name,
                'last_name' => $log->last_name,
                'grade_level' => $log->grade_level,
                'grade' => $log->grade,
                'section' => $log->section,
                'student_image' => isset($log->student_image) ? $log->student_image : null,
                'log_time' => $log->topup_time
            );
        }
        
        // Add exit logs
        foreach ($data['exit_logs'] as $log) {
            $all_logs[] = (object) array(
                'log_type' => 'exit',
                'rfid_code' => $log->rfid_code,
                'student_ids' => $log->student_ids,
                'first_name' => $log->first_name,
                'last_name' => $log->last_name,
                'grade_level' => $log->grade_level,
                'grade' => $log->grade,
                'section' => $log->section,
                'student_image' => isset($log->student_image) ? $log->student_image : null,
                'log_time' => $log->exit_time
            );
        }
        
        // Sort all logs by time (newest first)
        usort($all_logs, function($a, $b) {
            return strtotime($b->log_time) - strtotime($a->log_time);
        });
        
        $data['all_logs'] = $all_logs;
        
        // Get grades grouped by grade level
        $grades_by_level = array();
        $grade_levels = array('Elementary', 'Junior High School', 'Senior High School');
        
        foreach ($grade_levels as $level) {
            $grades = $this->db->distinct()
                              ->select('grade')
                              ->from('students')
                              ->where('grade_level', $level)
                              ->where('grade IS NOT NULL')
                              ->where('grade !=', '')
                              ->get()
                              ->result();
            
            // Extract grade values and sort numerically
            $grade_values = array_map(function($g) { return $g->grade; }, $grades);
            
            // Sort numerically by extracting the number from "Grade X"
            usort($grade_values, function($a, $b) {
                $num_a = (int) filter_var($a, FILTER_SANITIZE_NUMBER_INT);
                $num_b = (int) filter_var($b, FILTER_SANITIZE_NUMBER_INT);
                return $num_a - $num_b;
            });
            
            $grades_by_level[$level] = $grade_values;
        }
        $data['grades_by_level'] = $grades_by_level;
        
        // Get sections grouped by grade level
        $sections_by_level = array();
        
        foreach ($grade_levels as $level) {
            $sections = $this->db->distinct()
                                ->select('section')
                                ->from('students')
                                ->where('grade_level', $level)
                                ->where('section IS NOT NULL')
                                ->where('section !=', '')
                                ->get()
                                ->result();
            
            // Extract section values and sort alphabetically
            $section_values = array_map(function($s) { return $s->section; }, $sections);
            sort($section_values, SORT_STRING);
            
            $sections_by_level[$level] = $section_values;
        }
        $data['sections_by_level'] = $sections_by_level;
        
        $this->load->view('teacheraccess/activity_logs', $data);
    }

    public function reports()
    {
        $teacher_id = $this->session->userdata('teacher_id');
        $data['teacher'] = $this->Teacher_model->get_teacher_by_id($teacher_id);
        
        // Get statistics for reports
        $data['total_students'] = $this->Student_model->count_all_students();
        $data['elementary_count'] = $this->Student_model->count_by_grade_level('Elementary');
        $data['jhs_count'] = $this->Student_model->count_by_grade_level('Junior High School');
        $data['shs_count'] = $this->Student_model->count_by_grade_level('Senior High School');
        
        // Get today's entry and exit counts
        $data['today_entries'] = $this->db->where('DATE(topup_time)', date('Y-m-d'))->from('topup_logs')->count_all_results();
        $data['today_exits'] = $this->db->where('DATE(exit_time)', date('Y-m-d'))->from('exit_logs')->count_all_results();
        $data['currently_on_campus'] = $data['today_entries'] - $data['today_exits'];
        
        $this->load->view('teacheraccess/reports', $data);
    }

    public function logout()
    {
        $this->session->unset_userdata('teacher_id');
        $this->session->unset_userdata('user_type');
        $this->session->unset_userdata('username');
        $this->session->unset_userdata('first_name');
        $this->session->unset_userdata('last_name');
        $this->session->set_flashdata('teacher_logout_success', 'You have been logged out successfully.');
        redirect('StaffLogin');
    }
}

