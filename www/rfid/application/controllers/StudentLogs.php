<?php

class StudentLogs extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Topupp_model');
        $this->load->model('Exit_model');
        $this->load->database();
    }

    public function index()          
    {
        $name = $this->input->get('name');
        $grade_level = $this->input->get('grade_level');
        $grade = $this->input->get('grade');
        $section = $this->input->get('section');
        $date = $this->input->get('date');
        $log_type = $this->input->get('log_type'); // entry, exit, or all
    
        $filters = [
            'name' => $name,
            'grade_level' => $grade_level,
            'grade' => $grade,
            'section' => $section,
            'date' => $date,
            'log_type' => $log_type,
        ];
    
        $data['filters'] = $filters;
        
        // Get pagination parameters
        $page = $this->input->get('page') ?: 1;
        $limit = 10; // Show 10 logs per page
        $offset = ($page - 1) * $limit;
        
        // Get total count for statistics
        $data['total_logs'] = $this->get_total_logs_count($filters);
        $data['total_entry_logs'] = $this->get_total_entry_logs_count($filters);
        $data['total_exit_logs'] = $this->get_total_exit_logs_count($filters);
        
        // Get unified logs with pagination
        $data['logs'] = $this->get_unified_logs($filters, $limit, $offset);
        $data['current_page'] = $page;
        $data['total_pages'] = ceil($data['total_logs'] / $limit);
        $data['has_more'] = $page < $data['total_pages'];
        
        $this->load->view('studentlogs/index', $data);
    }

    public function add() {}
    public function update() {}
    public function delete() {}

    /**
     * Get unified logs combining both entry and exit logs
     * Excludes graduated/archived students by default (if status column exists)
     */
    private function get_unified_logs($filters = [], $limit = 200, $offset = 0)
    {
        $unified_logs = [];
        
        // Exclude graduated students unless specifically requested
        // Check if status column exists first
        $has_status_column = $this->db->field_exists('status', 'students');
        $graduated_ids = [];
        
        if ($has_status_column && (!isset($filters['include_graduated']) || !$filters['include_graduated'])) {
            // Filter out logs from graduated students
            $this->db->select('student_id');
            $this->db->from('students');
            $this->db->where('status', 'graduated');
            $graduated_student_ids = $this->db->get()->result_array();
            $graduated_ids = array_column($graduated_student_ids, 'student_id');
        }
        
        // Get entry logs
        if (empty($filters['log_type']) || $filters['log_type'] === 'all' || $filters['log_type'] === 'entry') {
            $entry_logs = $this->Topupp_model->get_logs($filters, 0, 0); // Get all entries first
            foreach ($entry_logs as $log) {
                // Skip if student is graduated (unless include_graduated is true)
                if (!empty($graduated_ids) && isset($log->student_id) && in_array($log->student_id, $graduated_ids)) {
                    continue;
                }
                $unified_logs[] = (object) [
                    'log_type' => 'entry',
                    'rfid_code' => $log->rfid_code,
                    'log_time' => $log->topup_time,
                    'student_ids' => $log->student_ids,
                    'first_name' => $log->first_name,
                    'middle_name' => $log->middle_name,
                    'last_name' => $log->last_name,
                    'grade_level' => $log->grade_level,
                    'grade' => $log->grade,
                    'section' => $log->section,
                    'student_image' => isset($log->student_image) ? $log->student_image : null
                ];
            }
        }
        
        // Get exit logs
        if (empty($filters['log_type']) || $filters['log_type'] === 'all' || $filters['log_type'] === 'exit') {
            $exit_logs = $this->get_exit_logs($filters);
            foreach ($exit_logs as $log) {
                // Skip if student is graduated (unless include_graduated is true)
                if (!empty($graduated_ids) && isset($log->student_id) && in_array($log->student_id, $graduated_ids)) {
                    continue;
                }
                $unified_logs[] = (object) [
                    'log_type' => 'exit',
                    'rfid_code' => $log->rfid_code,
                    'log_time' => $log->exit_time,
                    'student_ids' => $log->student_ids,
                    'first_name' => $log->first_name,
                    'middle_name' => $log->middle_name,
                    'last_name' => $log->last_name,
                    'grade_level' => $log->grade_level,
                    'grade' => $log->grade,
                    'section' => $log->section,
                    'student_image' => isset($log->student_image) ? $log->student_image : null
                ];
            }
        }
        
        // Sort by log time (newest first)
        usort($unified_logs, function($a, $b) {
            return strtotime($b->log_time) - strtotime($a->log_time);
        });
        
        // Apply limit and offset
        if ($limit > 0) {
            $unified_logs = array_slice($unified_logs, $offset, $limit);
        }
        
        return $unified_logs;
    }
    
    /**
     * Get exit logs with student information
     */
    private function get_exit_logs($filters = [])
    {
        // Check if snapshot columns exist in exit_logs
        $has_snapshot = $this->db->field_exists('first_name', 'exit_logs');
        
        if ($has_snapshot) {
            // Use stored snapshot information (prioritize stored old info)
            $this->db->select('
                exit_logs.rfid_code, 
                exit_logs.exit_time, 
                COALESCE(exit_logs.student_ids, students.student_ids) as student_ids, 
                COALESCE(exit_logs.first_name, students.first_name) as first_name, 
                students.middle_name, 
                COALESCE(exit_logs.last_name, students.last_name) as last_name, 
                COALESCE(exit_logs.grade_level, students.grade_level) as grade_level, 
                COALESCE(exit_logs.grade, students.grade) as grade, 
                COALESCE(exit_logs.section, students.section) as section,
                COALESCE(exit_logs.student_image, students.student_image) as student_image
            ');
        } else {
            // Fallback to join if snapshot columns don't exist
            $this->db->select('
                exit_logs.rfid_code, 
                exit_logs.exit_time, 
                students.student_ids, 
                students.first_name, 
                students.middle_name, 
                students.last_name, 
                students.grade_level, 
                students.grade, 
                students.section,
                students.student_image
            ');
        }
        
        $this->db->from('exit_logs');
        $this->db->join('students', 'students.rfid_code = exit_logs.rfid_code', 'inner'); // Use INNER JOIN to only show logs with matching current students

        // Filter by name (first, middle, last)
        if (!empty($filters['name'])) {
            $name = $filters['name'];
            $this->db->group_start()
                     ->like('students.first_name', $name)
                     ->or_like('students.middle_name', $name)
                     ->or_like('students.last_name', $name)
                     ->group_end();
        }

        // Filter by grade level
        if (!empty($filters['grade_level'])) {
            $this->db->where('students.grade_level', $filters['grade_level']);
        }

        // Filter by grade
        if (!empty($filters['grade'])) {
            $this->db->where('students.grade', $filters['grade']);
        }

        // Filter by section
        if (!empty($filters['section'])) {
            $this->db->where('students.section', $filters['section']);
        }

        // Filter by date
        if (!empty($filters['date'])) {
            $this->db->where('DATE(exit_logs.exit_time) =', $filters['date']);
        }

        // Sort by newest first
        $this->db->order_by('exit_logs.exit_time', 'DESC');

        $results = $this->db->get()->result();
        
        // For records without student info (old RFID), look up from historical logs
        foreach ($results as $result) {
            if (empty($result->first_name) && !empty($result->rfid_code)) {
                // Try to find student_id from students_logged_out
                $logged_student = $this->db->where('rfid_code', $result->rfid_code)
                                          ->order_by('log_time', 'DESC')
                                          ->limit(1)
                                          ->get('students_logged_out')
                                          ->row();
                
                // If not found in students_logged_out, try students_logged
                if (!$logged_student) {
                    $logged_student = $this->db->where('rfid_code', $result->rfid_code)
                                              ->order_by('log_time', 'DESC')
                                              ->limit(1)
                                              ->get('students_logged')
                                              ->row();
                }
                
                if ($logged_student && !empty($logged_student->student_id)) {
                    // Get student info by student_id
                    $old_student = $this->db->where('student_id', $logged_student->student_id)
                                           ->get('students')
                                           ->row();
                    
                    if ($old_student) {
                        $result->first_name = $old_student->first_name;
                        $result->middle_name = $old_student->middle_name;
                        $result->last_name = $old_student->last_name;
                        $result->student_ids = $old_student->student_ids;
                        $result->grade_level = $old_student->grade_level;
                        $result->grade = $old_student->grade;
                        $result->section = $old_student->section;
                        $result->student_image = $old_student->student_image;
                    }
                }
            }
        }
        
        return $results;
    }

    /**
     * Get total count of all logs (entry + exit)
     */
    private function get_total_logs_count($filters = [])
    {
        // If filtering by specific log type, only count that type
        if (!empty($filters['log_type'])) {
            if ($filters['log_type'] === 'entry') {
                return $this->get_total_entry_logs_count($filters);
            } elseif ($filters['log_type'] === 'exit') {
                return $this->get_total_exit_logs_count($filters);
            }
        }
        
        // For 'all' or no filter, get both counts
        $entry_count = $this->get_total_entry_logs_count($filters);
        $exit_count = $this->get_total_exit_logs_count($filters);
        return $entry_count + $exit_count;
    }

    /**
     * Get total count of entry logs
     */
    private function get_total_entry_logs_count($filters = [])
    {
        // Only count if we want entry logs or all logs
        if (!empty($filters['log_type']) && $filters['log_type'] === 'exit') {
            return 0;
        }

        // Apply same filters as in get_logs but only count
        $query = $this->db->select('COUNT(*) as count')
                         ->from('topup_logs t')
                         ->join('students s1', 's1.rfid_code = t.rfid_code', 'left');

        // Apply filters
        if (!empty($filters['name'])) {
            $name = $filters['name'];
            $query->group_start()
                  ->like('s1.first_name', $name)
                  ->or_like('s1.middle_name', $name)
                  ->or_like('s1.last_name', $name)
                  ->group_end();
        }

        if (!empty($filters['grade_level'])) {
            $query->where('s1.grade_level', $filters['grade_level']);
        }

        if (!empty($filters['grade'])) {
            $query->where('s1.grade', $filters['grade']);
        }

        if (!empty($filters['section'])) {
            $query->where('s1.section', $filters['section']);
        }

        if (!empty($filters['date'])) {
            $query->where('DATE(t.topup_time) =', $filters['date']);
        }

        return $query->get()->row()->count;
    }

    /**
     * Get total count of exit logs
     */
    private function get_total_exit_logs_count($filters = [])
    {
        // Only count if we want exit logs or all logs
        if (!empty($filters['log_type']) && $filters['log_type'] === 'entry') {
            return 0;
        }

        $query = $this->db->select('COUNT(*) as count')
                         ->from('exit_logs e')
                         ->join('students s2', 's2.rfid_code = e.rfid_code', 'left');

        // Apply filters
        if (!empty($filters['name'])) {
            $name = $filters['name'];
            $query->group_start()
                  ->like('s2.first_name', $name)
                  ->or_like('s2.middle_name', $name)
                  ->or_like('s2.last_name', $name)
                  ->group_end();
        }

        if (!empty($filters['grade_level'])) {
            $query->where('s2.grade_level', $filters['grade_level']);
        }

        if (!empty($filters['grade'])) {
            $query->where('s2.grade', $filters['grade']);
        }

        if (!empty($filters['section'])) {
            $query->where('s2.section', $filters['section']);
        }

        if (!empty($filters['date'])) {
            $query->where('DATE(e.exit_time) =', $filters['date']);
        }

        return $query->get()->row()->count;
    }

    public function export()
    {
        $name = $this->input->get('name');
        $grade_level = $this->input->get('grade_level');
        $grade = $this->input->get('grade');
        $date = $this->input->get('date');
        $section = $this->input->get('section');
        $log_type = $this->input->get('log_type');

        $filters = [
            'name' => $name,
            'grade_level' => $grade_level,
            'grade' => $grade,
            'date' => $date,
            'section' => $section,
            'log_type' => $log_type,
        ];

        // Get unified logs (both entry and exit)
        $rows = $this->get_unified_logs($filters, 0, 0); // 0 => no limit

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=student_logs.csv');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Student ID', 'Student Name', 'Grade + Section', 'Grade Level', 'Log Type', 'DateTime']);

        foreach ($rows as $r) {
            $name = trim(($r->first_name ?? '') . ' ' . ($r->middle_name ?? '') . ' ' . ($r->last_name ?? ''));
            $gradeSection = trim(($r->grade ?? '-') . ' - ' . ($r->section ?? '-'));
            $formatted = $r->log_time ? date('Y-m-d h:i A', strtotime($r->log_time)) : '';
            $logType = $r->log_type === 'entry' ? 'Entry' : 'Exit';
            fputcsv($output, [$r->student_ids, $name, $gradeSection, $r->grade_level, $logType, $formatted]);
        }

        fclose($output);
        exit;
    }

    /**
     * Helper function to format time ago
     */
    private function time_ago($datetime) {
        $time = time() - strtotime($datetime);
        
        if ($time < 60) return 'Just now';
        if ($time < 3600) return floor($time/60) . ' minutes ago';
        if ($time < 86400) return floor($time/3600) . ' hours ago';
        if ($time < 2592000) return floor($time/86400) . ' days ago';
        if ($time < 31536000) return floor($time/2592000) . ' months ago';
        return floor($time/31536000) . ' years ago';
    }

    /**
     * AJAX method to load more logs
     */
    public function load_more()
    {
        header('Content-Type: application/json');
        
        $name = $this->input->get('name');
        $grade_level = $this->input->get('grade_level');
        $grade = $this->input->get('grade');
        $section = $this->input->get('section');
        $date = $this->input->get('date');
        $log_type = $this->input->get('log_type');
        $page = $this->input->get('page') ?: 1;
        
        $filters = [
            'name' => $name,
            'grade_level' => $grade_level,
            'grade' => $grade,
            'section' => $section,
            'date' => $date,
            'log_type' => $log_type,
        ];
        
        $limit = 10;
        $offset = ($page - 1) * $limit;
        
        $logs = $this->get_unified_logs($filters, $limit, $offset);
        
        // Format logs for JSON response
        $formatted_logs = [];
        foreach ($logs as $log) {
            $fullName = trim(($log->first_name ?? '') . ' ' . ($log->middle_name ?? '') . ' ' . ($log->last_name ?? ''));
            $gradeSection = trim(($log->grade ?? '-') . ' - ' . ($log->section ?? '-'));
            $formattedDt = $log->log_time ? date('M d, Y h:i A', strtotime($log->log_time)) : '-';
            
            $timeAgo = '-';
            if ($log->log_time) {
                $time = time() - strtotime($log->log_time);
                if ($time < 60) $timeAgo = 'Just now';
                elseif ($time < 3600) $timeAgo = floor($time/60) . ' min ago';
                elseif ($time < 86400) $timeAgo = floor($time/3600) . ' hrs ago';
                elseif ($time < 2592000) $timeAgo = floor($time/86400) . ' days ago';
                else $timeAgo = floor($time/2592000) . ' months ago';
            }
            
            $studentImage = isset($log->student_image) && $log->student_image ? 
                base_url('uploads/students/' . $log->student_image) : 
                'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMjAiIGZpbGw9IiNlNWU3ZWIiLz4KPC9zdmc+';
            
            $formatted_logs[] = [
                'log_type' => $log->log_type,
                'student_ids' => $log->student_ids ?? '-',
                'full_name' => $fullName ?: 'Unknown Student',
                'grade_level' => $log->grade_level ?? 'Unknown Grade',
                'grade_section' => $gradeSection,
                'formatted_time' => $formattedDt,
                'time_ago' => $timeAgo,
                'student_image' => $studentImage
            ];
        }
        
        $total_logs = $this->get_total_logs_count($filters);
        $total_pages = ceil($total_logs / $limit);
        $has_more = $page < $total_pages;
        
        echo json_encode([
            'success' => true,
            'logs' => $formatted_logs,
            'current_page' => $page,
            'total_pages' => $total_pages,
            'has_more' => $has_more,
            'total_logs' => $total_logs
        ]);
    }
}
