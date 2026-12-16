<?php
session_start();

require_once '../config.php';

$db = new Database();

// Cek login mahasiswa dan validasi di database
$akun = require_role('mahasiswa', $db);

$pesan = $_SESSION['pesan'] ?? '';
$pesanTipe = $_SESSION['pesan_tipe'] ?? 'warning';
unset($_SESSION['pesan'], $_SESSION['pesan_tipe']);

// Ambil kata pencarian dan filter
$cari = trim($_GET['cari'] ?? '');
$kategori = trim($_GET['kategori'] ?? '');
$lokasi = trim($_GET['lokasi'] ?? '');

// Ambil semua lowongan yang disetujui
$dataLowongan = $db->getWhere("lowongan", [
    "status" => "disetujui"
]);

// Filter data
$dataHasil = [];

foreach ($dataLowongan as $loker) {

    $namaPekerjaan = (string)($loker['nama_pekerjaan'] ?? '');
    $namaPerusahaan = (string)($loker['nama_perusahaan'] ?? '');
    $lokasiLoker = (string)($loker['lokasi'] ?? '');
    $kategoriLoker = (string)($loker['kategori'] ?? '');

    $sesuaiCari = (
        $cari === '' ||
        stripos($namaPekerjaan, $cari) !== false ||
        stripos($namaPerusahaan, $cari) !== false
    );

    $sesuaiKategori = (
        $kategori === '' ||
        $kategoriLoker === $kategori
    );

    $sesuaiLokasi = (
        $lokasi === '' ||
        stripos($lokasiLoker, $lokasi) !== false
    );

    if ($sesuaiCari && $sesuaiKategori && $sesuaiLokasi) {
        $dataHasil[] = $loker;
    }
}

// Urutkan data terbaru
$dataHasil = array_reverse($dataHasil);

// Ambil daftar kategori unik dari lowongan yang disetujui
$daftarKategori = [];

foreach ($dataLowongan as $loker) {
    if (!empty($loker['kategori'])) {
        $daftarKategori[] = $loker['kategori'];
    }
}

$daftarKategori = array_unique($daftarKategori);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Daftar Lowongan</title>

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

                <h3>Daftar Lowongan Kerja</h3>

                <p>
                    Temukan pekerjaan part time yang sesuai dengan minat dan waktumu.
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

                <!-- FORM PENCARIAN -->
                <div class="card card-primary card-outline">

                    <div class="card-header">

                        <h3 class="card-title">
                            <i class="bi bi-search"></i>
                            Cari Lowongan
                        </h3>

                    </div>

                    <div class="card-body">

                        <form method="GET">

                            <div class="row">

                                <div class="col-md-4 mb-3">

                                    <label>Nama Pekerjaan / Perusahaan</label>

                                    <input type="text"
                                           name="cari"
                                           class="form-control"
                                           placeholder="Contoh: Barista"
                                           value="<?= e($cari); ?>">

                                </div>


                                <div class="col-md-4 mb-3">

                                    <label>Kategori Pekerjaan</label>

                                    <select name="kategori" class="form-select">

                                        <option value="">
                                            Semua Kategori
                                        </option>

                                        <?php foreach ($daftarKategori as $item): ?>

                                            <option value="<?= e($item); ?>"
                                                <?= $kategori === $item ? 'selected' : ''; ?>>

                                                <?= e($item); ?>

                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </div>


                                <div class="col-md-4 mb-3">

                                    <label>Lokasi</label>

                                    <input type="text"
                                           name="lokasi"
                                           class="form-control"
                                           placeholder="Contoh: Purbalingga"
                                           value="<?= e($lokasi); ?>">

                                </div>

                            </div>


                            <button type="submit" class="btn btn-primary">

                                <i class="bi bi-search"></i>
                                Cari Lowongan

                            </button>

                            <a href="data-lowongan.php"
                               class="btn btn-secondary">

                                Reset

                            </a>

                        </form>

                    </div>

                </div>


                <!-- HASIL LOWONGAN -->
                <div class="card">

                    <div class="card-header">

                        <h3 class="card-title">
                            Hasil Pencarian
                        </h3>

                        <div class="card-tools">

                            <span class="badge bg-primary">
                                <?= count($dataHasil); ?> Lowongan
                            </span>

                        </div>

                    </div>


                    <div class="card-body">

                        <?php if (!empty($dataHasil)): ?>

                            <div class="row">

                                <?php foreach ($dataHasil as $loker): ?>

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

                                <i class="bi bi-search fs-1 text-secondary"></i>

                                <h5 class="mt-3">
                                    Lowongan Tidak Ditemukan
                                </h5>

                                <p class="text-muted">
                                    Coba gunakan kata kunci atau filter lainnya.
                                </p>

                                <a href="data-lowongan.php"
                                   class="btn btn-secondary btn-sm">

                                    Reset Pencarian

                                </a>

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
