<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= htmlspecialchars($title) ?> - BAHV
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            border-radius: 8px;
            margin: 4px 10px;
            transition: all 0.3s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background: rgba(255, 255, 255, 0.15);
        }

        .sidebar .nav-link i {
            margin-right: 10px;
        }

        .main-content {
            padding: 30px;
        }

        .card {
            border: none;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.08);
            border-radius: 12px;
        }

        .card-header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: #fff;
            border-radius: 12px 12px 0 0 !important;
            padding: 15px 20px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            border: none;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2a5298 0%, #1e3c72 100%);
        }

        .logo-text {
            color: #fff;
            font-size: 1.2rem;
            font-weight: bold;
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0 sidebar">
                <div class="logo-text">
                    <i class="bi bi-file-earmark-word"></i> Sistem Generate Berita Acara
                </div>
                <nav class="nav flex-column mt-3">
                    <?php $current_url = uri_string(); ?>
                    <a class="nav-link <?= ($current_url == '' || $current_url == '/') ? 'active' : '' ?>"
                        href="<?= base_url('/') ?>">
                        <i class="bi bi-house-door"></i> Dashboard
                    </a>
                    <a class="nav-link <?= (strpos($current_url, 'berita-acara') !== false && strpos($current_url, 'template') === false) ? 'active' : '' ?>"
                        href="<?= base_url('berita-acara') ?>">
                        <i class="bi bi-file-earmark-text"></i> Generate Berita Acara
                    </a>
                    <a class="nav-link <?= (strpos($current_url, 'serah-terima') !== false) ? 'active' : '' ?>"
                        href="<?= base_url('serah-terima') ?>">
                        <i class="bi bi-file-earmark-check"></i> Generate Serah Terima
                    </a>
                    <a class="nav-link <?= (strpos($current_url, 'klaim-alkes') !== false) ? 'active' : '' ?>"
                        href="<?= base_url('klaim-alkes') ?>">
                        <i class="bi bi-heart-pulse"></i> Generate Klaim Alkes
                    </a>
                    <a class="nav-link <?= (strpos($current_url, 'fktp') !== false) ? 'active' : '' ?>"
                        href="<?= base_url('fktp') ?>">
                        <i class="bi bi-building"></i> Kelola FKTP
                    </a>
                    <a class="nav-link <?= ($current_url == 'berita-acara/template') ? 'active' : '' ?>"
                        href="<?= base_url('berita-acara/template') ?>">
                        <i class="bi bi-file-earmark-arrow-up"></i> Upload Template
                    </a>
                    <hr class="my-3" style="border-color: rgba(255,255,255,0.2);">
                    <div class="px-3 py-2 text-white-50 small">
                        <i class="bi bi-person-circle"></i>
                        <?= $this->session->userdata('nama_lengkap') ?? 'Guest' ?>
                    </div>
                    <a class="nav-link text-danger" href="<?= base_url('logout') ?>">
                        <i class="bi bi-box-arrow-left"></i> Logout
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">