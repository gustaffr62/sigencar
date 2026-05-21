<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= $this->session->flashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= $this->session->flashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<h2 class="mb-4">
    <i class="bi bi-file-earmark-arrow-up me-2"></i> Kelola Template Dokumen
</h2>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i> Template Berita Acara</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <span class="badge <?= $templateBeritaAcaraExists ? 'bg-success' : 'bg-danger' ?>">
                        <?= $templateBeritaAcaraExists ? 'Template Tersedia' : 'Template Belum Ada' ?>
                    </span>
                </div>

                <p class="text-muted small">
                    Template untuk dokumen Berita Acara Hasil Verifikasi Non Kapitasi.
                    Gunakan placeholder berikut dalam template:
                </p>
                <ul class="small">
                    <li><code>{hari}</code> - Nama hari</li>
                    <li><code>{tanggal}</code> - Tanggal</li>
                    <li><code>{bulan}</code> - Nama bulan</li>
                    <li><code>{tahun}</code> - Tahun</li>
                    <li><code>{bultahpel}</code> - Bulan pelayanan</li>
                    <li><code>{nama_fktp}</code> - Nama FKTP</li>
                    <li><code>{kepala_fktp}</code> - Kepala FKTP</li>
                    <li><code>{gambar}</code> - Screenshot</li>
                </ul>

                <form action="<?= base_url('berita-acara/upload-template') ?>" method="post"
                    enctype="multipart/form-data">
                    <input type="hidden" name="template_type" value="berita_acara">
                    <div class="mb-3">
                        <input type="file" class="form-control" name="template" accept=".docx" required>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload me-1"></i> Upload Template
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-file-earmark-check me-2"></i> Template Serah Terima</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <span class="badge <?= $templateSerahTerimaExists ? 'bg-success' : 'bg-danger' ?>">
                        <?= $templateSerahTerimaExists ? 'Template Tersedia' : 'Template Belum Ada' ?>
                    </span>
                </div>

                <p class="text-muted small">
                    Template untuk dokumen Serah Terima.
                    Gunakan placeholder berikut dalam template:
                </p>
                <ul class="small">
                    <li><code>{hari}</code> - Nama hari</li>
                    <li><code>{tanggal}</code> - Tanggal</li>
                    <li><code>{bulan}</code> - Nama bulan</li>
                    <li><code>{tahun}</code> - Tahun</li>
                    <li><code>{nama_fktp}</code> - Nama FKTP</li>
                    <li><code>{kepala_fktp}</code> - Kepala FKTP</li>
                    <li><code>{staf}</code> - Nama Staf</li>
                    <li><code>{gambar}</code> - Screenshot</li>
                </ul>

                <form action="<?= base_url('berita-acara/upload-template') ?>" method="post"
                    enctype="multipart/form-data">
                    <input type="hidden" name="template_type" value="serah_terima">
                    <div class="mb-3">
                        <input type="file" class="form-control" name="template" accept=".docx" required>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload me-1"></i> Upload Template
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-heart-pulse me-2"></i> Template Klaim Alkes</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <span class="badge <?= $templateKlaimAlkesExists ? 'bg-success' : 'bg-danger' ?>">
                        <?= $templateKlaimAlkesExists ? 'Template Tersedia' : 'Template Belum Ada' ?>
                    </span>
                </div>

                <p class="text-muted small">
                    Template untuk dokumen Berita Acara Hasil Verifikasi Klaim Alkes.
                    Gunakan placeholder berikut dalam template:
                </p>
                <ul class="small">
                    <li><code>{hari}</code> - Nama hari</li>
                    <li><code>{tanggal}</code> - Tanggal</li>
                    <li><code>{bulan}</code> - Nama bulan</li>
                    <li><code>{tahun}</code> - Tahun</li>
                    <li><code>{bultahpel}</code> - Bulan pelayanan</li>
                    <li><code>{no_ba}</code> - Nomor BA</li>
                    <li><code>{alkes}</code> - Jenis Alkes</li>
                    <li><code>{kasus}</code> - Jumlah Kasus</li>
                    <li><code>{biaya}</code> - Biaya dalam Rupiah</li>
                    <li><code>{terbilang}</code> - Terbilang biaya</li>
                    <li><code>{gambar}</code> - Screenshot</li>
                </ul>

                <form action="<?= base_url('berita-acara/upload-template') ?>" method="post"
                    enctype="multipart/form-data">
                    <input type="hidden" name="template_type" value="klaim_alkes">
                    <div class="mb-3">
                        <input type="file" class="form-control" name="template" accept=".docx" required>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload me-1"></i> Upload Template
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>