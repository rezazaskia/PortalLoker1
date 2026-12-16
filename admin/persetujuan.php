<?php
session_start();
require_once '../config.php';

$db = new Database();

// Cek login admin
$akun = require_role('admin', $db);

// Proses persetujuan atau penolakan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $_SESSION['pesan'] = "Permintaan tidak valid. Silakan coba lagi.";
        $_SESSION['pesan_tipe'] = "danger";
    } else {
        $id = (int) ($_POST['id'] ?? 0);
        $aksi = $_POST['aksi'] ?? '';

        if ($id > 0 && in_array($aksi, ['disetujui', 'ditolak'], true)) {

            $dataLowongan = $db->get("lowongan", [
                "id" => $id
            ]);

            // Hanya memproses lowongan yang masih menunggu
            if ($dataLowongan && ($dataLowongan['status'] ?? '') === 'menunggu') {

                $berhasil = $db->save("lowongan", [
                    "status" => $aksi,
                    "reviewed_by" => $akun['id'],
                    "reviewed_at" => date('Y-m-d H:i:s')
                ], [
                    "id" => $id,
                    "status" => "menunggu"
                ]);

                if ($berhasil) {
                    $_SESSION['pesan'] = $aksi === 'disetujui'
                        ? "Lowongan berhasil disetujui."
                        : "Lowongan berhasil ditolak.";
                    $_SESSION['pesan_tipe'] = $aksi === 'disetujui' ? "success" : "warning";
                } else {
                    $_SESSION['pesan'] = "Gagal memperbarui status lowongan.";
                    $_SESSION['pesan_tipe'] = "danger";
                }
            }
        }
    }

    header("Location: persetujuan.php");
    exit;
}

$pesan = $_SESSION['pesan'] ?? '';
$pesanTipe = $_SESSION['pesan_tipe'] ?? 'info';
unset($_SESSION['pesan'], $_SESSION['pesan_tipe']);

// Mengambil lowongan yang menunggu persetujuan
$lowongan = $db->getWhere("lowongan", [
    "status" => "menunggu"
]);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Persetujuan Lowongan | Portal Loker</title>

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
                        Persetujuan Lowongan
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
                        <a href="persetujuan.php" class="nav-link active">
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

                <h3>Persetujuan Lowongan</h3>

                <p class="text-secondary mb-0">
                    Periksa dan kelola lowongan kerja yang didaftarkan pemberi kerja.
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
                            <i class="bi bi-clock-history me-1"></i>
                            Lowongan Menunggu Persetujuan
                        </h3>

                        <div class="card-tools">
                            <span class="badge text-bg-warning">
                                <?= count($lowongan) ?> Menunggu
                            </span>
                        </div>

                    </div>


                    <div class="card-body">

                        <?php if (!empty($lowongan)): ?>

                            <?php foreach ($lowongan as $loker): ?>

                                <div class="card card-outline card-warning mb-3">

                                    <div class="card-body">

                                        <div class="d-flex justify-content-between flex-wrap gap-2">

                                            <div>
                                                <h5 class="fw-bold mb-1">
                                                    <?= e($loker['nama_pekerjaan']) ?>
                                                </h5>

                                                <p class="text-secondary mb-2">
                                                    <i class="bi bi-building"></i>
                                                    <?= e($loker['nama_perusahaan']) ?>
                                                </p>
                                            </div>

                                            <span class="badge text-bg-warning align-self-start">
                                                Menunggu
                                            </span>

                                        </div>

                                        <div class="row mt-2">

                                            <div class="col-md-4 mb-2">
                                                <i class="bi bi-geo-alt"></i>
                                                <?= e($loker['lokasi']) ?>
                                            </div>

                                            <div class="col-md-4 mb-2">
                                                <i class="bi bi-tag"></i>
                                                <?= e($loker['kategori']) ?>
                                            </div>

                                            <div class="col-md-4 mb-2">
                                                <i class="bi bi-cash"></i>
                                                <?= e($loker['gaji'] ?: 'Tidak dicantumkan') ?>
                                            </div>

                                        </div>

                                        <hr>

                                        <p>
                                            <strong>Deskripsi Pekerjaan:</strong><br>
                                            <?= nl2br(e($loker['deskripsi'])) ?>
                                        </p>

                                        <p>
                                            <strong>Persyaratan:</strong><br>
                                            <?= nl2br(e($loker['persyaratan'])) ?>
                                        </p>

                                        <p class="mb-2">
                                            <strong>Jam Kerja:</strong>
                                            <?= e($loker['jam_kerja'] ?: 'Tidak dicantumkan') ?>
                                        </p>

                                        <p class="mb-3">
                                            <strong>Kontak WhatsApp:</strong>
                                            <?= e($loker['kontak_whatsapp'] ?: '-') ?>
                                        </p>

                                        <div class="d-flex gap-2 flex-wrap">

                                            <form method="POST"
                                                  onsubmit="return confirm('Yakin ingin menyetujui lowongan ini?')">

                                                <input type="hidden" name="csrf_token"
                                                       value="<?= e(csrf_token()); ?>">

                                                <input type="hidden" name="id"
                                                       value="<?= (int)$loker['id'] ?>">

                                                <input type="hidden" name="aksi"
                                                       value="disetujui">

                                                <button type="submit"
                                                        class="btn btn-success btn-sm">

                                                    <i class="bi bi-check-circle"></i>
                                                    Setujui

                                                </button>

                                            </form>


                                            <form method="POST"
                                                  onsubmit="return confirm('Yakin ingin menolak lowongan ini?')">

                                                <input type="hidden" name="csrf_token"
                                                       value="<?= e(csrf_token()); ?>">

                                                <input type="hidden" name="id"
                                                       value="<?= (int)$loker['id'] ?>">

                                                <input type="hidden" name="aksi"
                                                       value="ditolak">

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm">

                                                    <i class="bi bi-x-circle"></i>
                                                    Tolak

                                                </button>

                                            </form>

                                        </div>

                                    </div>

                                </div>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <div class="text-center p-5">

                                <i class="bi bi-clipboard-check fs-1 text-secondary"></i>

                                <h5 class="mt-3">
                                    Tidak Ada Lowongan Menunggu
                                </h5>

                                <p class="text-secondary mb-0">
                                    Semua lowongan sudah diperiksa atau belum ada
                                    lowongan baru yang didaftarkan.
                                </p>

                            </div>

                        <?php endif; ?>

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
