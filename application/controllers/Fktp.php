<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Fktp extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('fktp_model');
        $this->load->library('form_validation');
    }

    /**
     * Menampilkan daftar semua FKTP
     */
    public function index()
    {
        $data = [
            'title' => 'Kelola Data FKTP',
            'fktp' => $this->fktp_model->get_all(),
        ];

        $this->load->view('layouts/header', $data);
        $this->load->view('fktp/index', $data);
        $this->load->view('layouts/footer');
    }

    /**
     * Form tambah FKTP baru
     */
    public function create()
    {
        $data = [
            'title' => 'Tambah FKTP',
        ];

        $this->load->view('layouts/header', $data);
        $this->load->view('fktp/create', $data);
        $this->load->view('layouts/footer');
    }

    /**
     * Simpan data FKTP baru
     */
    public function store()
    {
        $this->form_validation->set_rules('nama_fktp', 'Nama FKTP', 'required|max_length[255]');
        $this->form_validation->set_rules('kepala_fktp', 'Kepala FKTP', 'required|max_length[255]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('errors', validation_errors());
            redirect('fktp/create');
        }

        $data = [
            'nama_fktp' => $this->input->post('nama_fktp'),
            'kepala_fktp' => $this->input->post('kepala_fktp'),
        ];

        $this->fktp_model->insert($data);
        $this->session->set_flashdata('success', 'Data FKTP berhasil ditambahkan');
        redirect('fktp');
    }

    /**
     * Form edit FKTP
     */
    public function edit($id = null)
    {
        if (!$id) {
            show_404();
        }

        $fktp = $this->fktp_model->get_by_id($id);

        if (!$fktp) {
            show_404();
        }

        $data = [
            'title' => 'Edit FKTP',
            'fktp' => $fktp,
        ];

        $this->load->view('layouts/header', $data);
        $this->load->view('fktp/edit', $data);
        $this->load->view('layouts/footer');
    }

    /**
     * Update data FKTP
     */
    public function update($id = null)
    {
        if (!$id) {
            show_404();
        }

        $fktp = $this->fktp_model->get_by_id($id);

        if (!$fktp) {
            show_404();
        }

        $this->form_validation->set_rules('nama_fktp', 'Nama FKTP', 'required|max_length[255]');
        $this->form_validation->set_rules('kepala_fktp', 'Kepala FKTP', 'required|max_length[255]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('errors', validation_errors());
            redirect('fktp/edit/' . $id);
        }

        $data = [
            'nama_fktp' => $this->input->post('nama_fktp'),
            'kepala_fktp' => $this->input->post('kepala_fktp'),
        ];

        $this->fktp_model->update($id, $data);
        $this->session->set_flashdata('success', 'Data FKTP berhasil diperbarui');
        redirect('fktp');
    }

    /**
     * Hapus data FKTP
     */
    public function delete($id = null)
    {
        if (!$id) {
            show_404();
        }

        $fktp = $this->fktp_model->get_by_id($id);

        if (!$fktp) {
            show_404();
        }

        $this->fktp_model->delete($id);
        $this->session->set_flashdata('success', 'Data FKTP berhasil dihapus');
        redirect('fktp');
    }

    /**
     * API endpoint untuk mendapatkan kepala FKTP berdasarkan ID
     */
    public function get_kepala($id = null)
    {
        $fktp = $this->fktp_model->get_by_id($id);

        if (!$fktp) {
            echo json_encode(['error' => 'Data tidak ditemukan']);
            return;
        }

        echo json_encode([
            'kepala_fktp' => $fktp['kepala_fktp'],
        ]);
    }
}
