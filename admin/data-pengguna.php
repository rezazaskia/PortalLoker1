<?php
session_start();
require_once '../config.php';

$db = new Database();

// Cek login admin
$akun = require_role('admin', $db);

// Proses hapus pengguna menggunakan POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {

    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $_SESSION['pesan'] = "Permintaan tidak valid. Silakan coba lagi.";
        $_SESSION['pesan_tipe'] = "danger";
    } else {
        $id = (int) ($_POST['id'] ?? 0);

        if ($id <= 0) {
            $_SESSION['pesan'] = "ID pengguna tidak valid.";
            $_SESSION['pesan_tipe'] = "danger";
        } else {
            // Jangan izinkan menghapus akun admin atau diri sendiri
            $user = $db->get("users", ["id" => $id]);

            if ($user && ($user['role'] ?? '') !== 'admin' && (int)$user['id'] !== (int)$akun['id']) {
                if ($db->del("users", ["id" => $id]) > 0) {
                    $_SESSION['pesan'] = "Pengguna berhasil dihapus.";
                    $_SESSION['pesan_tipe'] = "success";
                } else {
                    $_SESSION['pesan'] = "Pengguna gagal dihapus.";
                    $_SESSION['pesan_tipe'] = "danger";
                }
            } else {
                $_SESSION['pesan'] = "Pengguna tidak dapat dihapus.";
                $_SESSION['pesan_tipe'] = "warning";
            }
        }
    }

    header("Location: data-pengguna.php");
    exit;
}

$pesan = $_SESSION['pesan'] ?? '';
$pesanTipe = $_SESSION['pesan_tipe'] ?? 'info';
unset($_SESSION['pesan'], $_SESSION['pesan_tipe']);

// Mengambil seluruh data pengguna
$pengguna = $db->show("users");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Pengguna | Portal Loker</title>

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
                        Data Pengguna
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
                        <i class="bi bi-box-arrow-right"></i> Logout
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
                        <a href="data-lowongan.php" class="nav-link">
                            <i class="nav-icon bi bi-briefcase"></i>
                            <p>Data Lowongan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="data-pengguna.php" class="nav-link active">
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


    <!-- KONTEN -->
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">

                <h3>Data Pengguna</h3>

                <p class="text-secondary mb-0">
                    Kelola data mahasiswa dan pemberi kerja yang terdaftar.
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

                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-people me-1"></i>
                            Daftar Pengguna
                        </h3>
                    </div>


                    <div class="card-body table-responsive">

                        <table class="table table-bordered table-hover align-middle">

                            <thead class="table-light">
                                <tr>
                                    <th width="50">No</th>
                                    <th>Nama Lengkap</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>No. HP</th>
                                    <th>Role</th>
                                    <th width="100">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                            <?php if (!empty($pengguna)): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($pengguna as $u): ?>

                                    <?php $uRole = $u['role'] ?? ''; ?>

                                    <tr>

                                        <td><?= $no++ ?></td>

                                        <td>
                                            <?= e($u['nama_lengkap'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= e($u['username'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= e($u['email'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= e($u['no_hp'] ?? '-') ?>
                                        </td>

                                        <td>

                                            <?php if ($uRole === 'admin'): ?>

                                                <span class="badge text-bg-danger">
                                                    Admin
                                                </span>

                                            <?php elseif ($uRole === 'mahasiswa'): ?>

                                                <span class="badge text-bg-success">
                                                    Mahasiswa
                                                </span>

                                            <?php elseif ($uRole === 'pemberi_kerja'): ?>

                                                <span class="badge text-bg-primary">
                                                    Pemberi Kerja
                                                </span>

                                            <?php else: ?>

                                                <span class="badge text-bg-secondary">
                                                    <?= e($uRole) ?>
                                                </span>

                                            <?php endif; ?>

                                        </td>

                                        <td>

                                            <?php if ($uRole !== 'admin'): ?>

                                                <form method="POST"
                                                      style="display:inline;"
                                                      onsubmit="return confirm('Yakin ingin menghapus pengguna ini? Semua lowongan milik pengguna ini juga akan terhapus.')">

                                                    <input type="hidden" name="csrf_token"
                                                           value="<?= e(csrf_token()); ?>">

                                                    <input type="hidden" name="id"
                                                           value="<?= (int)$u['id'] ?>">

                                                    <button type="submit"
                                                            name="hapus"
                                                            value="1"
                                                            class="btn btn-danger btn-sm">
                                                        <i class="bi bi-trash"></i>
                                                    </button>

                                                </form>

                                            <?php else: ?>

                                                <span class="text-secondary">
                                                    -
                                                </span>

                                            <?php endif; ?>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="7" class="text-center">
                                        Belum ada pengguna terdaftar.
                                    </td>
                                </tr>

                            <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                    <div class="card-footer text-secondary">
                        Total pengguna: <?= count($pengguna) ?> akun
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
