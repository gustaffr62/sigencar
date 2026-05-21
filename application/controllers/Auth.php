<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    // Kredensial login (hardcoded)
    private $validUsername = 'lia.0905';
    private $validPassword = 'gustaf62';
    private $namaLengkap = 'Lia Kartika';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Halaman Login
     */
    public function login()
    {
        // Jika sudah login, redirect ke home
        if ($this->session->userdata('isLoggedIn')) {
            redirect('/');
        }

        $data = [
            'title' => 'Login'
        ];

        $this->load->view('auth/login', $data);
    }

    /**
     * Proses autentikasi
     */
    public function authenticate()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        // Validasi kredensial
        if ($username === $this->validUsername && $password === $this->validPassword) {
            // Set session
            $this->session->set_userdata([
                'username' => $username,
                'nama_lengkap' => $this->namaLengkap,
                'isLoggedIn' => true
            ]);

            $this->session->set_flashdata('success', 'Login berhasil! Selamat datang.');
            redirect('/');
        }

        $this->session->set_flashdata('error', 'Username atau password salah!');
        redirect('login');
    }

    /**
     * Logout
     */
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login');
    }
}
