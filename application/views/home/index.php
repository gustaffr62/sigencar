<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= $this->session->flashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<h2 class="mb-4">
    <i class="bi bi-house-door me-2"></i> Dashboard
</h2>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-building" style="font-size: 3rem; color: #1e3c72;"></i>
                <h3 class="mt-3 mb-1">
                    <?= $total_fktp ?>
                </h3>
                <p class="text-muted mb-0">Total FKTP</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-file-earmark-text" style="font-size: 3rem; color: #28a745;"></i>
                <h3 class="mt-3 mb-1">Aktif</h3>
                <p class="text-muted mb-0">Status Sistem</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-person-circle" style="font-size: 3rem; color: #ffc107;"></i>
                <h3 class="mt-3 mb-1">
                    <?= $this->session->userdata('nama_lengkap') ?>
                </h3>
                <p class="text-muted mb-0">Logged in as</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-lightning-charge me-2"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-3">
                    <a href="<?= base_url('berita-acara') ?>" class="btn btn-outline-primary btn-lg">
                        <i class="bi bi-file-earmark-text me-2"></i> Generate Berita Acara
                    </a>
                    <a href="<?= base_url('serah-terima') ?>" class="btn btn-outline-success btn-lg">
                        <i class="bi bi-file-earmark-check me-2"></i> Generate Serah Terima
                    </a>
                    <a href="<?= base_url('fktp') ?>" class="btn btn-outline-secondary btn-lg">
                        <i class="bi bi-building me-2"></i> Kelola Data FKTP
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i> Informasi</h5>
            </div>
            <div class="card-body">
                <h6>Tentang Sistem</h6>
                <p class="text-muted">
                    Sistem ini digunakan untuk generate dokumen Berita Acara Hasil Verifikasi (BAHV)
                    Non Kapitasi dan dokumen Serah Terima berdasarkan template yang telah ditentukan.
                </p>
                <hr>
                <h6>Fitur Utama</h6>
                <ul class="text-muted">
                    <li>Generate Berita Acara dari template</li>
                    <li>Generate Serah Terima dari template</li>
                    <li>Kelola data FKTP</li>
                    <li>Upload gambar via clipboard/file</li>
                </ul>
            </div>
        </div>
    </div>
</div>