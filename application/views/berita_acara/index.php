<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= $this->session->flashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('errors')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= $this->session->flashdata('errors') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<h2 class="mb-4">
    <i class="bi bi-file-earmark-text me-2"></i> Generate Berita Acara Hasil Verifikasi Non Kapitasi
</h2>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-gear me-2"></i> Form Generate Dokumen</h5>
    </div>
    <div class="card-body">
        <form action="<?= base_url('berita-acara/generate') ?>" method="post" enctype="multipart/form-data"
            id="generateForm">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tanggal_dokumen" class="form-label">Tanggal Dokumen <span
                                class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tanggal_dokumen" name="tanggal_dokumen"
                            value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="bulan_pelayanan" class="form-label">Bulan Pelayanan <span
                                class="text-danger">*</span></label>
                        <input type="month" class="form-control" id="bulan_pelayanan" name="bulan_pelayanan"
                            value="<?= date('Y-m') ?>" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="fktp_id" class="form-label">Pilih FKTP <span class="text-danger">*</span></label>
                        <select class="form-select" id="fktp_id" name="fktp_id" required>
                            <option value="">-- Pilih FKTP --</option>
                            <?php foreach ($fktpList as $fktp): ?>
                                <option value="<?= $fktp['id'] ?>"
                                    data-kepala="<?= htmlspecialchars($fktp['kepala_fktp']) ?>">
                                    <?= htmlspecialchars($fktp['nama_fktp']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="kepala_fktp" class="form-label">Kepala FKTP</label>
                        <input type="text" class="form-control" id="kepala_fktp" readonly placeholder="Otomatis terisi">
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Screenshot <span class="text-danger">*</span></label>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-2">
                            <label class="form-label small text-muted">Upload dari File:</label>
                            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-2">
                            <label class="form-label small text-muted">Atau Paste dari Clipboard (Ctrl+V):</label>
                            <div id="paste-area" class="border rounded p-3 text-center"
                                style="min-height: 100px; cursor: pointer; background: #f8f9fa;">
                                <i class="bi bi-clipboard" style="font-size: 2rem; color: #6c757d;"></i>
                                <p class="mb-0 text-muted small">Klik di sini lalu tekan Ctrl+V</p>
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" id="gambar_base64" name="gambar_base64">
                <div id="preview-container" class="mt-3" style="display: none;">
                    <label class="form-label small text-muted">Preview:</label>
                    <div class="border rounded p-2">
                        <img id="preview-image" src="" class="img-fluid" style="max-height: 300px;">
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-danger mt-2" id="clear-image">
                        <i class="bi bi-x-lg"></i> Hapus Gambar
                    </button>
                </div>
            </div>

            <hr>
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-file-earmark-word me-2"></i> Generate Dokumen
            </button>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Auto-fill kepala FKTP
        document.getElementById('fktp_id').addEventListener('change', function () {
            var selected = this.options[this.selectedIndex];
            document.getElementById('kepala_fktp').value = selected.dataset.kepala || '';
        });

        // Paste from clipboard
        var pasteArea = document.getElementById('paste-area');
        var gambarBase64 = document.getElementById('gambar_base64');
        var previewContainer = document.getElementById('preview-container');
        var previewImage = document.getElementById('preview-image');
        var gambarInput = document.getElementById('gambar');

        pasteArea.addEventListener('click', function () {
            this.focus();
        });

        document.addEventListener('paste', function (e) {
            var items = e.clipboardData.items;
            for (var i = 0; i < items.length; i++) {
                if (items[i].type.indexOf('image') !== -1) {
                    var blob = items[i].getAsFile();
                    var reader = new FileReader();
                    reader.onload = function (event) {
                        gambarBase64.value = event.target.result;
                        previewImage.src = event.target.result;
                        previewContainer.style.display = 'block';
                        gambarInput.value = '';
                    };
                    reader.readAsDataURL(blob);
                    break;
                }
            }
        });

        // File input preview
        gambarInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                var reader = new FileReader();
                reader.onload = function (event) {
                    previewImage.src = event.target.result;
                    previewContainer.style.display = 'block';
                    gambarBase64.value = '';
                };
                reader.readAsDataURL(this.files[0]);
            }
        });

        // Clear image
        document.getElementById('clear-image').addEventListener('click', function () {
            gambarBase64.value = '';
            gambarInput.value = '';
            previewContainer.style.display = 'none';
            previewImage.src = '';
        });
    });
</script>