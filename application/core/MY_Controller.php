<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Base Controller dengan Auth Check
 * Semua controller yang membutuhkan autentikasi harus extend class ini
 */
class MY_Controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->check_login();
    }

    /**
     * Check apakah user sudah login
     */
    protected function check_login()
    {
        if (!$this->session->userdata('isLoggedIn')) {
            $this->session->set_flashdata('error', 'Silakan login terlebih dahulu.');
            redirect('login');
        }
    }
}
