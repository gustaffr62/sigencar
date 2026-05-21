<?php if ($this->session->flashdata('errors')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= $this->session->flashdata('errors') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-pencil me-2"></i> Edit FKTP</h2>
    <a href="<?= base_url('fktp') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= base_url('fktp/update/' . $fktp['id']) ?>" method="post">
            <div class="mb-3">
                <label for="nama_fktp" class="form-label">Nama FKTP <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nama_fktp" name="nama_fktp"
                    value="<?= set_value('nama_fktp', $fktp['nama_fktp']) ?>" placeholder="Masukkan nama FKTP" required>
            </div>
            <div class="mb-3">
                <label for="kepala_fktp" class="form-label">Kepala FKTP <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="kepala_fktp" name="kepala_fktp"
                    value="<?= set_value('kepala_fktp', $fktp['kepala_fktp']) ?>"
                    placeholder="Masukkan nama kepala FKTP" required>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i> Update
                </button>
                <a href="<?= base_url('fktp') ?>" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>