<?php

class ManageUsers extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()          
    {
        /*$this->load->view('templates/header');
        $this->load->view('templates/footer');
        $this->load->view('templates/nav');
        */
        
        $this->load->view('manageusers/index');
    }
    public function add(){}
    public function update(){}
    public function delete(){}
}