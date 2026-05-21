<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Serahterima extends MY_Controller
{
    protected $namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    protected $namaBulan = [
        'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];

    public function __construct()
    {
        parent::__construct();
        $this->load->model('fktp_model');
        $this->load->library('form_validation');
        $this->load->library('upload');
    }

    /**
     * Halaman generate serah terima
     */
    public function index()
    {
        $data = [
            'title' => 'Generate Serah Terima',
            'fktpList' => $this->fktp_model->get_all(),
        ];

        $this->load->view('layouts/header', $data);
        $this->load->view('serah_terima/index', $data);
        $this->load->view('layouts/footer');
    }

    /**
     * Generate dokumen Word Serah Terima
     */
    public function generate()
    {
        // Validasi input
        $this->form_validation->set_rules('tanggal_dokumen', 'Tanggal Dokumen', 'required');
        $this->form_validation->set_rules('fktp_id', 'FKTP', 'required|numeric');
        $this->form_validation->set_rules('staf', 'Nama Staf', 'required|min_length[3]');

        // Cek apakah gambar dari file atau base64
        $gambarBase64 = $this->input->post('gambar_base64');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('errors', validation_errors());
            redirect('serah-terima');
        }

        // Konversi tanggal ke format Indonesia
        $tanggalDokumen = $this->input->post('tanggal_dokumen');
        $dateTime = new DateTime($tanggalDokumen);

        $hari = $this->namaHari[(int) $dateTime->format('w')];
        $tanggal = $dateTime->format('j');
        $bulan = $this->namaBulan[(int) $dateTime->format('n') - 1];
        $tahun = $dateTime->format('Y');

        // Ambil data FKTP
        $fktp = $this->fktp_model->get_by_id($this->input->post('fktp_id'));

        if (!$fktp) {
            $this->session->set_flashdata('error', 'Data FKTP tidak ditemukan');
            redirect('serah-terima');
        }

        // Ambil nama staf
        $staf = $this->input->post('staf');

        // Handle gambar (dari file atau clipboard)
        if (!empty($gambarBase64)) {
            $gambarPath = $this->saveBase64Image($gambarBase64);
            if (!$gambarPath) {
                $this->session->set_flashdata('error', 'Gagal menyimpan gambar dari clipboard');
                redirect('serah-terima');
            }
        } else {
            $config['upload_path'] = './uploads/temp/';
            $config['allowed_types'] = 'gif|jpg|jpeg|png';
            $config['max_size'] = 5120;
            $config['encrypt_name'] = TRUE;

            $this->upload->initialize($config);

            if (!$this->upload->do_upload('gambar')) {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('serah-terima');
            }

            $uploadData = $this->upload->data();
            $gambarPath = './uploads/temp/' . $uploadData['file_name'];
        }

        // Path template
        $templatePath = './uploads/templates/template_serah_terima.docx';

        if (!file_exists($templatePath)) {
            if (file_exists($gambarPath)) {
                unlink($gambarPath);
            }
            $this->session->set_flashdata('error', 'Template Serah Terima tidak ditemukan. Silakan upload template terlebih dahulu di menu Upload Template.');
            redirect('serah-terima');
        }

        try {
            $this->load->library('WordTemplateProcessor', $templatePath);
            $templateProcessor = new WordTemplateProcessor($templatePath);

            // Isi placeholder teks
            $placeholders = [
                'hari' => $hari,
                'tanggal' => $tanggal,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'nama_fktp' => $fktp['nama_fktp'],
                'kepala_fktp' => $fktp['kepala_fktp'],
                'staf' => $staf,
            ];

            foreach ($placeholders as $key => $value) {
                $templateProcessor->setValue($key, $value);
            }

            // Isi placeholder gambar
            $templateProcessor->setImageValue('gambar', [
                'path' => $gambarPath,
                'width' => 400,
                'height' => 250,
                'ratio' => true,
            ]);

            // Simpan ke file output sementara
            $outputFileName = 'Serah_Terima_' . str_replace(' ', '_', $fktp['nama_fktp']) . '_' . date('Ymd_His') . '.docx';
            $outputPath = './uploads/output/' . $outputFileName;

            if (!is_dir('./uploads/output')) {
                mkdir('./uploads/output', 0777, true);
            }

            $templateProcessor->saveAs($outputPath);

            // Hapus gambar temporary
            if (file_exists($gambarPath)) {
                unlink($gambarPath);
            }

            // Simpan info file ke session untuk preview
            $this->session->set_userdata('generated_file_st', [
                'path' => $outputPath,
                'filename' => $outputFileName,
                'data' => [
                    'hari' => $hari,
                    'tanggal' => $tanggal,
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                    'nama_fktp' => $fktp['nama_fktp'],
                    'kepala_fktp' => $fktp['kepala_fktp'],
                    'staf' => $staf,
                ],
            ]);

            redirect('serah-terima/preview');

        } catch (Exception $e) {
            if (file_exists($gambarPath)) {
                unlink($gambarPath);
            }
            $this->session->set_flashdata('error', 'Gagal generate dokumen: ' . $e->getMessage());
            redirect('serah-terima');
        }
    }

    /**
     * Simpan gambar base64 ke file
     */
    private function saveBase64Image($base64String)
    {
        if (preg_match('/^data:image\/(\w+);base64,/', $base64String, $matches)) {
            $extension = $matches[1];
            $base64String = substr($base64String, strpos($base64String, ',') + 1);
        } else {
            $extension = 'png';
        }

        $imageData = base64_decode($base64String);
        if ($imageData === false) {
            return false;
        }

        $tempDir = './uploads/temp';
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0777, true);
        }

        $fileName = 'clipboard_' . uniqid() . '.' . $extension;
        $filePath = $tempDir . '/' . $fileName;

        if (file_put_contents($filePath, $imageData) === false) {
            return false;
        }

        return $filePath;
    }

    /**
     * Halaman preview sebelum download
     */
    public function preview()
    {
        $fileInfo = $this->session->userdata('generated_file_st');

        if (!$fileInfo || !file_exists($fileInfo['path'])) {
            $this->session->set_flashdata('error', 'File tidak ditemukan. Silakan generate ulang.');
            redirect('serah-terima');
        }

        $data = [
            'title' => 'Preview Serah Terima',
            'fileInfo' => $fileInfo,
        ];

        $this->load->view('layouts/header', $data);
        $this->load->view('serah_terima/preview', $data);
        $this->load->view('layouts/footer');
    }

    /**
     * Download file yang sudah digenerate
     */
    public function download()
    {
        $fileInfo = $this->session->userdata('generated_file_st');

        if (!$fileInfo || !file_exists($fileInfo['path'])) {
            $this->session->set_flashdata('error', 'File tidak ditemukan. Silakan generate ulang.');
            redirect('serah-terima');
        }

        $this->session->unset_userdata('generated_file_st');

        $this->load->helper('download');
        force_download($fileInfo['filename'], file_get_contents($fileInfo['path']));
    }
}
