<?php
session_start();

require_once '../config.php';

$db = new Database();

// Cek login mahasiswa dan validasi di database
$akun = require_role('mahasiswa', $db);

// Ambil hanya lowongan yang sudah disetujui admin
$dataLowongan = $db->getWhere("lowongan", [
    "status" => "disetujui"
]);

// Urutkan dari yang terbaru
$dataLowongan = array_reverse($dataLowongan);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard Mahasiswa</title>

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

                        <a href="index.php" class="nav-link active">

                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="data-lowongan.php" class="nav-link">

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

        <!-- HEADER -->
        <div class="app-content-header">

            <div class="container-fluid">

                <h3>Dashboard Mahasiswa</h3>

                <p>
                    Selamat datang,
                    <strong><?= e($akun['nama_lengkap']); ?></strong>!
                    Temukan pekerjaan part time yang sesuai dengan kebutuhanmu.
                </p>

            </div>

        </div>


        <!-- CONTENT -->
        <div class="app-content">

            <div class="container-fluid">

                <!-- INFORMASI -->
                <div class="row">

                    <div class="col-lg-4 col-12">

                        <div class="small-box text-bg-primary">

                            <div class="inner">

                                <h3><?= count($dataLowongan); ?></h3>

                                <p>Lowongan Tersedia</p>

                            </div>

                            <div class="small-box-icon">
                                <i class="bi bi-briefcase"></i>
                            </div>

                        </div>

                    </div>

                </div>


                <!-- DAFTAR LOWONGAN -->
                <div class="card">

                    <div class="card-header">

                        <h3 class="card-title">
                            Lowongan Kerja Terbaru
                        </h3>

                        <div class="card-tools">

                            <a href="data-lowongan.php"
                               class="btn btn-primary btn-sm">

                                Lihat Semua

                            </a>

                        </div>

                    </div>


                    <div class="card-body">

                        <?php if (!empty($dataLowongan)): ?>

                            <div class="row">

                                <?php
                                // Tampilkan maksimal 6 lowongan terbaru
                                $lowonganTerbaru = array_slice($dataLowongan, 0, 6);
                                ?>

                                <?php foreach ($lowonganTerbaru as $loker): ?>

                                    <div class="col-md-4 mb-3">

                                        <div class="card h-100 shadow-sm">

                                            <div class="card-body">

                                                <span class="badge bg-success mb-2">
                                                    Tersedia
                                                </span>

                                                <h5 class="fw-bold">
                                                    <?= e($loker['nama_pekerjaan']); ?>
                                                </h5>

                                                <p class="mb-2">
                                                    <i class="bi bi-building"></i>
                                                    <?= e($loker['nama_perusahaan']); ?>
                                                </p>

                                                <p class="mb-2">
                                                    <i class="bi bi-geo-alt"></i>
                                                    <?= e($loker['lokasi']); ?>
                                                </p>

                                                <p class="mb-2">
                                                    <i class="bi bi-tags"></i>
                                                    <?= e($loker['kategori']); ?>
                                                </p>

                                                <p class="mb-3">
                                                    <i class="bi bi-cash"></i>
                                                    <?= e($loker['gaji'] ?: 'Gaji dibicarakan'); ?>
                                                </p>

                                                <a href="detail-lowongan.php?id=<?= (int)$loker['id']; ?>"
                                                   class="btn btn-primary btn-sm w-100">

                                                    <i class="bi bi-eye"></i>
                                                    Lihat Detail

                                                </a>

                                            </div>

                                        </div>

                                    </div>

                                <?php endforeach; ?>

                            </div>

                        <?php else: ?>

                            <div class="text-center p-4">

                                <i class="bi bi-briefcase fs-1 text-secondary"></i>

                                <h5 class="mt-3">
                                    Belum Ada Lowongan
                                </h5>

                                <p class="text-muted">
                                    Saat ini belum ada lowongan yang tersedia.
                                    Silakan kunjungi kembali nanti.
                                </p>

                            </div>

                        <?php endif; ?>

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
