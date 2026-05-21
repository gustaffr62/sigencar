<h2 class="mb-4">
    <i class="bi bi-eye me-2"></i> Preview Serah Terima
</h2>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-file-earmark-word me-2"></i> Dokumen Berhasil Dibuat</h5>
    </div>
    <div class="card-body">
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-2"></i> Dokumen berhasil digenerate!
        </div>

        <h5>Data yang Diisi:</h5>
        <table class="table table-bordered">
            <tr>
                <th width="200">Hari</th>
                <td>
                    <?= htmlspecialchars($fileInfo['data']['hari']) ?>
                </td>
            </tr>
            <tr>
                <th>Tanggal</th>
                <td>
                    <?= htmlspecialchars($fileInfo['data']['tanggal']) ?>
                    <?= htmlspecialchars($fileInfo['data']['bulan']) ?>
                    <?= htmlspecialchars($fileInfo['data']['tahun']) ?>
                </td>
            </tr>
            <tr>
                <th>Nama FKTP</th>
                <td>
                    <?= htmlspecialchars($fileInfo['data']['nama_fktp']) ?>
                </td>
            </tr>
            <tr>
                <th>Kepala FKTP</th>
                <td>
                    <?= htmlspecialchars($fileInfo['data']['kepala_fktp']) ?>
                </td>
            </tr>
            <tr>
                <th>Nama Staf</th>
                <td>
                    <?= htmlspecialchars($fileInfo['data']['staf']) ?>
                </td>
            </tr>
            <tr>
                <th>Nama File</th>
                <td><code><?= htmlspecialchars($fileInfo['filename']) ?></code></td>
            </tr>
        </table>

        <div class="d-flex gap-2 mt-4">
            <a href="<?= base_url('serah-terima/download') ?>" class="btn btn-primary btn-lg">
                <i class="bi bi-download me-2"></i> Download Dokumen
            </a>
            <a href="<?= base_url('serah-terima') ?>" class="btn btn-outline-secondary btn-lg">
                <i class="bi bi-arrow-left me-2"></i> Generate Lagi
            </a>
        </div>
    </div>
</div>