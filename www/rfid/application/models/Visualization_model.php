<?php
date_default_timezone_set('Asia/Manila');

class Visualization_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get student count by grade level
     */
    public function get_students_by_grade_level() {
        $this->db->select("
            CASE 
                WHEN grade_level = 'High School' THEN 'Junior High School'
                ELSE grade_level 
            END as grade_level, 
            COUNT(*) as count
        ");
        $this->db->from('students');
        $this->db->group_by("
            CASE 
                WHEN grade_level = 'High School' THEN 'Junior High School'
                ELSE grade_level 
            END
        ");
        $this->db->order_by('grade_level');
        return $this->db->get()->result();
    }

    /**
     * Get student count by grade
     */
    public function get_students_by_grade() {
        $this->db->select("
            grade,
            CASE 
                WHEN grade_level = 'High School' THEN 'Junior High School'
                ELSE grade_level 
            END as grade_level,
            COUNT(*) as count
        ");
        $this->db->from('students');
        $this->db->group_by("
            grade,
            CASE 
                WHEN grade_level = 'High School' THEN 'Junior High School'
                ELSE grade_level 
            END
        ");
        $this->db->order_by('grade');
        return $this->db->get()->result();
    }

    /**
     * Get student count by section
     */
    public function get_students_by_section() {
        $this->db->select("
            section,
            CASE 
                WHEN grade_level = 'High School' THEN 'Junior High School'
                ELSE grade_level 
            END as grade_level,
            grade,
            COUNT(*) as count
        ");
        $this->db->from('students');
        $this->db->group_by("
            section,
            CASE 
                WHEN grade_level = 'High School' THEN 'Junior High School'
                ELSE grade_level 
            END,
            grade
        ");
        $this->db->order_by('section');
        return $this->db->get()->result();
    }

    /**
     * Get total students count
     */
    public function get_total_students() {
        return $this->db->count_all('students');
    }

    /**
     * Get entry logs count by date (last 30 days)
     */
    public function get_entry_logs_by_date($days = 30) {
        $this->db->select("DATE(topup_time) as log_date, COUNT(*) as count");
        $this->db->from('topup_logs');
        $this->db->where('topup_time >=', date('Y-m-d', strtotime("-$days days")));
        $this->db->group_by('DATE(topup_time)');
        $this->db->order_by('log_date', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Get exit logs count by date (last 30 days)
     */
    public function get_exit_logs_by_date($days = 30) {
        $this->db->select("DATE(exit_time) as log_date, COUNT(*) as count");
        $this->db->from('exit_logs');
        $this->db->where('exit_time >=', date('Y-m-d', strtotime("-$days days")));
        $this->db->group_by('DATE(exit_time)');
        $this->db->order_by('log_date', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Get entry logs by hour (peak hours analysis)
     */
    public function get_entry_logs_by_hour() {
        $this->db->select("HOUR(topup_time) as hour, COUNT(*) as count");
        $this->db->from('topup_logs');
        $this->db->where('topup_time >=', date('Y-m-d', strtotime('-7 days')));
        $this->db->group_by('HOUR(topup_time)');
        $this->db->order_by('hour', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Get exit logs by hour (peak hours analysis)
     */
    public function get_exit_logs_by_hour() {
        $this->db->select("HOUR(exit_time) as hour, COUNT(*) as count");
        $this->db->from('exit_logs');
        $this->db->where('exit_time >=', date('Y-m-d', strtotime('-7 days')));
        $this->db->group_by('HOUR(exit_time)');
        $this->db->order_by('hour', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Get entry logs by day of week
     */
    public function get_entry_logs_by_day_of_week() {
        $this->db->select("DAYNAME(topup_time) as day_name, DAYOFWEEK(topup_time) as day_num, COUNT(*) as count");
        $this->db->from('topup_logs');
        $this->db->where('topup_time >=', date('Y-m-d', strtotime('-30 days')));
        $this->db->group_by('day_name, day_num');
        $this->db->order_by('day_num', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Get exit logs by day of week
     */
    public function get_exit_logs_by_day_of_week() {
        $this->db->select("DAYNAME(exit_time) as day_name, DAYOFWEEK(exit_time) as day_num, COUNT(*) as count");
        $this->db->from('exit_logs');
        $this->db->where('exit_time >=', date('Y-m-d', strtotime('-30 days')));
        $this->db->group_by('day_name, day_num');
        $this->db->order_by('day_num', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Get total entry logs count
     */
    public function get_total_entry_logs() {
        return $this->db->count_all('topup_logs');
    }

    /**
     * Get total exit logs count
     */
    public function get_total_exit_logs() {
        return $this->db->count_all('exit_logs');
    }

    /**
     * Get today's entry logs count
     */
    public function get_today_entry_logs() {
        $this->db->where('DATE(topup_time)', date('Y-m-d'));
        $this->db->from('topup_logs');
        return $this->db->count_all_results();
    }

    /**
     * Get today's exit logs count
     */
    public function get_today_exit_logs() {
        $this->db->where('DATE(exit_time)', date('Y-m-d'));
        $this->db->from('exit_logs');
        return $this->db->count_all_results();
    }

    /**
     * Get this week's entry logs count
     */
    public function get_week_entry_logs() {
        $this->db->where('YEARWEEK(topup_time, 1) = YEARWEEK(CURDATE(), 1)');
        $this->db->from('topup_logs');
        return $this->db->count_all_results();
    }

    /**
     * Get this week's exit logs count
     */
    public function get_week_exit_logs() {
        $this->db->where('YEARWEEK(exit_time, 1) = YEARWEEK(CURDATE(), 1)');
        $this->db->from('exit_logs');
        return $this->db->count_all_results();
    }

    /**
     * Get this month's entry logs count
     */
    public function get_month_entry_logs() {
        $this->db->where('YEAR(topup_time)', date('Y'));
        $this->db->where('MONTH(topup_time)', date('m'));
        $this->db->from('topup_logs');
        return $this->db->count_all_results();
    }

    /**
     * Get this month's exit logs count
     */
    public function get_month_exit_logs() {
        $this->db->where('YEAR(exit_time)', date('Y'));
        $this->db->where('MONTH(exit_time)', date('m'));
        $this->db->from('exit_logs');
        return $this->db->count_all_results();
    }

    /**
     * Get most active students (by entry logs)
     */
    public function get_most_active_students($limit = 10) {
        $this->db->select('students.first_name, students.last_name, students.grade, students.section, students.student_image, COUNT(*) as entry_count');
        $this->db->from('topup_logs');
        $this->db->join('students', 'topup_logs.rfid_code = students.rfid_code', 'left');
        $this->db->where('topup_logs.topup_time >=', date('Y-m-d', strtotime('-30 days')));
        $this->db->group_by('topup_logs.rfid_code');
        $this->db->order_by('entry_count', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    /**
     * Get attendance rate by grade level (students who have logged in today)
     */
    public function get_attendance_by_grade_level() {
        // Get total students by grade level
        $this->db->select("
            CASE 
                WHEN grade_level = 'High School' THEN 'Junior High School'
                ELSE grade_level 
            END as grade_level,
            COUNT(*) as total_students
        ");
        $this->db->from('students');
        $this->db->group_by("
            CASE 
                WHEN grade_level = 'High School' THEN 'Junior High School'
                ELSE grade_level 
            END
        ");
        $total_query = $this->db->get();
        $totals = [];
        foreach ($total_query->result() as $row) {
            $totals[$row->grade_level] = $row->total_students;
        }

        // Get students who logged in today by grade level
        $this->db->select("
            CASE 
                WHEN students.grade_level = 'High School' THEN 'Junior High School'
                ELSE students.grade_level 
            END as grade_level,
            COUNT(DISTINCT topup_logs.rfid_code) as present_students
        ");
        $this->db->from('topup_logs');
        $this->db->join('students', 'topup_logs.rfid_code = students.rfid_code', 'left');
        $this->db->where('DATE(topup_logs.topup_time)', date('Y-m-d'));
        $this->db->group_by("
            CASE 
                WHEN students.grade_level = 'High School' THEN 'Junior High School'
                ELSE students.grade_level 
            END
        ");
        $present_query = $this->db->get();

        $result = [];
        foreach ($present_query->result() as $row) {
            $grade_level = $row->grade_level;
            $total = isset($totals[$grade_level]) ? $totals[$grade_level] : 0;
            $present = $row->present_students;
            $percentage = $total > 0 ? round(($present / $total) * 100, 2) : 0;
            
            $result[] = (object)[
                'grade_level' => $grade_level,
                'total_students' => $total,
                'present_students' => $present,
                'attendance_percentage' => $percentage
            ];
        }

        return $result;
    }

    /**
     * Get average entries per day (last 30 days)
     */
    public function get_average_entries_per_day($days = 30) {
        $this->db->select('COUNT(*) as total');
        $this->db->from('topup_logs');
        $this->db->where('topup_time >=', date('Y-m-d', strtotime("-$days days")));
        $result = $this->db->get()->row();
        return $result ? round($result->total / $days, 2) : 0;
    }

    /**
     * Get average exits per day (last 30 days)
     */
    public function get_average_exits_per_day($days = 30) {
        $this->db->select('COUNT(*) as total');
        $this->db->from('exit_logs');
        $this->db->where('exit_time >=', date('Y-m-d', strtotime("-$days days")));
        $result = $this->db->get()->row();
        return $result ? round($result->total / $days, 2) : 0;
    }

    /**
     * Get unique students who logged in today
     */
    public function get_unique_students_today() {
        $this->db->select('COUNT(DISTINCT rfid_code) as count');
        $this->db->from('topup_logs');
        $this->db->where('DATE(topup_time)', date('Y-m-d'));
        $result = $this->db->get()->row();
        return $result ? $result->count : 0;
    }

    /**
     * Get monthly entry trends (last 12 months)
     */
    public function get_monthly_entry_trends() {
        $this->db->select("DATE_FORMAT(topup_time, '%Y-%m') as month, COUNT(*) as count");
        $this->db->from('topup_logs');
        $this->db->where('topup_time >=', date('Y-m-d', strtotime('-12 months')));
        $this->db->group_by('month');
        $this->db->order_by('month', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Get monthly exit trends (last 12 months)
     */
    public function get_monthly_exit_trends() {
        $this->db->select("DATE_FORMAT(exit_time, '%Y-%m') as month, COUNT(*) as count");
        $this->db->from('exit_logs');
        $this->db->where('exit_time >=', date('Y-m-d', strtotime('-12 months')));
        $this->db->group_by('month');
        $this->db->order_by('month', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Get gender distribution
     */
    public function get_gender_distribution() {
        // Check if gender column exists first
        if (!$this->db->field_exists('gender', 'students')) {
            return [];
        }
        
        $this->db->select('gender, COUNT(*) as count');
        $this->db->from('students');
        $this->db->where('gender IS NOT NULL');
        $this->db->where("gender != ''");
        $this->db->group_by('gender');
        return $this->db->get()->result();
    }
}

