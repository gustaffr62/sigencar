<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('fktp_model');
    }

    /**
     * Dashboard
     */
    public function index()
    {
        $data = [
            'title' => 'Dashboard',
            'total_fktp' => count($this->fktp_model->get_all()),
        ];

        $this->load->view('layouts/header', $data);
        $this->load->view('home/index', $data);
        $this->load->view('layouts/footer');
    }
}
