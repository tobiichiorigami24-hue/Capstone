<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Visitor_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
    
    /**
     * Insert a new visitor
     */
    public function insert_visitor($data)
    {
        try {
            $result = $this->db->insert('visitors', $data);
            return $result !== false;
        } catch (Exception $e) {
            log_message('error', 'Visitor insert error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get visitor by RFID code
     */
    public function get_by_rfid($rfid_code)
    {
        return $this->db->get_where('visitors', ['rfid_code' => $rfid_code])->row();
    }
    
    /**
     * Check if RFID code already exists
     */
    public function is_rfid_exists($rfid_code)
    {
        try {
            $result = $this->db->where('rfid_code', $rfid_code)->get('visitors')->row();
            return $result !== null;
        } catch (Exception $e) {
            log_message('error', 'Visitor RFID check error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get all visitors
     */
    public function get_all_visitors()
    {
        return $this->db->order_by('registered_at', 'DESC')->get('visitors')->result();
    }
    
    /**
     * Get visitors count for today
     */
    public function get_today_count()
    {
        return $this->db->where('DATE(registered_at)', date('Y-m-d'))->count_all_results('visitors');
    }
}


