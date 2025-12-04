<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DataVisualization extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Visualization_model');
        $this->load->helper('url');
        
        // Check if staff is logged in
        if (!$this->session->userdata('staff_id')) {
            redirect('StaffLogin');
        }
    }

    public function index() {
        // Load all data for visualization
        $data = [];
        
        // Student distribution data
        $data['students_by_grade_level'] = $this->Visualization_model->get_students_by_grade_level();
        $data['students_by_grade'] = $this->Visualization_model->get_students_by_grade();
        $data['students_by_section'] = $this->Visualization_model->get_students_by_section();
        $data['total_students'] = $this->Visualization_model->get_total_students();
        
        // Attendance/Log data
        $data['entry_logs_by_date'] = $this->Visualization_model->get_entry_logs_by_date(30);
        $data['exit_logs_by_date'] = $this->Visualization_model->get_exit_logs_by_date(30);
        $data['entry_logs_by_hour'] = $this->Visualization_model->get_entry_logs_by_hour();
        $data['exit_logs_by_hour'] = $this->Visualization_model->get_exit_logs_by_hour();
        $data['entry_logs_by_day'] = $this->Visualization_model->get_entry_logs_by_day_of_week();
        $data['exit_logs_by_day'] = $this->Visualization_model->get_exit_logs_by_day_of_week();
        
        // Statistics
        $data['total_entry_logs'] = $this->Visualization_model->get_total_entry_logs();
        $data['total_exit_logs'] = $this->Visualization_model->get_total_exit_logs();
        $data['today_entry_logs'] = $this->Visualization_model->get_today_entry_logs();
        $data['today_exit_logs'] = $this->Visualization_model->get_today_exit_logs();
        $data['week_entry_logs'] = $this->Visualization_model->get_week_entry_logs();
        $data['week_exit_logs'] = $this->Visualization_model->get_week_exit_logs();
        $data['month_entry_logs'] = $this->Visualization_model->get_month_entry_logs();
        $data['month_exit_logs'] = $this->Visualization_model->get_month_exit_logs();
        
        // Advanced analytics
        $data['most_active_students'] = $this->Visualization_model->get_most_active_students(10);
        $data['attendance_by_grade_level'] = $this->Visualization_model->get_attendance_by_grade_level();
        $data['average_entries_per_day'] = $this->Visualization_model->get_average_entries_per_day(30);
        $data['average_exits_per_day'] = $this->Visualization_model->get_average_exits_per_day(30);
        $data['unique_students_today'] = $this->Visualization_model->get_unique_students_today();
        $data['monthly_entry_trends'] = $this->Visualization_model->get_monthly_entry_trends();
        $data['monthly_exit_trends'] = $this->Visualization_model->get_monthly_exit_trends();
        $data['gender_distribution'] = $this->Visualization_model->get_gender_distribution();
        
        $this->load->view('datavisualization/index', $data);
    }

    /**
     * API endpoint to get fresh data for real-time updates
     */
    public function get_realtime_data() {
        $data = [
            'today_entry_logs' => $this->Visualization_model->get_today_entry_logs(),
            'today_exit_logs' => $this->Visualization_model->get_today_exit_logs(),
            'unique_students_today' => $this->Visualization_model->get_unique_students_today(),
            'total_students' => $this->Visualization_model->get_total_students(),
        ];
        
        header('Content-Type: application/json');
        echo json_encode($data);
    }
}

