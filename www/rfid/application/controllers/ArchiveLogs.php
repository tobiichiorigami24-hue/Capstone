<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ArchiveLogs extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Student_model');
        $this->load->model('Topupp_model');
        $this->load->model('Exit_model');
        $this->load->library(['session', 'form_validation']);
        $this->load->helper(['url', 'form']);
        
        // Check if admin is logged in
        if (!$this->session->userdata('staff_id')) {
            redirect('StaffLogin');
        }
    }

    /**
     * Main archive view - shows list of archived logs by year
     */
    public function index()
    {
        // Check if archive tables and status column exist
        $has_status_column = $this->db->field_exists('status', 'students');
        $has_archive_tables = $this->db->table_exists('topup_logs_archive');
        
        if (!$has_status_column || !$has_archive_tables) {
            // Show setup message
            $data['setup_needed'] = true;
            $data['archives'] = [];
            $data['total_archived_students'] = 0;
            $data['total_archived_entry_logs'] = 0;
            $data['total_archived_exit_logs'] = 0;
            $data['total_archived_sms_logs'] = 0;
            $this->load->view('archivelogs/index', $data);
            return;
        }
        
        // Get all archive years
        $this->db->select('graduation_year, grade_level, COUNT(*) as student_count');
        $this->db->from('students');
        $this->db->where('status', 'graduated');
        $this->db->where('graduation_year IS NOT NULL');
        $this->db->group_by(['graduation_year', 'grade_level']);
        $this->db->order_by('graduation_year', 'DESC');
        $data['archives'] = $this->db->get()->result();
        
        // Get archive statistics
        $this->db->where('status', 'graduated');
        $data['total_archived_students'] = $this->db->count_all_results('students');
        
        // Get all graduated student IDs and RFID codes
        $this->db->select('student_id, rfid_code');
        $this->db->where('status', 'graduated');
        $graduated_students = $this->db->get('students')->result();
        
        $graduated_student_ids = array_column($graduated_students, 'student_id');
        $graduated_rfid_codes = array_column($graduated_students, 'rfid_code');
        
        // Count only archived logs from graduated students
        // Count entry logs in archive
        $data['total_archived_entry_logs'] = 0;
        if ($this->db->table_exists('topup_logs_archive') && !empty($graduated_student_ids)) {
            $this->db->select('COUNT(*) as count');
            $this->db->from('topup_logs_archive');
            $this->db->where('graduation_year IS NOT NULL');
            // Only count logs from graduated students
            $this->db->group_start();
            if (!empty($graduated_student_ids)) {
                $this->db->where_in('student_id', $graduated_student_ids);
            }
            if (!empty($graduated_rfid_codes)) {
                $this->db->or_where_in('rfid_code', $graduated_rfid_codes);
            }
            $this->db->group_end();
            $result = $this->db->get()->row();
            $data['total_archived_entry_logs'] = $result ? $result->count : 0;
        }
        
        // Count exit logs in archive
        $data['total_archived_exit_logs'] = 0;
        if ($this->db->table_exists('exit_logs_archive') && !empty($graduated_student_ids)) {
            $this->db->select('COUNT(*) as count');
            $this->db->from('exit_logs_archive');
            $this->db->where('graduation_year IS NOT NULL');
            // Only count logs from graduated students
            $this->db->group_start();
            if (!empty($graduated_student_ids)) {
                $this->db->where_in('student_id', $graduated_student_ids);
            }
            if (!empty($graduated_rfid_codes)) {
                $this->db->or_where_in('rfid_code', $graduated_rfid_codes);
            }
            $this->db->group_end();
            $result = $this->db->get()->row();
            $data['total_archived_exit_logs'] = $result ? $result->count : 0;
        }
        
        // Count SMS logs from graduated students
        $data['total_archived_sms_logs'] = 0;
        if ($this->db->table_exists('sms_logs') && !empty($graduated_student_ids)) {
            $this->db->select('COUNT(*) as count');
            $this->db->from('sms_logs');
            // Only count SMS logs from graduated students
            if (!empty($graduated_student_ids)) {
                $this->db->where_in('student_id', $graduated_student_ids);
                $result = $this->db->get()->row();
                $data['total_archived_sms_logs'] = $result ? $result->count : 0;
            }
        }
        
        $data['setup_needed'] = false;
        
        // Get graduated students for restore section
        $this->db->where('status', 'graduated');
        $this->db->order_by('graduation_year', 'DESC');
        $this->db->order_by('grade_level', 'ASC');
        $this->db->order_by('grade', 'ASC');
        $this->db->order_by('last_name', 'ASC');
        $data['graduated_students'] = $this->db->get('students')->result();
        
        $this->load->view('archivelogs/index', $data);
    }

    /**
     * View archived logs for a specific graduation year and grade level
     */
    public function view()
    {
        // Get parameters from query string (safer for spaces)
        $graduation_year = $this->input->get('year');
        $grade_level = $this->input->get('level');
        
        if (empty($graduation_year)) {
            $this->session->set_flashdata('error', 'Graduation year is required.');
            redirect('ArchiveLogs');
        }
        
        // Decode grade level if it has spaces
        if ($grade_level) {
            $grade_level = urldecode($grade_level);
        }
        
        $filters = [
            'graduation_year' => $graduation_year,
            'grade_level' => $grade_level,
            'name' => $this->input->get('name'),
            'grade' => $this->input->get('grade'),
            'section' => $this->input->get('section'),
            'date' => $this->input->get('date'),
            'log_type' => $this->input->get('log_type') ?: 'all'
        ];
        
        // Get pagination
        $page = $this->input->get('page') ?: 1;
        $limit = 50;
        $offset = ($page - 1) * $limit;
        
        // Get archived logs
        $data['logs'] = $this->get_archived_logs($filters, $limit, $offset);
        $data['total_logs'] = $this->get_archived_logs_count($filters);
        $data['total_entry_logs'] = $this->get_archived_entry_logs_count($filters);
        $data['total_exit_logs'] = $this->get_archived_exit_logs_count($filters);
        $data['current_page'] = $page;
        $data['total_pages'] = ceil($data['total_logs'] / $limit);
        $data['filters'] = $filters;
        $data['graduation_year'] = $graduation_year;
        $data['grade_level'] = $grade_level;
        
        // Get available grades and sections for dropdowns
        $data['available_grades'] = $this->get_available_grades($graduation_year, $grade_level);
        $data['available_sections'] = $this->get_available_sections($graduation_year, $grade_level, $filters['grade'] ?? '');
        
        $this->load->view('archivelogs/view', $data);
    }

    /**
     * Get view content for AJAX (returns only the body content)
     */
    public function get_view_content()
    {
        // Get parameters from query string
        $graduation_year = $this->input->get('year');
        $grade_level = $this->input->get('level');
        
        if (empty($graduation_year)) {
            echo '<div style="text-align: center; padding: 3rem; color: var(--accent-red);"><i class="fas fa-exclamation-circle"></i><p style="margin-top: 1rem;">Graduation year is required.</p></div>';
            return;
        }
        
        // Decode grade level if it has spaces
        if ($grade_level) {
            $grade_level = urldecode($grade_level);
        }
        
        $filters = [
            'graduation_year' => $graduation_year,
            'grade_level' => $grade_level,
            'name' => $this->input->get('name'),
            'grade' => $this->input->get('grade'),
            'section' => $this->input->get('section'),
            'date' => $this->input->get('date'),
            'log_type' => $this->input->get('log_type') ?: 'all'
        ];
        
        // Get pagination
        $page = $this->input->get('page') ?: 1;
        $limit = 50;
        $offset = ($page - 1) * $limit;
        
        // Get archived logs
        $data['logs'] = $this->get_archived_logs($filters, $limit, $offset);
        $data['total_logs'] = $this->get_archived_logs_count($filters);
        $data['total_entry_logs'] = $this->get_archived_entry_logs_count($filters);
        $data['total_exit_logs'] = $this->get_archived_exit_logs_count($filters);
        $data['current_page'] = $page;
        $data['total_pages'] = ceil($data['total_logs'] / $limit);
        $data['filters'] = $filters;
        $data['graduation_year'] = $graduation_year;
        $data['grade_level'] = $grade_level;
        
        // Get available grades and sections for dropdowns
        $data['available_grades'] = $this->get_available_grades($graduation_year, $grade_level);
        $data['available_sections'] = $this->get_available_sections($graduation_year, $grade_level, $filters['grade'] ?? '');
        
        // Load only the body content (create a partial view)
        $this->load->view('archivelogs/view_content', $data);
    }

    /**
     * Archive students by graduation year
     */
    public function archive_students()
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }
        
        $graduation_year = $this->input->post('graduation_year');
        $grade_level = $this->input->post('grade_level');
        
        if (empty($graduation_year)) {
            $this->session->set_flashdata('error', 'Graduation year is required.');
            redirect('ArchiveLogs');
        }
        
        // Start transaction
        $this->db->trans_start();
        
        // Get students to archive
        $this->db->where('status', 'active');
        if ($grade_level) {
            $this->db->where('grade_level', $grade_level);
        }
        // For now, we'll archive by grade level completion
        // You can modify this logic based on your graduation criteria
        $students = $this->db->get('students')->result();
        
        $archived_count = 0;
        $entry_logs_count = 0;
        $exit_logs_count = 0;
        
        foreach ($students as $student) {
            // Mark student as graduated
            $this->db->where('student_id', $student->student_id);
            $this->db->update('students', [
                'status' => 'graduated',
                'graduation_year' => $graduation_year,
                'graduation_date' => date('Y-m-d'),
                'archived_at' => date('Y-m-d H:i:s')
            ]);
            
            // Archive entry logs
            $this->db->where('student_id', $student->student_id);
            $entry_logs = $this->db->get('topup_logs')->result();
            
            foreach ($entry_logs as $log) {
                $archive_data = (array)$log;
                $archive_data['graduation_year'] = $graduation_year;
                $archive_data['school_year'] = date('Y', strtotime($log->log_date));
                unset($archive_data['id']); // Remove original ID
                $this->db->insert('topup_logs_archive', $archive_data);
                $entry_logs_count++;
            }
            
            // Archive exit logs
            $this->db->where('student_id', $student->student_id);
            $exit_logs = $this->db->get('exit_logs')->result();
            
            foreach ($exit_logs as $log) {
                $archive_data = (array)$log;
                $archive_data['graduation_year'] = $graduation_year;
                $archive_data['school_year'] = date('Y', strtotime($log->log_date));
                unset($archive_data['id']); // Remove original ID
                $this->db->insert('exit_logs_archive', $archive_data);
                $exit_logs_count++;
            }
            
            // Delete original logs (optional - you can keep them if you want)
            // $this->db->where('student_id', $student->student_id)->delete('topup_logs');
            // $this->db->where('student_id', $student->student_id)->delete('exit_logs');
            
            $archived_count++;
        }
        
        // Create archive record
        $this->db->insert('log_archives', [
            'archive_name' => $grade_level ? "{$grade_level} - {$graduation_year}" : "All - {$graduation_year}",
            'graduation_year' => $graduation_year,
            'grade_level' => $grade_level,
            'total_entry_logs' => $entry_logs_count,
            'total_exit_logs' => $exit_logs_count,
            'total_students' => $archived_count,
            'archived_by' => $this->session->userdata('staff_id'),
            'description' => "Archived {$archived_count} students and their logs"
        ]);
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Failed to archive students. Please try again.');
        } else {
            $this->session->set_flashdata('success', "Successfully archived {$archived_count} students with {$entry_logs_count} entry logs and {$exit_logs_count} exit logs.");
        }
        
        redirect('ArchiveLogs');
    }

    /**
     * Get archived logs with filters
     */
    private function get_archived_logs($filters = [], $limit = 50, $offset = 0)
    {
        $unified_logs = [];
        
        // Get archived entry logs
        $this->db->select('*, "entry" as log_type');
        $this->db->from('topup_logs_archive');
        $this->db->where('graduation_year', $filters['graduation_year']);
        
        if (!empty($filters['grade_level'])) {
            $this->db->where('grade_level', $filters['grade_level']);
        }
        if (!empty($filters['name'])) {
            $this->db->group_start();
            $this->db->like('first_name', $filters['name']);
            $this->db->or_like('last_name', $filters['name']);
            $this->db->group_end();
        }
        if (!empty($filters['grade'])) {
            $this->db->where('grade', $filters['grade']);
        }
        if (!empty($filters['section'])) {
            $this->db->where('section', $filters['section']);
        }
        if (!empty($filters['date'])) {
            $this->db->where('log_date', $filters['date']);
        }
        
        $this->db->limit($limit, $offset);
        $this->db->order_by('log_date DESC, log_time DESC');
        $entry_logs = $this->db->get()->result();
        
        // Get archived exit logs
        $this->db->select('*, "exit" as log_type');
        $this->db->from('exit_logs_archive');
        $this->db->where('graduation_year', $filters['graduation_year']);
        
        if (!empty($filters['grade_level'])) {
            $this->db->where('grade_level', $filters['grade_level']);
        }
        if (!empty($filters['name'])) {
            $this->db->group_start();
            $this->db->like('first_name', $filters['name']);
            $this->db->or_like('last_name', $filters['name']);
            $this->db->group_end();
        }
        if (!empty($filters['grade'])) {
            $this->db->where('grade', $filters['grade']);
        }
        if (!empty($filters['section'])) {
            $this->db->where('section', $filters['section']);
        }
        if (!empty($filters['date'])) {
            $this->db->where('log_date', $filters['date']);
        }
        
        $this->db->limit($limit, $offset);
        $this->db->order_by('log_date DESC, log_time DESC');
        $exit_logs = $this->db->get()->result();
        
        // Combine and format
        foreach ($entry_logs as $log) {
            if ($filters['log_type'] === 'all' || $filters['log_type'] === 'entry') {
                $unified_logs[] = $this->format_log($log);
            }
        }
        
        foreach ($exit_logs as $log) {
            if ($filters['log_type'] === 'all' || $filters['log_type'] === 'exit') {
                $unified_logs[] = $this->format_log($log);
            }
        }
        
        // Sort by date/time
        usort($unified_logs, function($a, $b) {
            $dateA = strtotime($a->log_date . ' ' . $a->log_time);
            $dateB = strtotime($b->log_date . ' ' . $b->log_time);
            return $dateB - $dateA;
        });
        
        return array_slice($unified_logs, 0, $limit);
    }

    /**
     * Format log for display
     */
    private function format_log($log)
    {
        $formatted = (object)[
            'log_type' => $log->log_type,
            'full_name' => trim(($log->first_name ?? '') . ' ' . ($log->last_name ?? '')),
            'student_ids' => $log->student_ids ?? '-',
            'grade_level' => $log->grade_level ?? '-',
            'grade_section' => ($log->grade ?? '-') . ' - ' . ($log->section ?? '-'),
            'student_image' => !empty($log->student_image) ? base_url('uploads/students/' . $log->student_image) : '',
            'log_date' => $log->log_date,
            'log_time' => $log->log_time,
            'formatted_time' => date('M d, Y h:i A', strtotime($log->log_date . ' ' . $log->log_time)),
            'time_ago' => $this->time_ago(strtotime($log->log_date . ' ' . $log->log_time))
        ];
        
        return $formatted;
    }

    /**
     * Get total archived logs count
     */
    private function get_archived_logs_count($filters)
    {
        $entry_count = $this->get_archived_entry_logs_count($filters);
        $exit_count = $this->get_archived_exit_logs_count($filters);
        return $entry_count + $exit_count;
    }

    /**
     * Get archived entry logs count
     */
    private function get_archived_entry_logs_count($filters)
    {
        $this->db->from('topup_logs_archive');
        $this->db->where('graduation_year', $filters['graduation_year']);
        
        if (!empty($filters['grade_level'])) {
            $this->db->where('grade_level', $filters['grade_level']);
        }
        if (!empty($filters['name'])) {
            $this->db->group_start();
            $this->db->like('first_name', $filters['name']);
            $this->db->or_like('last_name', $filters['name']);
            $this->db->group_end();
        }
        if (!empty($filters['grade'])) {
            $this->db->where('grade', $filters['grade']);
        }
        if (!empty($filters['section'])) {
            $this->db->where('section', $filters['section']);
        }
        if (!empty($filters['date'])) {
            $this->db->where('log_date', $filters['date']);
        }
        
        return $this->db->count_all_results();
    }

    /**
     * Get archived exit logs count
     */
    private function get_archived_exit_logs_count($filters)
    {
        $this->db->from('exit_logs_archive');
        $this->db->where('graduation_year', $filters['graduation_year']);
        
        if (!empty($filters['grade_level'])) {
            $this->db->where('grade_level', $filters['grade_level']);
        }
        if (!empty($filters['name'])) {
            $this->db->group_start();
            $this->db->like('first_name', $filters['name']);
            $this->db->or_like('last_name', $filters['name']);
            $this->db->group_end();
        }
        if (!empty($filters['grade'])) {
            $this->db->where('grade', $filters['grade']);
        }
        if (!empty($filters['section'])) {
            $this->db->where('section', $filters['section']);
        }
        if (!empty($filters['date'])) {
            $this->db->where('log_date', $filters['date']);
        }
        
        return $this->db->count_all_results();
    }

    /**
     * Helper function for time ago
     */
    private function time_ago($time)
    {
        $diff = time() - $time;
        if ($diff < 60) return 'just now';
        if ($diff < 3600) return floor($diff/60) . ' minutes ago';
        if ($diff < 86400) return floor($diff/3600) . ' hours ago';
        if ($diff < 2592000) return floor($diff/86400) . ' days ago';
        if ($diff < 31536000) return floor($diff/2592000) . ' months ago';
        return floor($diff/31536000) . ' years ago';
    }

    /**
     * Get available grades for dropdown filter
     */
    private function get_available_grades($graduation_year, $grade_level = '')
    {
        $grades = [];
        
        // Get unique grades from archived entry logs
        if ($this->db->table_exists('topup_logs_archive')) {
            $this->db->distinct();
            $this->db->select('grade');
            $this->db->from('topup_logs_archive');
            $this->db->where('graduation_year', $graduation_year);
            $this->db->where('grade IS NOT NULL');
            $this->db->where('grade !=', '');
            if (!empty($grade_level)) {
                $this->db->where('grade_level', $grade_level);
            }
            $this->db->order_by('grade', 'ASC');
            $result = $this->db->get()->result();
            foreach ($result as $row) {
                if (!empty($row->grade)) {
                    $grades[] = $row->grade;
                }
            }
        }
        
        // Also get from exit logs archive
        if ($this->db->table_exists('exit_logs_archive')) {
            $this->db->distinct();
            $this->db->select('grade');
            $this->db->from('exit_logs_archive');
            $this->db->where('graduation_year', $graduation_year);
            $this->db->where('grade IS NOT NULL');
            $this->db->where('grade !=', '');
            if (!empty($grade_level)) {
                $this->db->where('grade_level', $grade_level);
            }
            $this->db->order_by('grade', 'ASC');
            $result = $this->db->get()->result();
            foreach ($result as $row) {
                if (!empty($row->grade) && !in_array($row->grade, $grades)) {
                    $grades[] = $row->grade;
                }
            }
        }
        
        // Sort grades naturally (Grade 1, Grade 2, ..., Grade 12)
        usort($grades, function($a, $b) {
            // Extract numbers from grade strings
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
    private function get_available_sections($graduation_year, $grade_level = '', $grade = '')
    {
        $sections = [];
        
        // Get unique sections from archived entry logs
        if ($this->db->table_exists('topup_logs_archive')) {
            $this->db->distinct();
            $this->db->select('section');
            $this->db->from('topup_logs_archive');
            $this->db->where('graduation_year', $graduation_year);
            $this->db->where('section IS NOT NULL');
            $this->db->where('section !=', '');
            if (!empty($grade_level)) {
                $this->db->where('grade_level', $grade_level);
            }
            if (!empty($grade)) {
                $this->db->where('grade', $grade);
            }
            $this->db->order_by('section', 'ASC');
            $result = $this->db->get()->result();
            foreach ($result as $row) {
                if (!empty($row->section)) {
                    $sections[] = $row->section;
                }
            }
        }
        
        // Also get from exit logs archive
        if ($this->db->table_exists('exit_logs_archive')) {
            $this->db->distinct();
            $this->db->select('section');
            $this->db->from('exit_logs_archive');
            $this->db->where('graduation_year', $graduation_year);
            $this->db->where('section IS NOT NULL');
            $this->db->where('section !=', '');
            if (!empty($grade_level)) {
                $this->db->where('grade_level', $grade_level);
            }
            if (!empty($grade)) {
                $this->db->where('grade', $grade);
            }
            $this->db->order_by('section', 'ASC');
            $result = $this->db->get()->result();
            foreach ($result as $row) {
                if (!empty($row->section) && !in_array($row->section, $sections)) {
                    $sections[] = $row->section;
                }
            }
        }
        
        // Sort sections alphabetically
        sort($sections);
        
        return $sections;
    }

    /**
     * Restore students from archive (change status back to active)
     */
    public function restore()
    {
        if ($this->input->method() !== 'post') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
            return;
        }
        
        $graduation_year = $this->input->post('year');
        $grade_level = $this->input->post('level');
        
        if (empty($graduation_year)) {
            echo json_encode(['success' => false, 'message' => 'Graduation year is required.']);
            return;
        }
        
        // Decode grade level if it has spaces
        if ($grade_level) {
            $grade_level = urldecode($grade_level);
        }
        
        // Start transaction
        $this->db->trans_start();
        
        // Get students to restore
        $this->db->where('status', 'graduated');
        $this->db->where('graduation_year', $graduation_year);
        if (!empty($grade_level)) {
            $this->db->where('grade_level', $grade_level);
        }
        
        $students = $this->db->get('students')->result();
        
        if (empty($students)) {
            echo json_encode(['success' => false, 'message' => 'No graduated students found to restore.']);
            return;
        }
        
        $restored_count = 0;
        
        // Restore each student (change status back to active)
        foreach ($students as $student) {
            $this->db->where('student_id', $student->student_id);
            $this->db->update('students', [
                'status' => 'active',
                // Keep graduation_year and graduation_date for history, but clear archived_at
                'archived_at' => null
            ]);
            $restored_count++;
        }
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            echo json_encode(['success' => false, 'message' => 'Failed to restore students. Please try again.']);
        } else {
            $grade_level_text = $grade_level ? $grade_level . ' - ' : '';
            echo json_encode([
                'success' => true, 
                'message' => "Successfully restored {$restored_count} student(s) from {$grade_level_text}{$graduation_year}. They are now active and can be managed in Mark Graduates."
            ]);
        }
    }

    /**
     * Restore graduated students back to active (from Archive Logs page)
     */
    public function restore_students()
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }
        
        // Get student_ids from POST - CodeIgniter handles arrays with []
        $student_ids = $this->input->post('student_ids');
        
        // Debug: Log what we received
        log_message('debug', 'Restore Students - Received student_ids: ' . print_r($student_ids, true));
        log_message('debug', 'Restore Students - POST data: ' . print_r($_POST, true));
        log_message('debug', 'Restore Students - Raw POST: ' . print_r($this->input->post(), true));
        
        // Check if student_ids is empty
        if (empty($student_ids)) {
            // Try alternative method - sometimes CodeIgniter doesn't parse arrays correctly
            if (isset($_POST['student_ids']) && is_array($_POST['student_ids'])) {
                $student_ids = $_POST['student_ids'];
            } elseif (isset($_POST['student_ids']) && !empty($_POST['student_ids'])) {
                // Single value
                $student_ids = [$_POST['student_ids']];
            } else {
                $this->session->set_flashdata('error', 'No students selected. Please select at least one student to restore.');
                redirect('ArchiveLogs');
            }
        }
        
        // Ensure it's an array
        if (!is_array($student_ids)) {
            // If it's a single value, convert to array
            $student_ids = [$student_ids];
        }
        
        // Filter out empty values
        $student_ids = array_filter($student_ids, function($id) {
            return !empty($id) && $id !== '';
        });
        
        if (empty($student_ids)) {
            $this->session->set_flashdata('error', 'No valid student IDs found. Please select at least one student to restore.');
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
                // Keep graduation_year and graduation_date for reference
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
            $this->session->set_flashdata('success', "Successfully restored {$restored_count} student(s) to active status. They can now be managed in Mark Graduates.");
            
            // Always redirect to Mark Graduates after restore so user can see the restored students
            redirect('MarkGraduates');
        }
    }

    /**
     * Export archived logs to Excel files
     * 
     * Purpose: 
     * - Save database space by exporting logs to files
     * - Provide backup records for graduated students
     * 
     * Exports:
     * - Entry Logs (from topup_logs_archive) - summarized as unique days per year
     * - SMS Notifications (from sms_logs)
     * 
     * Only exports logs from graduated students that appear in Archive Logs
     * (status='graduated' AND graduation_year IS NOT NULL)
     */
    public function export_logs()
    {
        $delete_after_export = $this->input->get('delete') == '1';
        $export_mode = $this->input->get('mode') ?: 'all'; // 'all', 'individual', 'group'
        $student_ids = $this->input->get('student_ids'); // Comma-separated or array
        $graduation_year = $this->input->get('year');
        $grade_level = $this->input->get('level');
        
        // No external library needed! We'll create Excel XML format directly
        
        // Create exports directory if it doesn't exist
        $exports_dir = FCPATH . 'exports';
        if (!is_dir($exports_dir)) {
            mkdir($exports_dir, 0755, true);
        }
        
        $timestamp = date('Y-m-d_H-i-s');
        $exported_files = [];
        
        // Initialize log arrays
        $entry_logs = [];
        $sms_logs = [];
        
        // Get graduated students based on export mode
        $this->db->select('*');
        $this->db->where('status', 'graduated');
        $this->db->where('graduation_year IS NOT NULL'); // Only students that appear in Archive Logs
        
        // Filter by specific student IDs if provided
        if (!empty($student_ids)) {
            if (is_string($student_ids)) {
                $student_ids = explode(',', $student_ids);
            }
            if (is_array($student_ids) && !empty($student_ids)) {
                $student_ids = array_filter(array_map('trim', $student_ids));
                if (!empty($student_ids)) {
                    $this->db->where_in('student_id', $student_ids);
                }
            }
        }
        
        // Filter by graduation year if provided
        if (!empty($graduation_year)) {
            $this->db->where('graduation_year', $graduation_year);
        }
        
        // Filter by grade level if provided
        if (!empty($grade_level)) {
            $this->db->where('grade_level', urldecode($grade_level));
        }
        
        $this->db->order_by('graduation_year DESC, grade_level ASC, grade ASC, last_name ASC, first_name ASC');
        $graduated_students = $this->db->get('students')->result();
        $graduated_student_ids = array_column($graduated_students, 'student_id');
        $graduated_rfid_codes = array_column($graduated_students, 'rfid_code');
        
        // Collect Entry Logs data
        if ($this->db->table_exists('topup_logs_archive') && (!empty($graduated_student_ids) || !empty($graduated_rfid_codes))) {
            $this->db->select('*');
            $this->db->from('topup_logs_archive');
            $this->db->where('graduation_year IS NOT NULL');
            $this->db->group_start();
            if (!empty($graduated_student_ids)) {
                $this->db->where_in('student_id', $graduated_student_ids);
            }
            if (!empty($graduated_rfid_codes)) {
                $this->db->or_where_in('rfid_code', $graduated_rfid_codes);
            }
            $this->db->group_end();
            $this->db->order_by('log_date DESC, log_time DESC');
            $entry_logs = $this->db->get()->result();
        }
        
        // Exit Logs are not collected - not included in export to save space
        
        // Collect SMS Logs data
        if ($this->db->table_exists('sms_logs') && !empty($graduated_student_ids)) {
            $this->db->select('sms_logs.*, students.first_name, students.last_name, students.grade_level, students.grade, students.section');
            $this->db->from('sms_logs');
            $this->db->join('students', 'students.student_id = sms_logs.student_id', 'inner');
            $this->db->where('students.status', 'graduated');
            $this->db->where('students.graduation_year IS NOT NULL');
            $this->db->where_in('sms_logs.student_id', $graduated_student_ids);
            $this->db->order_by('sms_logs.sent_at DESC');
            $sms_logs = $this->db->get()->result();
        }
        
        // Create Excel file(s) with all data FIRST (before deletion)
        $export_successful = false;
        $excel_filepath = null;
        $excel_filename = null;
        
        if (empty($graduated_students)) {
            // No data to export
            $this->session->set_flashdata('error', 'No archived students found to export.');
            redirect('ArchiveLogs');
            return;
        }
        
        // Determine export strategy
        if ($export_mode === 'individual' && count($graduated_students) >= 1) {
            // Export each student in a separate file
            try {
                foreach ($graduated_students as $student) {
                    // Get logs for this specific student
                    $student_entry_logs = [];
                    $student_sms_logs = [];
                    
                    // Get entry logs for this student
                    if ($this->db->table_exists('topup_logs_archive')) {
                        $this->db->select('*');
                        $this->db->from('topup_logs_archive');
                        $this->db->where('graduation_year IS NOT NULL');
                        $this->db->group_start();
                        $this->db->where('student_id', $student->student_id);
                        if (!empty($student->rfid_code)) {
                            $this->db->or_where('rfid_code', $student->rfid_code);
                        }
                        $this->db->group_end();
                        $this->db->order_by('log_date DESC, log_time DESC');
                        $student_entry_logs = $this->db->get()->result();
                    }
                    
                    // Get SMS logs for this student
                    if ($this->db->table_exists('sms_logs')) {
                        $this->db->select('sms_logs.*, students.first_name, students.last_name, students.grade_level, students.grade, students.section');
                        $this->db->from('sms_logs');
                        $this->db->join('students', 'students.student_id = sms_logs.student_id', 'inner');
                        $this->db->where('sms_logs.student_id', $student->student_id);
                        $this->db->order_by('sms_logs.sent_at DESC');
                        $student_sms_logs = $this->db->get()->result();
                    }
                    
                    // Create filename with student name: LastName_FirstName_MI
                    $last_name = trim($student->last_name ?? '');
                    $first_name = trim($student->first_name ?? '');
                    $middle_name = trim($student->middle_name ?? '');
                    
                    // Get middle initial (first character) if middle name exists
                    $middle_initial = '';
                    if (!empty($middle_name)) {
                        $middle_initial = strtoupper(substr($middle_name, 0, 1));
                    }
                    
                    // Build filename: LastName_FirstName_MI
                    $name_parts = [];
                    if (!empty($last_name)) {
                        $name_parts[] = preg_replace('/[^a-zA-Z0-9_-]/', '_', $last_name);
                    }
                    if (!empty($first_name)) {
                        $name_parts[] = preg_replace('/[^a-zA-Z0-9_-]/', '_', $first_name);
                    }
                    if (!empty($middle_initial)) {
                        $name_parts[] = $middle_initial;
                    }
                    
                    // If no name parts, use student ID as fallback
                    if (empty($name_parts)) {
                        $name_parts[] = 'Student_' . $student->student_id;
                    }
                    
                    $student_filename_base = implode('_', $name_parts);
                    $student_filename = $this->create_excel_export( 
                        [$student], 
                        $student_entry_logs, 
                        $student_sms_logs, 
                        $student_filename_base, 
                        $exports_dir
                    );
                    
                    if ($student_filename && file_exists($exports_dir . '/' . $student_filename)) {
                        $exported_files[] = $student_filename;
                        $export_successful = true;
                    }
                }
                
                if (empty($exported_files)) {
                    throw new Exception('No Excel files were created successfully.');
                }
            } catch (Exception $e) {
                $this->session->set_flashdata('error', 'Error creating Excel files: ' . $e->getMessage() . ' No data was deleted.');
                redirect('ArchiveLogs');
                return;
            }
        } else {
            // Export all students in one file (original behavior)
            try {
                $excel_filename = $this->create_excel_export($graduated_students, $entry_logs, $sms_logs, $timestamp, $exports_dir);
                if ($excel_filename && file_exists($exports_dir . '/' . $excel_filename)) {
                    $excel_filepath = $exports_dir . '/' . $excel_filename;
                    $exported_files[] = $excel_filename;
                    $export_successful = true;
                } else {
                    throw new Exception('Excel file was not created successfully.');
                }
            } catch (Exception $e) {
                $this->session->set_flashdata('error', 'Error creating Excel file: ' . $e->getMessage() . ' No data was deleted.');
                redirect('ArchiveLogs');
                return;
            }
        }
        
        // Handle COMPREHENSIVE database deletions ONLY if export was successful
        $deleted_students_count = 0;
        $deleted_images_count = 0;
        
        if ($delete_after_export && $export_successful && !empty($graduated_student_ids)) {
            // Step 1: Collect student images before deletion
            $this->db->select('student_image, student_id');
            $this->db->where('status', 'graduated');
            $this->db->where('graduation_year IS NOT NULL');
            $this->db->where_in('student_id', $graduated_student_ids);
            $students_to_delete = $this->db->get('students')->result();
            
            $deleted_students_count = count($students_to_delete);
            
            // Step 2: Delete student images from filesystem
            $upload_path = FCPATH . 'uploads/students/';
            foreach ($students_to_delete as $student) {
                if (!empty($student->student_image) && file_exists($upload_path . $student->student_image)) {
                    @unlink($upload_path . $student->student_image);
                    $deleted_images_count++;
                }
            }
            
            // Step 3: Delete archived entry logs
            if ($this->db->table_exists('topup_logs_archive')) {
                $this->db->where('graduation_year IS NOT NULL');
                $this->db->group_start();
                if (!empty($graduated_student_ids)) {
                    $this->db->where_in('student_id', $graduated_student_ids);
                }
                if (!empty($graduated_rfid_codes)) {
                    $this->db->or_where_in('rfid_code', $graduated_rfid_codes);
                }
                $this->db->group_end();
                $this->db->delete('topup_logs_archive');
            }
            
            // Step 4: Delete archived exit logs
            if ($this->db->table_exists('exit_logs_archive')) {
                $this->db->where('graduation_year IS NOT NULL');
                $this->db->group_start();
                if (!empty($graduated_student_ids)) {
                    $this->db->where_in('student_id', $graduated_student_ids);
                }
                if (!empty($graduated_rfid_codes)) {
                    $this->db->or_where_in('rfid_code', $graduated_rfid_codes);
                }
                $this->db->group_end();
                $this->db->delete('exit_logs_archive');
            }
            
            // Step 5: Delete SMS logs
            if ($this->db->table_exists('sms_logs') && !empty($graduated_student_ids)) {
                $this->db->where_in('student_id', $graduated_student_ids);
                $this->db->delete('sms_logs');
            }
            
            // Step 6: Delete any remaining entry logs (non-archived) by RFID code
            if ($this->db->table_exists('topup_logs') && !empty($graduated_rfid_codes)) {
                $this->db->where_in('rfid_code', $graduated_rfid_codes);
                $this->db->delete('topup_logs');
            }
            
            // Step 7: Delete any remaining exit logs (non-archived) by RFID code
            if ($this->db->table_exists('exit_logs') && !empty($graduated_rfid_codes)) {
                $this->db->where_in('rfid_code', $graduated_rfid_codes);
                $this->db->delete('exit_logs');
            }
            
            // Step 8: Delete student records (LAST - after all related data is deleted)
            if ($deleted_students_count > 0) {
                $this->db->where('status', 'graduated');
                $this->db->where('graduation_year IS NOT NULL');
                $this->db->where_in('student_id', $graduated_student_ids);
                $this->db->delete('students');
            }
        }
        
        // Store file info for download page (don't auto-download)
        // User will choose filename and location on download page
        if ($export_successful && !empty($exported_files)) {
            // If multiple files, create ZIP first
            if (count($exported_files) > 1) {
                $zip_filename = 'archived_logs_' . $timestamp . '.zip';
                $zip_filepath = $exports_dir . '/' . $zip_filename;
                
                if (class_exists('ZipArchive')) {
                    $zip = new ZipArchive();
                    if ($zip->open($zip_filepath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
                        foreach ($exported_files as $file) {
                            $file_path = $exports_dir . '/' . $file;
                            if (file_exists($file_path)) {
                                $zip->addFile($file_path, $file);
                            }
                        }
                        $zip->close();
                        
                        // Store ZIP file info for download page
                        $this->session->set_userdata('export_file_path', $zip_filepath);
                        $this->session->set_userdata('export_file_name', $zip_filename);
                        $this->session->set_userdata('export_file_type', 'zip');
                    }
                }
            } else {
                // Single file - store for download page
                if ($excel_filepath && file_exists($excel_filepath)) {
                    $this->session->set_userdata('export_file_path', $excel_filepath);
                    $this->session->set_userdata('export_file_name', $excel_filename);
                    $this->session->set_userdata('export_file_type', 'excel');
                }
            }
        }
        
        // Handle success/error messages (this code will only execute if download didn't happen)
        if (empty($exported_files)) {
            $this->session->set_flashdata('error', 'No archived logs found to export.');
            redirect('ArchiveLogs');
        } else {
            $file_count = count($exported_files);
            if ($file_count === 1) {
                $file_list = $exported_files[0];
                $message = 'Successfully exported 1 Excel file to exports folder: ' . $file_list;
                $message .= ' The Excel file includes student details with unique entry days per year and SMS logs details.';
            } else {
                // Multiple files - show first few and count
                $display_files = array_slice($exported_files, 0, 3);
                $file_list = implode(', ', $display_files);
                if ($file_count > 3) {
                    $file_list .= ', and ' . ($file_count - 3) . ' more...';
                }
                $message = 'Successfully exported ' . $file_count . ' Excel files (one per student) to exports folder.';
                $message .= ' Files: ' . $file_list;
                $message .= ' Each Excel file includes individual student details with unique entry days per year and SMS logs details.';
            }
            
            if ($delete_after_export) {
                $message .= ' Lahat ng data ay natanggal na mula sa database.';
                if ($deleted_students_count > 0) {
                    $message .= ' Natanggal: ' . $deleted_students_count . ' student record(s), ';
                    if ($deleted_images_count > 0) {
                        $message .= $deleted_images_count . ' student image(s), ';
                    }
                    $message .= 'lahat ng entry logs, exit logs, at SMS notifications. Lahat ng impormasyon ng estudyante ay natanggal na.';
                }
            }
            // Store exported files in session for download modal
            $this->session->set_userdata('exported_files', $exported_files);
            $this->session->set_flashdata('success', $message);
            // Redirect to download page where user can choose filename
            redirect('ArchiveLogs/download_page');
        }
    }

    /**
     * Excel export using HTML format (no library needed!)
     * Excel can open HTML files natively as spreadsheets
     */
    private function create_excel_export($graduated_students, $entry_logs, $sms_logs, $timestamp, $exports_dir)
    {
        // Create HTML file that Excel can open directly
        // If timestamp contains name parts (individual export), use it directly
        // Otherwise, use the standard archived_logs_ prefix
        if (count($graduated_students) === 1 && strpos($timestamp, '_') !== false && !preg_match('/^\d{4}-\d{2}-\d{2}_\d{2}-\d{2}-\d{2}/', $timestamp)) {
            // Individual student export - use name directly
            $filename = $exports_dir . '/' . $timestamp . '.xls';
        } else {
            // Multiple students or timestamp format - use standard prefix
            $filename = $exports_dir . '/archived_logs_' . $timestamp . '.xls';
        }
        $fp = fopen($filename, 'w');
        
        // Write HTML header for Excel
        fwrite($fp, '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">');
        fwrite($fp, '<head>');
        fwrite($fp, '<meta charset="UTF-8">');
        fwrite($fp, '<meta name="ProgId" content="Excel.Sheet">');
        fwrite($fp, '<style>');
        fwrite($fp, 'table { border-collapse: collapse; }');
        fwrite($fp, 'th { background-color: #2E7D32; color: white; font-weight: bold; text-align: center; padding: 8px; border: 1px solid #000; }');
        fwrite($fp, 'td { padding: 5px; border: 1px solid #ccc; }');
        fwrite($fp, '.sheet-title { font-size: 16px; font-weight: bold; margin-top: 20px; margin-bottom: 10px; background-color: #e0e0e0; padding: 5px; }');
        fwrite($fp, '</style>');
        fwrite($fp, '</head>');
        fwrite($fp, '<body>');
        
        // Helper function to escape HTML
        $escape = function($text) {
            return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
        };
        
        // Sheet 1: Student Summary
        fwrite($fp, '<div class="sheet-title">Student Summary</div>');
        fwrite($fp, '<table>');
        
        // Headers
        $summary_headers = [
            'Student ID', 'RFID Code', 'First Name', 'Middle Name', 'Last Name', 'Suffix',
            'Full Name', 'Student IDs', 'Grade Level', 'Grade', 'Section', 'School Year',
            'Guardian First Name', 'Guardian Middle Name', 'Guardian Last Name', 'Guardian Suffix',
            'Guardian Full Name', 'Guardian Relationship', 'Guardian Contact',
            'Graduation Year', 'Graduation Date', 'Archived At',
            'Total Entry Logs', 'Total SMS Logs'
        ];
        
        fwrite($fp, '<tr>');
        foreach ($summary_headers as $header) {
            fwrite($fp, '<th>' . $escape($header) . '</th>');
        }
        fwrite($fp, '</tr>');
        
        // Store entry summaries for separate section
        $entry_summaries = [];
        
        // Data rows
        foreach ($graduated_students as $student) {
            // Count logs
            $entry_count = 0;
            $sms_count = 0;
            
            // Count unique entries by date (count unique days, not total taps)
            $entries_by_date = [];
            
            if (!empty($entry_logs)) {
                foreach ($entry_logs as $log) {
                    if (($log->student_id == $student->student_id) || ($log->rfid_code == $student->rfid_code)) {
                        $entry_count++;
                        
                        // Track unique dates only (1 day = 1 unique entry, regardless of taps)
                        if (!empty($log->log_date)) {
                            $log_date = date('Y-m-d', strtotime($log->log_date));
                            if ($log_date && $log_date != '1970-01-01') {
                                $entries_by_date[$log_date] = true;
                            }
                        }
                    }
                }
            }
            
            if (!empty($sms_logs)) {
                foreach ($sms_logs as $log) {
                    if ($log->student_id == $student->student_id) {
                        $sms_count++;
                    }
                }
            }
            
            // Format entry summary: unique days grouped by year
            $entry_summary = '';
            if (!empty($entries_by_date)) {
                $entries_by_year = [];
                foreach (array_keys($entries_by_date) as $date) {
                    $year = date('Y', strtotime($date));
                    if (!isset($entries_by_year[$year])) {
                        $entries_by_year[$year] = 0;
                    }
                    $entries_by_year[$year]++;
                }
                
                ksort($entries_by_year);
                $year_parts = [];
                foreach ($entries_by_year as $year => $unique_days_count) {
                    $year_parts[] = $year . ': ' . $unique_days_count . ' day' . ($unique_days_count != 1 ? 's' : '');
                }
                $entry_summary = implode(' | ', $year_parts);
            } else {
                $entry_summary = 'No entries';
            }
            
            // Store entry summary for separate section
            $student_full_name = trim(
                ($student->first_name ?? '') . ' ' .
                ($student->middle_name ?? '') . ' ' .
                ($student->last_name ?? '') . ' ' .
                ($student->suffix ?? '')
            );
            $entry_summaries[] = [
                'student_id' => $student->student_id,
                'student_name' => $student_full_name,
                'entry_summary' => $entry_summary
            ];
            
            // Build names
            $guardian_full_name = trim(
                ($student->guardian_first_name ?? '') . ' ' .
                ($student->guardian_middle_name ?? '') . ' ' .
                ($student->guardian_last_name ?? '') . ' ' .
                ($student->guardian_suffix ?? '')
            );
            
            fwrite($fp, '<tr>');
            fwrite($fp, '<td>' . $escape($student->student_id) . '</td>');
            fwrite($fp, '<td>' . $escape($student->rfid_code) . '</td>');
            fwrite($fp, '<td>' . $escape($student->first_name) . '</td>');
            fwrite($fp, '<td>' . $escape($student->middle_name) . '</td>');
            fwrite($fp, '<td>' . $escape($student->last_name) . '</td>');
            fwrite($fp, '<td>' . $escape($student->suffix) . '</td>');
            fwrite($fp, '<td>' . $escape($student_full_name) . '</td>');
            fwrite($fp, '<td>' . $escape($student->student_ids) . '</td>');
            fwrite($fp, '<td>' . $escape($student->grade_level) . '</td>');
            fwrite($fp, '<td>' . $escape($student->grade) . '</td>');
            fwrite($fp, '<td>' . $escape($student->section) . '</td>');
            fwrite($fp, '<td>' . $escape($student->school_year) . '</td>');
            fwrite($fp, '<td>' . $escape($student->guardian_first_name) . '</td>');
            fwrite($fp, '<td>' . $escape($student->guardian_middle_name) . '</td>');
            fwrite($fp, '<td>' . $escape($student->guardian_last_name) . '</td>');
            fwrite($fp, '<td>' . $escape($student->guardian_suffix) . '</td>');
            fwrite($fp, '<td>' . $escape($guardian_full_name) . '</td>');
            fwrite($fp, '<td>' . $escape($student->guardian_relationship) . '</td>');
            fwrite($fp, '<td>' . $escape($student->guardian_contact) . '</td>');
            fwrite($fp, '<td>' . $escape($student->graduation_year) . '</td>');
            fwrite($fp, '<td>' . $escape($student->graduation_date) . '</td>');
            fwrite($fp, '<td>' . $escape($student->archived_at) . '</td>');
            fwrite($fp, '<td>' . $entry_count . '</td>');
            fwrite($fp, '<td>' . $sms_count . '</td>');
            fwrite($fp, '</tr>');
        }
        
        fwrite($fp, '</table>');
        
        // Sheet 2: Entry Summary
        if (!empty($entry_summaries)) {
            fwrite($fp, '<div class="sheet-title">Entry Summary</div>');
            fwrite($fp, '<table>');
            
            $entry_summary_headers = [
                'Student ID', 'Student Name', 'Entry Summary (Unique Days by Year)'
            ];
            
            fwrite($fp, '<tr>');
            foreach ($entry_summary_headers as $header) {
                fwrite($fp, '<th>' . $escape($header) . '</th>');
            }
            fwrite($fp, '</tr>');
            
            foreach ($entry_summaries as $summary) {
                fwrite($fp, '<tr>');
                fwrite($fp, '<td>' . $escape($summary['student_id']) . '</td>');
                fwrite($fp, '<td>' . $escape($summary['student_name']) . '</td>');
                fwrite($fp, '<td>' . $escape($summary['entry_summary']) . '</td>');
                fwrite($fp, '</tr>');
            }
            
            fwrite($fp, '</table>');
        }
        
        // Note: Entry Logs are now summarized in Entry Summary section (unique days by year) to save space
        // Exit Logs are not exported to save space
        
        // Sheet 3: SMS Logs
        if (!empty($sms_logs)) {
            fwrite($fp, '<div class="sheet-title">SMS Logs</div>');
            fwrite($fp, '<table>');
            
            $sms_headers = [
                'SMS Log ID', 'Sent Date', 'Sent Time', 'Student ID', 'Student Name',
                'Grade Level', 'Grade', 'Section', 'Phone Number', 'SMS Message',
                'Status', 'Error Message', 'Message ID', 'Provider'
            ];
            
            fwrite($fp, '<tr>');
            foreach ($sms_headers as $header) {
                fwrite($fp, '<th>' . $escape($header) . '</th>');
            }
            fwrite($fp, '</tr>');
            
            foreach ($sms_logs as $log) {
                $student_name = trim(($log->first_name ?? '') . ' ' . ($log->last_name ?? ''));
                $sent_datetime = $log->sent_at;
                $sent_date = date('Y-m-d', strtotime($sent_datetime));
                $sent_time = date('H:i:s', strtotime($sent_datetime));
                
                fwrite($fp, '<tr>');
                fwrite($fp, '<td>' . $escape($log->id) . '</td>');
                fwrite($fp, '<td>' . $escape($sent_date) . '</td>');
                fwrite($fp, '<td>' . $escape($sent_time) . '</td>');
                fwrite($fp, '<td>' . $escape($log->student_id) . '</td>');
                fwrite($fp, '<td>' . $escape($student_name) . '</td>');
                fwrite($fp, '<td>' . $escape($log->grade_level ?? 'N/A') . '</td>');
                fwrite($fp, '<td>' . $escape($log->grade ?? 'N/A') . '</td>');
                fwrite($fp, '<td>' . $escape($log->section ?? 'N/A') . '</td>');
                fwrite($fp, '<td>' . $escape($log->phone_number) . '</td>');
                fwrite($fp, '<td>' . $escape($log->message) . '</td>');
                fwrite($fp, '<td>' . $escape($log->success ? 'Sent' : 'Failed') . '</td>');
                fwrite($fp, '<td>' . $escape($log->error_message) . '</td>');
                fwrite($fp, '<td>' . $escape($log->message_id) . '</td>');
                fwrite($fp, '<td>' . $escape($log->provider ?? 'gateway') . '</td>');
                fwrite($fp, '</tr>');
            }
            
            fwrite($fp, '</table>');
        }
        
        fwrite($fp, '</body></html>');
        fclose($fp);
        
        return basename($filename);
    }
    
    /**
     * Download page - shows interface for user to choose filename
     */
    public function download_page()
    {
        $filepath = $this->session->userdata('export_file_path');
        $default_filename = $this->session->userdata('export_file_name');
        $file_type = $this->session->userdata('export_file_type');
        
        if (empty($filepath) || !file_exists($filepath)) {
            $this->session->set_flashdata('error', 'Export file not found or has expired. Please export again.');
            redirect('ArchiveLogs');
            return;
        }
        
        $data['default_filename'] = $default_filename;
        $data['file_type'] = $file_type;
        $data['file_size'] = filesize($filepath);
        $data['file_size_mb'] = round(filesize($filepath) / 1048576, 2);
        
        $this->load->view('archivelogs/download', $data);
    }
    
    /**
     * Download export file - allows user to choose filename and location
     */
    public function download_export()
    {
        $filepath = $this->session->userdata('export_file_path');
        $default_filename = $this->session->userdata('export_file_name');
        $file_type = $this->session->userdata('export_file_type');
        
        if (empty($filepath) || !file_exists($filepath)) {
            $this->session->set_flashdata('error', 'Export file not found or has expired.');
            redirect('ArchiveLogs');
            return;
        }
        
        // Get custom filename from user (if provided)
        $custom_filename = $this->input->get('filename');
        if (!empty($custom_filename)) {
            // Sanitize filename
            $custom_filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $custom_filename);
            // Ensure it has the correct extension
            $file_ext = strtolower(pathinfo($default_filename, PATHINFO_EXTENSION));
            if (!preg_match('/\.' . preg_quote($file_ext, '/') . '$/i', $custom_filename)) {
                $custom_filename .= '.' . $file_ext;
            }
            $filename = $custom_filename;
        } else {
            $filename = $default_filename;
        }
        
        // Clean output buffer
        if (ob_get_level() !== 0) {
            @ob_end_clean();
        }
        
        // Determine content type based on file extension
        $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if ($file_ext === 'pdf') {
            header('Content-Type: application/pdf');
        } elseif ($file_ext === 'xls' || $file_ext === 'xlsx') {
            header('Content-Type: application/vnd.ms-excel');
        } elseif ($file_ext === 'zip') {
            header('Content-Type: application/zip');
        } else {
            header('Content-Type: application/octet-stream');
        }
        
        // Use attachment to trigger Save As dialog
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($filepath));
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
        header('Pragma: public');
        header('Expires: 0');
        
        // Read and output file
        readfile($filepath);
        
        // Clear session data after download
        $this->session->unset_userdata('export_file_path');
        $this->session->unset_userdata('export_file_name');
        $this->session->unset_userdata('export_file_type');
        
        exit;
    }
    
    /**
     * Force download a file to the user's browser (legacy method - kept for compatibility)
     */
    private function force_download_file($filepath, $filename)
    {
        if (!file_exists($filepath)) {
            $this->session->set_flashdata('error', 'Export file not found.');
            redirect('ArchiveLogs');
            return;
        }
        
        // Clean output buffer
        if (ob_get_level() !== 0) {
            @ob_end_clean();
        }
        
        // Determine content type based on file extension
        $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if ($file_ext === 'pdf') {
            header('Content-Type: application/pdf');
        } elseif ($file_ext === 'xls' || $file_ext === 'xlsx') {
            header('Content-Type: application/vnd.ms-excel');
        } else {
            header('Content-Type: text/html');
        }
        
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($filepath));
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
        header('Pragma: public');
        header('Expires: 0');
        
        // Read and output file
        readfile($filepath);
        exit;
    }
}

