<?php
session_start();

require_once '../config.php';

$db = new Database();

// Cek login mahasiswa dan validasi di database
$akun = require_role('mahasiswa', $db);

// Ambil ID dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    $_SESSION['pesan'] = "ID lowongan tidak valid!";
    $_SESSION['pesan_tipe'] = "warning";
    header("Location: data-lowongan.php");
    exit;
}

// Ambil lowongan yang sudah disetujui
$loker = $db->get("lowongan", [
    "id" => $id,
    "status" => "disetujui"
]);

// Jika lowongan tidak ditemukan
if (!$loker) {
    $_SESSION['pesan'] = "Lowongan tidak ditemukan!";
    $_SESSION['pesan_tipe'] = "warning";
    header("Location: data-lowongan.php");
    exit;
}

$waDigits = preg_replace('/[^0-9]/', '', (string)($loker['kontak_whatsapp'] ?? ''));
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Detail Lowongan</title>

    <link rel="stylesheet" href="../assets/css/adminlte.css">
    <link rel="stylesheet" href="../assets/css/tema.css?v=<?= filemtime(__DIR__ . '/../assets/css/tema.css'); ?>">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- NAVBAR -->
    <nav class="app-header navbar navbar-expand bg-body">

        <div class="container-fluid">

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <span class="nav-link fw-bold">
                        Portal Lowongan Kerja
                    </span>
                </li>
            </ul>

            <div class="ms-auto d-flex align-items-center">

                <span class="me-3">
                    <?= e($akun['nama_lengkap']); ?>
                </span>

                <a href="../logout.php"
                   class="text-danger text-decoration-none">

                    <i class="bi bi-box-arrow-right"></i>
                    Logout

                </a>

            </div>

        </div>

    </nav>


    <!-- SIDEBAR -->
    <aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="index.php" class="brand-link">
                <span class="brand-text fw-light">
                    Mahasiswa
                </span>
            </a>
        </div>

        <div class="sidebar-wrapper">

            <nav class="mt-2">

                <ul class="nav sidebar-menu flex-column" role="menu">

                    <li class="nav-item">
                        <a href="index.php" class="nav-link">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="data-lowongan.php" class="nav-link active">
                            <i class="nav-icon bi bi-briefcase"></i>
                            <p>Daftar Lowongan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="../logout.php" class="nav-link">
                            <i class="nav-icon bi bi-box-arrow-right"></i>
                            <p>Logout</p>
                        </a>
                    </li>

                </ul>

            </nav>

        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="app-main">

        <div class="app-content-header">

            <div class="container-fluid">

                <h3>Detail Lowongan Kerja</h3>

                <p>
                    Informasi lengkap mengenai pekerjaan.
                </p>

            </div>

        </div>


        <div class="app-content">

            <div class="container-fluid">

                <div class="card card-primary card-outline">

                    <div class="card-header">

                        <h3 class="card-title">
                            <i class="bi bi-briefcase me-2"></i>
                            Informasi Pekerjaan
                        </h3>

                    </div>


                    <div class="card-body">

                        <span class="badge bg-success mb-2">
                            Tersedia
                        </span>

                        <h3 class="fw-bold">
                            <?= e($loker['nama_pekerjaan']); ?>
                        </h3>

                        <h5 class="text-secondary mb-3">
                            <?= e($loker['nama_perusahaan']); ?>
                        </h5>

                        <hr>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <strong>
                                    <i class="bi bi-tags"></i>
                                    Kategori
                                </strong>

                                <p><?= e($loker['kategori']); ?></p>

                            </div>


                            <div class="col-md-6 mb-3">

                                <strong>
                                    <i class="bi bi-geo-alt"></i>
                                    Lokasi
                                </strong>

                                <p><?= e($loker['lokasi']); ?></p>

                            </div>


                            <div class="col-md-6 mb-3">

                                <strong>
                                    <i class="bi bi-cash"></i>
                                    Gaji
                                </strong>

                                <p>
                                    <?= e($loker['gaji'] ?: 'Tidak dicantumkan'); ?>
                                </p>

                            </div>


                            <div class="col-md-6 mb-3">

                                <strong>
                                    <i class="bi bi-clock"></i>
                                    Jam Kerja
                                </strong>

                                <p>
                                    <?= e($loker['jam_kerja'] ?: 'Tidak dicantumkan'); ?>
                                </p>

                            </div>

                        </div>

                        <hr>

                        <h5 class="fw-bold">
                            Deskripsi Pekerjaan
                        </h5>

                        <p>
                            <?= nl2br(e($loker['deskripsi'])); ?>
                        </p>

                        <hr>

                        <h5 class="fw-bold">
                            Persyaratan
                        </h5>

                        <p>
                            <?= nl2br(e($loker['persyaratan'])); ?>
                        </p>

                        <hr>

                        <h5 class="fw-bold">
                            Informasi Kontak
                        </h5>

                        <p class="mb-2">
                            <i class="bi bi-whatsapp text-success"></i>
                            <?= e($loker['kontak_whatsapp'] ?: 'Tidak dicantumkan'); ?>
                        </p>

                        <?php if ($waDigits !== ''): ?>
                            <a href="https://wa.me/<?= e($waDigits); ?>"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn btn-success btn-sm mb-3">
                                <i class="bi bi-whatsapp"></i>
                                Hubungi via WhatsApp
                            </a>
                        <?php endif; ?>

                        <hr>

                        <p class="text-muted mb-0">
                            <small>
                                Diposting pada:
                                <?= e($loker['created_at']); ?>
                            </small>
                        </p>

                    </div>


                    <div class="card-footer">

                        <a href="data-lowongan.php"
                           class="btn btn-secondary">

                            <i class="bi bi-arrow-left"></i>
                            Kembali ke Daftar Lowongan

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </main>

</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/adminlte.js"></script>

</body>
</html>
