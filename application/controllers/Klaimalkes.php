<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Klaimalkes extends MY_Controller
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

    protected $alkesOptions = [
        'Alat Bantu Dengar',
        'Ambulance',
        'Collar Neck',
        'CAPD',
        'Ateplase',
        'Kantung Darah',
        'Protesa Gigi'
    ];

    public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->library('upload');
    }

    /**
     * Halaman generate klaim alkes
     */
    public function index()
    {
        $data = [
            'title' => 'Generate Klaim Alkes',
            'alkesOptions' => $this->alkesOptions,
        ];

        $this->load->view('layouts/header', $data);
        $this->load->view('klaim_alkes/index', $data);
        $this->load->view('layouts/footer');
    }

    /**
     * Generate dokumen Word
     */
    public function generate()
    {
        // Validasi input
        $this->form_validation->set_rules('tanggal_dokumen', 'Tanggal Dokumen', 'required');
        $this->form_validation->set_rules('no_ba', 'Nomor BA', 'required');
        $this->form_validation->set_rules('alkes', 'Alkes', 'required');
        $this->form_validation->set_rules('bulan_pelayanan', 'Bulan Pelayanan', 'required');
        $this->form_validation->set_rules('kasus', 'Jumlah Kasus', 'required|numeric');
        $this->form_validation->set_rules('biaya', 'Biaya', 'required');

        // Cek apakah gambar dari file atau base64
        $gambarBase64 = $this->input->post('gambar_base64');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('errors', validation_errors());
            redirect('klaim-alkes');
        }

        // Konversi tanggal ke format Indonesia
        $tanggalDokumen = $this->input->post('tanggal_dokumen');
        $dateTime = new DateTime($tanggalDokumen);

        $hari = $this->namaHari[(int) $dateTime->format('w')];
        $tanggal = $dateTime->format('j');
        $bulan = $this->namaBulan[(int) $dateTime->format('n') - 1];
        $tahun = $dateTime->format('Y');

        // Konversi bulan pelayanan ke format Indonesia
        $bulanPelayanan = $this->input->post('bulan_pelayanan');
        $bpDateTime = new DateTime($bulanPelayanan . '-01');
        $bultahpel = $this->namaBulan[(int) $bpDateTime->format('n') - 1] . ' ' . $bpDateTime->format('Y');

        // Ambil data form
        $noBa = $this->input->post('no_ba');
        $alkes = $this->input->post('alkes');
        $kasus = $this->input->post('kasus');

        // Parse biaya (remove non-numeric characters except for the number)
        $biayaRaw = $this->input->post('biaya');
        $biaya = preg_replace('/[^0-9]/', '', $biayaRaw);
        $biayaFormatted = 'Rp ' . number_format((float) $biaya, 0, ',', '.');

        // Generate terbilang
        $terbilang = $this->terbilang((float) $biaya) . ' Rupiah';

        // Handle gambar (dari file atau clipboard)
        if (!empty($gambarBase64)) {
            // Dari clipboard (base64)
            $gambarPath = $this->saveBase64Image($gambarBase64);
            if (!$gambarPath) {
                $this->session->set_flashdata('error', 'Gagal menyimpan gambar dari clipboard');
                redirect('klaim-alkes');
            }
        } else {
            // Dari file upload
            $config['upload_path'] = './uploads/temp/';
            $config['allowed_types'] = 'gif|jpg|jpeg|png';
            $config['max_size'] = 5120;
            $config['encrypt_name'] = TRUE;

            $this->upload->initialize($config);

            if (!$this->upload->do_upload('gambar')) {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('klaim-alkes');
            }

            $uploadData = $this->upload->data();
            $gambarPath = './uploads/temp/' . $uploadData['file_name'];
        }

        // Path template
        $templatePath = './uploads/templates/template_klaim_alkes.docx';

        if (!file_exists($templatePath)) {
            if (file_exists($gambarPath)) {
                unlink($gambarPath);
            }
            $this->session->set_flashdata('error', 'Template dokumen tidak ditemukan. Silakan upload template terlebih dahulu.');
            redirect('klaim-alkes');
        }

        try {
            // Load template
            $this->load->library('WordTemplateProcessor', $templatePath);
            $templateProcessor = new WordTemplateProcessor($templatePath);

            // Isi placeholder teks
            $placeholders = [
                'hari' => $hari,
                'tanggal' => $tanggal,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'bultahpel' => $bultahpel,
                'no_ba' => $noBa,
                'alkes' => $alkes,
                'kasus' => $kasus,
                'biaya' => $biayaFormatted,
                'terbilang' => $terbilang,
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
            $outputFileName = 'Klaim_Alkes_' . str_replace(' ', '_', $alkes) . '_' . date('Ymd_His') . '.docx';
            $outputPath = './uploads/output/' . $outputFileName;

            // Buat direktori jika belum ada
            if (!is_dir('./uploads/output')) {
                mkdir('./uploads/output', 0777, true);
            }

            $templateProcessor->saveAs($outputPath);

            // Hapus gambar temporary
            if (file_exists($gambarPath)) {
                unlink($gambarPath);
            }

            // Simpan info file ke session untuk preview
            $this->session->set_userdata('generated_file_alkes', [
                'path' => $outputPath,
                'filename' => $outputFileName,
                'data' => [
                    'hari' => $hari,
                    'tanggal' => $tanggal,
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                    'bultahpel' => $bultahpel,
                    'no_ba' => $noBa,
                    'alkes' => $alkes,
                    'kasus' => $kasus,
                    'biaya' => $biayaFormatted,
                    'terbilang' => $terbilang,
                ],
            ]);

            redirect('klaim-alkes/preview');

        } catch (Exception $e) {
            if (file_exists($gambarPath)) {
                unlink($gambarPath);
            }
            $this->session->set_flashdata('error', 'Gagal generate dokumen: ' . $e->getMessage());
            redirect('klaim-alkes');
        }
    }

    /**
     * Konversi angka ke terbilang
     */
    private function terbilang($angka)
    {
        $angka = abs($angka);
        $huruf = [
            '',
            'Satu',
            'Dua',
            'Tiga',
            'Empat',
            'Lima',
            'Enam',
            'Tujuh',
            'Delapan',
            'Sembilan',
            'Sepuluh',
            'Sebelas'
        ];
        $temp = '';

        if ($angka < 12) {
            $temp = $huruf[$angka];
        } else if ($angka < 20) {
            $temp = $this->terbilang($angka - 10) . ' Belas';
        } else if ($angka < 100) {
            $sisa = $angka % 10;
            $temp = $this->terbilang(floor($angka / 10)) . ' Puluh' . ($sisa > 0 ? ' ' . $this->terbilang($sisa) : '');
        } else if ($angka < 200) {
            $sisa = $angka - 100;
            $temp = 'Seratus' . ($sisa > 0 ? ' ' . $this->terbilang($sisa) : '');
        } else if ($angka < 1000) {
            $sisa = $angka % 100;
            $temp = $this->terbilang(floor($angka / 100)) . ' Ratus' . ($sisa > 0 ? ' ' . $this->terbilang($sisa) : '');
        } else if ($angka < 2000) {
            $sisa = $angka - 1000;
            $temp = 'Seribu' . ($sisa > 0 ? ' ' . $this->terbilang($sisa) : '');
        } else if ($angka < 1000000) {
            $sisa = $angka % 1000;
            $temp = $this->terbilang(floor($angka / 1000)) . ' Ribu' . ($sisa > 0 ? ' ' . $this->terbilang($sisa) : '');
        } else if ($angka < 1000000000) {
            $sisa = $angka % 1000000;
            $temp = $this->terbilang(floor($angka / 1000000)) . ' Juta' . ($sisa > 0 ? ' ' . $this->terbilang($sisa) : '');
        } else if ($angka < 1000000000000) {
            $sisa = $angka % 1000000000;
            $temp = $this->terbilang(floor($angka / 1000000000)) . ' Milyar' . ($sisa > 0 ? ' ' . $this->terbilang($sisa) : '');
        } else if ($angka < 1000000000000000) {
            $sisa = $angka % 1000000000000;
            $temp = $this->terbilang(floor($angka / 1000000000000)) . ' Triliun' . ($sisa > 0 ? ' ' . $this->terbilang($sisa) : '');
        }

        return trim(preg_replace('/\s+/', ' ', $temp));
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
        $fileInfo = $this->session->userdata('generated_file_alkes');

        if (!$fileInfo || !file_exists($fileInfo['path'])) {
            $this->session->set_flashdata('error', 'File tidak ditemukan. Silakan generate ulang.');
            redirect('klaim-alkes');
        }

        $data = [
            'title' => 'Preview Klaim Alkes',
            'fileInfo' => $fileInfo,
        ];

        $this->load->view('layouts/header', $data);
        $this->load->view('klaim_alkes/preview', $data);
        $this->load->view('layouts/footer');
    }

    /**
     * Download file yang sudah digenerate
     */
    public function download()
    {
        $fileInfo = $this->session->userdata('generated_file_alkes');

        if (!$fileInfo || !file_exists($fileInfo['path'])) {
            $this->session->set_flashdata('error', 'File tidak ditemukan. Silakan generate ulang.');
            redirect('klaim-alkes');
        }

        // Hapus session setelah download
        $this->session->unset_userdata('generated_file_alkes');

        $this->load->helper('download');
        force_download($fileInfo['filename'], file_get_contents($fileInfo['path']));
    }
}
