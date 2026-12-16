<?php
session_start();
require_once '../config.php';

$db = new Database();

// Cek apakah sudah login sebagai admin dan validasi di database
$akun = require_role('admin', $db);

// Menghitung statistik pengguna
$totalUser = $db->countWhere("users", []);

$totalMahasiswa = $db->countWhere("users", [
    "role" => "mahasiswa"
]);

$totalPemberiKerja = $db->countWhere("users", [
    "role" => "pemberi_kerja"
]);

// Menghitung statistik lowongan
$totalLowongan = $db->countWhere("lowongan", []);

$totalMenunggu = $db->countWhere("lowongan", [
    "status" => "menunggu"
]);

$totalDisetujui = $db->countWhere("lowongan", [
    "status" => "disetujui"
]);

$totalDitolak = $db->countWhere("lowongan", [
    "status" => "ditolak"
]);

// Mengambil data lowongan
$lowonganTerbaru = $db->show("lowongan");

// Mengurutkan dari data terbaru
$lowonganTerbaru = array_reverse($lowonganTerbaru);

// Membatasi tampilan menjadi 5 data
$lowonganTerbaru = array_slice($lowonganTerbaru, 0, 5);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin | Portal Loker</title>

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="../assets/css/adminlte.css">
    <link rel="stylesheet" href="../assets/css/tema.css?v=<?= filemtime(__DIR__ . '/../assets/css/tema.css'); ?>">

    <!-- Bootstrap Icons -->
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
                    <span class="nav-link fw-semibold">
                        Dashboard Admin
                    </span>
                </li>

            </ul>

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <span class="nav-link">
                        <?= e($akun['nama_lengkap'] ?? $akun['username']); ?>
                    </span>
                </li>

                <li class="nav-item">
                    <a href="../logout.php" class="nav-link text-danger">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </a>
                </li>

            </ul>

        </div>

    </nav>


    <!-- SIDEBAR -->
    <aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="index.php" class="brand-link">
                <span class="brand-text fw-light">
                    Portal Loker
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
                            <p>Data Lowongan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="data-pengguna.php" class="nav-link">
                            <i class="nav-icon bi bi-people"></i>
                            <p>Data Pengguna</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="persetujuan.php" class="nav-link">
                            <i class="nav-icon bi bi-check-circle"></i>
                            <p>Persetujuan Lowongan</p>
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


    <!-- KONTEN UTAMA -->
    <main class="app-main">

        <!-- HEADER HALAMAN -->
        <div class="app-content-header">

            <div class="container-fluid">

                <h3 class="mb-1">Dashboard</h3>

                <p class="text-secondary mb-0">
                    Selamat datang di halaman Admin Portal Loker.
                </p>

            </div>

        </div>


        <div class="app-content">

            <div class="container-fluid">

                <!-- STATISTIK PENGGUNA -->
                <div class="row">

                    <!-- Total Pengguna -->
                    <div class="col-lg-3 col-6">

                        <div class="small-box text-bg-primary">

                            <div class="inner">
                                <h3><?= $totalUser ?></h3>
                                <p>Total Pengguna</p>
                            </div>

                            <i class="small-box-icon bi bi-people"></i>

                            <a href="data-pengguna.php"
                               class="small-box-footer">
                                Lihat Detail
                                <i class="bi bi-arrow-right-circle"></i>
                            </a>

                        </div>

                    </div>


                    <!-- Mahasiswa -->
                    <div class="col-lg-3 col-6">

                        <div class="small-box text-bg-success">

                            <div class="inner">
                                <h3><?= $totalMahasiswa ?></h3>
                                <p>Mahasiswa</p>
                            </div>

                            <i class="small-box-icon bi bi-mortarboard"></i>

                            <a href="data-pengguna.php"
                               class="small-box-footer">
                                Lihat Detail
                                <i class="bi bi-arrow-right-circle"></i>
                            </a>

                        </div>

                    </div>


                    <!-- Pemberi Kerja -->
                    <div class="col-lg-3 col-6">

                        <div class="small-box text-bg-warning">

                            <div class="inner">
                                <h3><?= $totalPemberiKerja ?></h3>
                                <p>Pemberi Kerja</p>
                            </div>

                            <i class="small-box-icon bi bi-building"></i>

                            <a href="data-pengguna.php"
                               class="small-box-footer">
                                Lihat Detail
                                <i class="bi bi-arrow-right-circle"></i>
                            </a>

                        </div>

                    </div>


                    <!-- Total Lowongan -->
                    <div class="col-lg-3 col-6">

                        <div class="small-box text-bg-info">

                            <div class="inner">
                                <h3><?= $totalLowongan ?></h3>
                                <p>Total Lowongan</p>
                            </div>

                            <i class="small-box-icon bi bi-briefcase"></i>

                            <a href="data-lowongan.php"
                               class="small-box-footer">
                                Lihat Detail
                                <i class="bi bi-arrow-right-circle"></i>
                            </a>

                        </div>

                    </div>

                </div>


                <!-- STATISTIK STATUS LOWONGAN -->
                <div class="row">

                    <div class="col-lg-4 col-12">

                        <div class="info-box">

                            <span class="info-box-icon text-bg-warning">
                                <i class="bi bi-clock-history"></i>
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text">
                                    Menunggu Persetujuan
                                </span>

                                <span class="info-box-number">
                                    <?= $totalMenunggu ?>
                                </span>
                            </div>

                        </div>

                    </div>


                    <div class="col-lg-4 col-12">

                        <div class="info-box">

                            <span class="info-box-icon text-bg-success">
                                <i class="bi bi-check-circle"></i>
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text">
                                    Lowongan Disetujui
                                </span>

                                <span class="info-box-number">
                                    <?= $totalDisetujui ?>
                                </span>
                            </div>

                        </div>

                    </div>


                    <div class="col-lg-4 col-12">

                        <div class="info-box">

                            <span class="info-box-icon text-bg-danger">
                                <i class="bi bi-x-circle"></i>
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text">
                                    Lowongan Ditolak
                                </span>

                                <span class="info-box-number">
                                    <?= $totalDitolak ?>
                                </span>
                            </div>

                        </div>

                    </div>

                </div>


                <!-- TABEL LOWONGAN TERBARU -->
                <div class="card">

                    <div class="card-header">

                        <h3 class="card-title">
                            <i class="bi bi-briefcase me-1"></i>
                            Lowongan Terbaru
                        </h3>

                        <div class="card-tools">
                            <a href="data-lowongan.php"
                               class="btn btn-primary btn-sm">
                                Lihat Semua
                            </a>
                        </div>

                    </div>


                    <div class="card-body table-responsive p-0">

                        <table class="table table-hover align-middle mb-0">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pekerjaan</th>
                                    <th>Perusahaan</th>
                                    <th>Lokasi</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                            <?php if (!empty($lowonganTerbaru)): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($lowonganTerbaru as $loker): ?>

                                    <tr>

                                        <td><?= $no++ ?></td>

                                        <td>
                                            <?= e($loker['nama_pekerjaan'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= e($loker['nama_perusahaan'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= e($loker['lokasi'] ?? '-') ?>
                                        </td>

                                        <td>

                                            <?php
                                            $status = $loker['status'] ?? '';

                                            if ($status == 'disetujui') {
                                                echo '<span class="badge text-bg-success">Disetujui</span>';
                                            } elseif ($status == 'menunggu') {
                                                echo '<span class="badge text-bg-warning">Menunggu</span>';
                                            } elseif ($status == 'ditolak') {
                                                echo '<span class="badge text-bg-danger">Ditolak</span>';
                                            } else {
                                                echo '<span class="badge text-bg-secondary">Tidak diketahui</span>';
                                            }
                                            ?>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="5" class="text-center p-4">
                                        Belum ada data lowongan.
                                    </td>
                                </tr>

                            <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </main>


    <!-- FOOTER -->
    <footer class="app-footer">

        <strong>Portal Loker</strong> &copy; 2026

        <div class="float-end d-none d-sm-inline">
            Portal Informasi Lowongan Kerja Part Time
        </div>

    </footer>

</div>


<!-- Bootstrap & AdminLTE JS -->
<script src="../assets/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/adminlte.js"></script>

</body>
</html>
