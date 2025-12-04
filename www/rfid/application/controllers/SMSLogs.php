<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SMS Logs Controller
 * Holy Family Academy RFID System
 * 
 * View SMS notification logs for admin
 */
class SMSLogs extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->database();
        $this->load->helper('url');
        
        // Check if staff is logged in (optional - uncomment if needed)
        // if (!$this->session->userdata('staff_id')) {
        //     redirect('StaffLogin');
        // }
    }

    /**
     * Display SMS logs page
     */
    public function index() {
        // Get all SMS logs ordered by most recent first
        $this->db->order_by('sent_at', 'DESC');
        $query = $this->db->get('sms_logs');
        $data['logs'] = $query->result();
        
        // Get statistics
        $data['total_logs'] = $this->db->count_all_results('sms_logs');
        $this->db->where('status', 'Sent');
        $data['sent_count'] = $this->db->count_all_results('sms_logs');
        $this->db->where('status', 'Simulated');
        $data['simulated_count'] = $this->db->count_all_results('sms_logs');
        $this->db->where('status', 'Failed');
        $data['failed_count'] = $this->db->count_all_results('sms_logs');
        
        $this->load->view('smslogs/index', $data);
    }

    /**
     * Get SMS logs as JSON (for AJAX requests)
     */
    public function get_logs() {
        $this->db->order_by('sent_at', 'DESC');
        $query = $this->db->get('sms_logs');
        $logs = $query->result_array();
        
        $this->output->set_content_type('application/json');
        echo json_encode($logs);
    }
}

