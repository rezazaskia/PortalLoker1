<?php
session_start();
require_once '../config.php';

$db = new Database();

// Cek login admin
$akun = require_role('admin', $db);

// Proses hapus lowongan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {

    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $_SESSION['pesan'] = "Permintaan tidak valid. Silakan coba lagi.";
        $_SESSION['pesan_tipe'] = "danger";
    } else {
        $id = (int) ($_POST['id'] ?? 0);

        if ($id > 0 && $db->del("lowongan", ["id" => $id]) > 0) {
            $_SESSION['pesan'] = "Lowongan berhasil dihapus.";
            $_SESSION['pesan_tipe'] = "success";
        } else {
            $_SESSION['pesan'] = "Lowongan gagal dihapus atau tidak ditemukan.";
            $_SESSION['pesan_tipe'] = "danger";
        }
    }

    header("Location: data-lowongan.php");
    exit;
}

$pesan = $_SESSION['pesan'] ?? '';
$pesanTipe = $_SESSION['pesan_tipe'] ?? 'info';
unset($_SESSION['pesan'], $_SESSION['pesan_tipe']);

// Mengambil seluruh data lowongan
$lowongan = $db->show("lowongan");

// Mengurutkan data terbaru
$lowongan = array_reverse($lowongan);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Lowongan | Portal Loker</title>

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
                    <span class="nav-link fw-semibold">
                        Data Lowongan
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
                        <a href="index.php" class="nav-link">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="data-lowongan.php" class="nav-link active">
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

        <div class="app-content-header">

            <div class="container-fluid">

                <h3>Data Lowongan</h3>

                <p class="text-secondary mb-0">
                    Kelola seluruh informasi lowongan kerja yang terdaftar.
                </p>

            </div>

        </div>


        <div class="app-content">

            <div class="container-fluid">

                <?php if ($pesan !== ''): ?>
                    <div class="alert alert-<?= e($pesanTipe); ?> alert-dismissible fade show" role="alert">
                        <?= e($pesan); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- RINGKASAN STATUS -->
                <div class="row">

                    <div class="col-md-4 col-12">
                        <div class="info-box">

                            <span class="info-box-icon text-bg-warning">
                                <i class="bi bi-clock-history"></i>
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text">Menunggu</span>
                                <span class="info-box-number">
                                    <?php
                                    $menunggu = 0;
                                    foreach ($lowongan as $l) {
                                        if (($l['status'] ?? '') === 'menunggu') {
                                            $menunggu++;
                                        }
                                    }
                                    echo $menunggu;
                                    ?>
                                </span>
                            </div>

                        </div>
                    </div>


                    <div class="col-md-4 col-12">
                        <div class="info-box">

                            <span class="info-box-icon text-bg-success">
                                <i class="bi bi-check-circle"></i>
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text">Disetujui</span>
                                <span class="info-box-number">
                                    <?php
                                    $disetujui = 0;
                                    foreach ($lowongan as $l) {
                                        if (($l['status'] ?? '') === 'disetujui') {
                                            $disetujui++;
                                        }
                                    }
                                    echo $disetujui;
                                    ?>
                                </span>
                            </div>

                        </div>
                    </div>


                    <div class="col-md-4 col-12">
                        <div class="info-box">

                            <span class="info-box-icon text-bg-danger">
                                <i class="bi bi-x-circle"></i>
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text">Ditolak</span>
                                <span class="info-box-number">
                                    <?php
                                    $ditolak = 0;
                                    foreach ($lowongan as $l) {
                                        if (($l['status'] ?? '') === 'ditolak') {
                                            $ditolak++;
                                        }
                                    }
                                    echo $ditolak;
                                    ?>
                                </span>
                            </div>

                        </div>
                    </div>

                </div>


                <!-- TABEL LOWONGAN -->
                <div class="card">

                    <div class="card-header">

                        <h3 class="card-title">
                            <i class="bi bi-briefcase me-1"></i>
                            Daftar Seluruh Lowongan
                        </h3>

                    </div>


                    <div class="card-body table-responsive">

                        <table class="table table-bordered table-hover align-middle">

                            <thead class="table-light">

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

                            <?php if (!empty($lowongan)): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($lowongan as $loker): ?>

                                    <?php $status = $loker['status'] ?? ''; ?>

                                    <tr>

                                        <td><?= $no++ ?></td>

                                        <td>
                                            <?= e($loker['nama_pekerjaan'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= e($loker['nama_perusahaan'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= e($loker['kategori'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= e($loker['lokasi'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= e($loker['gaji'] ?? '-') ?>
                                        </td>

                                        <td>

                                            <?php if ($status === 'menunggu'): ?>

                                                <span class="badge text-bg-warning">
                                                    Menunggu
                                                </span>

                                            <?php elseif ($status === 'disetujui'): ?>

                                                <span class="badge text-bg-success">
                                                    Disetujui
                                                </span>

                                            <?php elseif ($status === 'ditolak'): ?>

                                                <span class="badge text-bg-danger">
                                                    Ditolak
                                                </span>

                                            <?php else: ?>

                                                <span class="badge text-bg-secondary">
                                                    Tidak diketahui
                                                </span>

                                            <?php endif; ?>

                                        </td>


                                        <td>

                                            <form method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus lowongan ini?')">

                                                <input type="hidden" name="csrf_token"
                                                       value="<?= e(csrf_token()); ?>">

                                                <input type="hidden" name="id"
                                                       value="<?= (int)$loker['id'] ?>">

                                                <button type="submit"
                                                        name="hapus"
                                                        value="1"
                                                        class="btn btn-danger btn-sm">

                                                    <i class="bi bi-trash"></i>

                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="8" class="text-center p-4">
                                        Belum ada data lowongan.
                                    </td>
                                </tr>

                            <?php endif; ?>

                            </tbody>

                        </table>

                    </div>


                    <div class="card-footer text-secondary">
                        Total lowongan: <?= count($lowongan) ?> data
                    </div>

                </div>

            </div>

        </div>

    </main>


    <!-- FOOTER -->
    <footer class="app-footer">
        <strong>Portal Loker</strong> &copy; 2026
    </footer>

</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/adminlte.js"></script>

</body>
</html>
