<?php
session_start();

require_once '../config.php';

$db = new Database();

// Cek session pemberi kerja dan validasi di database
$akun = require_role('pemberi_kerja', $db);

$userId = $akun['id'];

$pesan = $_SESSION['pesan'] ?? '';
$pesanTipe = $_SESSION['pesan_tipe'] ?? 'info';
unset($_SESSION['pesan'], $_SESSION['pesan_tipe']);

// Ambil data lowongan milik pemberi kerja
$dataLowongan = $db->getWhere("lowongan", [
    "user_id" => $userId
]);

// Urutkan dari data terbaru
$dataLowongan = array_reverse($dataLowongan);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Lowongan Saya</title>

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
                    Pemberi Kerja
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

                        <a href="tambah-lowongan.php" class="nav-link">

                            <i class="nav-icon bi bi-plus-circle"></i>

                            <p>Tambah Lowongan</p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="data-lowongan.php" class="nav-link active">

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


    <!-- MAIN CONTENT -->
    <main class="app-main">

        <!-- JUDUL HALAMAN -->
        <div class="app-content-header">

            <div class="container-fluid">

                <h3>Lowongan Saya</h3>

                <p>
                    Daftar lowongan pekerjaan yang telah Anda tambahkan.
                </p>

            </div>

        </div>


        <!-- ISI HALAMAN -->
        <div class="app-content">

            <div class="container-fluid">

                <?php if ($pesan !== ''): ?>
                    <div class="alert alert-<?= e($pesanTipe); ?> alert-dismissible fade show" role="alert">
                        <?= e($pesan); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="card">

                    <!-- HEADER CARD -->
                    <div class="card-header">

                        <h3 class="card-title">
                            Data Lowongan Pekerjaan
                        </h3>

                        <div class="card-tools">

                            <a href="tambah-lowongan.php"
                               class="btn btn-primary btn-sm">

                                <i class="bi bi-plus-circle"></i>
                                Tambah Lowongan

                            </a>

                        </div>

                    </div>


                    <!-- TABEL -->
                    <div class="card-body table-responsive">

                        <table class="table table-bordered table-striped">

                            <thead>

                                <tr>

                                    <th>No</th>
                                    <th>Nama Pekerjaan</th>
                                    <th>Perusahaan</th>
                                    <th>Kategori</th>
                                    <th>Lokasi</th>
                                    <th>Gaji</th>
                                    <th>Status</th>
                                    <th>Aksi</th>

                                </tr>

                            </thead>


                            <tbody>

                            <?php if (!empty($dataLowongan)): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($dataLowongan as $loker): ?>

                                    <?php $status = $loker['status'] ?? ''; ?>

                                    <tr>

                                        <td>
                                            <?= $no++; ?>
                                        </td>

                                        <td>
                                            <?= e($loker['nama_pekerjaan']); ?>
                                        </td>

                                        <td>
                                            <?= e($loker['nama_perusahaan']); ?>
                                        </td>

                                        <td>
                                            <?= e($loker['kategori']); ?>
                                        </td>

                                        <td>
                                            <?= e($loker['lokasi']); ?>
                                        </td>

                                        <td>
                                            <?= e($loker['gaji']); ?>
                                        </td>


                                        <!-- STATUS -->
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


                                        <!-- AKSI -->
                                        <td>

                                            <!-- TOMBOL EDIT -->
                                            <a href="edit-lowongan.php?id=<?= (int)$loker['id']; ?>"
                                               class="btn btn-warning btn-sm"
                                               title="Edit">

                                                <i class="bi bi-pencil"></i>

                                            </a>


                                            <!-- TOMBOL HAPUS -->
                                            <form action="hapus-lowongan.php"
                                                  method="POST"
                                                  style="display:inline;"
                                                  onsubmit="return confirm('Yakin ingin menghapus lowongan ini?')">

                                                <input type="hidden"
                                                       name="csrf_token"
                                                       value="<?= e(csrf_token()); ?>">

                                                <input type="hidden"
                                                       name="id"
                                                       value="<?= (int)$loker['id']; ?>">

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        title="Hapus">

                                                    <i class="bi bi-trash"></i>

                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>


                            <?php else: ?>

                                <tr>

                                    <td colspan="8" class="text-center">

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
