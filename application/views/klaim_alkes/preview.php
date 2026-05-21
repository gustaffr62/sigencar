<h2 class="mb-4">
    <i class="bi bi-eye me-2"></i> Preview Klaim Alkes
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
                <th>Bulan Pelayanan</th>
                <td>
                    <?= htmlspecialchars($fileInfo['data']['bultahpel']) ?>
                </td>
            </tr>
            <tr>
                <th>Nomor BA</th>
                <td>
                    <?= htmlspecialchars($fileInfo['data']['no_ba']) ?>
                </td>
            </tr>
            <tr>
                <th>Alkes</th>
                <td>
                    <?= htmlspecialchars($fileInfo['data']['alkes']) ?>
                </td>
            </tr>
            <tr>
                <th>Jumlah Kasus</th>
                <td>
                    <?= htmlspecialchars($fileInfo['data']['kasus']) ?>
                </td>
            </tr>
            <tr>
                <th>Biaya</th>
                <td>
                    <?= htmlspecialchars($fileInfo['data']['biaya']) ?>
                </td>
            </tr>
            <tr>
                <th>Terbilang</th>
                <td>
                    <?= htmlspecialchars($fileInfo['data']['terbilang']) ?>
                </td>
            </tr>
            <tr>
                <th>Nama File</th>
                <td><code><?= htmlspecialchars($fileInfo['filename']) ?></code></td>
            </tr>
        </table>

        <div class="d-flex gap-2 mt-4">
            <a href="<?= base_url('klaim-alkes/download') ?>" class="btn btn-primary btn-lg">
                <i class="bi bi-download me-2"></i> Download Dokumen
            </a>
            <a href="<?= base_url('klaim-alkes') ?>" class="btn btn-outline-secondary btn-lg">
                <i class="bi bi-arrow-left me-2"></i> Generate Lagi
            </a>
        </div>
    </div>
</div>