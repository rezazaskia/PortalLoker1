<?php
session_start();

require_once '../config.php';

$db = new Database();

// Cek login pemberi kerja dan validasi di database
$akun = require_role('pemberi_kerja', $db);

$userId = $akun['id'];

// Mengambil jumlah lowongan milik pemberi kerja
$total = $db->countWhere("lowongan", [
    "user_id" => $userId
]);

$menunggu = $db->countWhere("lowongan", [
    "user_id" => $userId,
    "status" => "menunggu"
]);

$disetujui = $db->countWhere("lowongan", [
    "user_id" => $userId,
    "status" => "disetujui"
]);

$ditolak = $db->countWhere("lowongan", [
    "user_id" => $userId,
    "status" => "ditolak"
]);

// Mengambil daftar lowongan milik pemberi kerja
$dataLowongan = $db->getWhere("lowongan", [
    "user_id" => $userId
]);

$dataLowongan = array_reverse($dataLowongan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Pemberi Kerja</title>

    <link rel="stylesheet" href="../assets/css/adminlte.css">
    <link rel="stylesheet" href="../assets/css/tema.css?v=<?= filemtime(__DIR__ . '/../assets/css/tema.css'); ?>">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- Navbar -->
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

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="nav-link">
                        <?= e($akun['nama_lengkap']); ?>
                    </span>
                </li>
                <li class="nav-item">
                    <a href="../logout.php" class="nav-link text-danger">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="index.php" class="brand-link">
                <span class="brand-text fw-light">
                    Pemberi Kerja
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
                        <a href="tambah-lowongan.php" class="nav-link">
                            <i class="nav-icon bi bi-plus-circle"></i>
                            <p>Tambah Lowongan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="data-lowongan.php" class="nav-link">
                            <i class="nav-icon bi bi-briefcase"></i>
                            <p>Lowongan Saya</p>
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

    <!-- Main Content -->
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3>Dashboard Pemberi Kerja</h3>
                <p>
                    Selamat datang,
                    <strong><?= e($akun['nama_lengkap']); ?></strong>!
                </p>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <!-- Ringkasan -->
                <div class="row">

                    <div class="col-lg-3 col-6">
                        <div class="small-box text-bg-primary">
                            <div class="inner">
                                <h3><?= $total; ?></h3>
                                <p>Total Lowongan</p>
                            </div>
                            <div class="small-box-icon">
                                <i class="bi bi-briefcase"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box text-bg-warning">
                            <div class="inner">
                                <h3><?= $menunggu; ?></h3>
                                <p>Menunggu Persetujuan</p>
                            </div>
                            <div class="small-box-icon">
                                <i class="bi bi-clock-history"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box text-bg-success">
                            <div class="inner">
                                <h3><?= $disetujui; ?></h3>
                                <p>Lowongan Disetujui</p>
                            </div>
                            <div class="small-box-icon">
                                <i class="bi bi-check-circle"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box text-bg-danger">
                            <div class="inner">
                                <h3><?= $ditolak; ?></h3>
                                <p>Lowongan Ditolak</p>
                            </div>
                            <div class="small-box-icon">
                                <i class="bi bi-x-circle"></i>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Daftar Lowongan -->
                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">
                            Daftar Lowongan Saya
                        </h3>

                        <div class="card-tools">
                            <a href="tambah-lowongan.php"
                               class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-circle"></i>
                                Tambah Lowongan
                            </a>
                        </div>
                    </div>

                    <div class="card-body table-responsive">

                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pekerjaan</th>
                                    <th>Perusahaan</th>
                                    <th>Lokasi</th>
                                    <th>Gaji</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                            <?php if (!empty($dataLowongan)): ?>

                                <?php $no = 1; ?>
                                <?php foreach ($dataLowongan as $loker): ?>

                                    <?php $status = $loker['status'] ?? ''; ?>

                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= e($loker['nama_pekerjaan']); ?></td>
                                        <td><?= e($loker['nama_perusahaan']); ?></td>
                                        <td><?= e($loker['lokasi']); ?></td>
                                        <td><?= e($loker['gaji']); ?></td>
                                        <td>
                                            <?php if ($status === 'disetujui'): ?>
                                                <span class="badge bg-success">
                                                    Disetujui
                                                </span>
                                            <?php elseif ($status === 'ditolak'): ?>
                                                <span class="badge bg-danger">
                                                    Ditolak
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark">
                                                    Menunggu
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="6" class="text-center">
                                        Belum ada lowongan yang ditambahkan.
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

</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/adminlte.js"></script>
</body>
</html>
