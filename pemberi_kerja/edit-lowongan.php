<?php
session_start();

require_once '../config.php';

$db = new Database();

// Cek login pemberi kerja dan validasi di database
$akun = require_role('pemberi_kerja', $db);

$userId = $akun['id'];

// Ambil ID lowongan dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    $_SESSION['pesan'] = "ID lowongan tidak valid.";
    $_SESSION['pesan_tipe'] = "warning";
    header("Location: data-lowongan.php");
    exit;
}

// Ambil data lowongan milik pengguna yang sedang login
$loker = $db->get("lowongan", [
    "id" => $id,
    "user_id" => $userId
]);

if (!$loker) {
    $_SESSION['pesan'] = "Lowongan tidak ditemukan atau bukan milik Anda.";
    $_SESSION['pesan_tipe'] = "danger";
    header("Location: data-lowongan.php");
    exit;
}

$kategoriList = [
    "Kuliner",
    "Pendidikan",
    "Retail",
    "Administrasi",
    "Teknologi",
    "Jasa",
    "Lainnya"
];

$error = "";

// Proses update
if (isset($_POST['update'])) {

    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = "Sesi formulir tidak valid. Silakan muat ulang halaman.";
    } else {
        $nama_pekerjaan = trim($_POST['nama_pekerjaan'] ?? '');
        $nama_perusahaan = trim($_POST['nama_perusahaan'] ?? '');
        $kategori = trim($_POST['kategori'] ?? '');
        $lokasi = trim($_POST['lokasi'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $persyaratan = trim($_POST['persyaratan'] ?? '');
        $gaji = trim($_POST['gaji'] ?? '');
        $jam_kerja = trim($_POST['jam_kerja'] ?? '');
        $kontak_whatsapp = trim($_POST['kontak_whatsapp'] ?? '');

        if (
            $nama_pekerjaan === "" ||
            $nama_perusahaan === "" ||
            $kategori === "" ||
            $lokasi === "" ||
            $deskripsi === "" ||
            $persyaratan === "" ||
            $kontak_whatsapp === ""
        ) {

            $error = "Mohon lengkapi semua kolom yang wajib diisi.";

        } elseif (!in_array($kategori, $kategoriList, true)) {

            $error = "Kategori pekerjaan tidak valid.";

        } elseif (!preg_match('/^62[0-9]{8,15}$/', $kontak_whatsapp)) {

            $error = "Nomor WhatsApp harus diawali 62 dan hanya berisi angka (contoh: 6281234567890).";

        } else {

            $data = [
                "nama_pekerjaan" => $nama_pekerjaan,
                "nama_perusahaan" => $nama_perusahaan,
                "kategori" => $kategori,
                "lokasi" => $lokasi,
                "deskripsi" => $deskripsi,
                "persyaratan" => $persyaratan,
                "gaji" => $gaji,
                "jam_kerja" => $jam_kerja,
                "kontak_whatsapp" => $kontak_whatsapp,

                // Jika diedit, harus diperiksa admin lagi
                "status" => "menunggu",
                "reviewed_by" => null,
                "reviewed_at" => null
            ];

            $berhasil = $db->save("lowongan", $data, [
                "id" => $id,
                "user_id" => $userId
            ]);

            if ($berhasil) {
                $_SESSION['pesan'] = "Lowongan berhasil diperbarui dan menunggu persetujuan admin.";
                $_SESSION['pesan_tipe'] = "success";
                header("Location: data-lowongan.php");
                exit;
            } else {
                $error = "Gagal memperbarui lowongan.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Edit Lowongan</title>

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

                <a href="../logout.php" class="text-danger text-decoration-none">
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

        <div class="app-content-header">

            <div class="container-fluid">

                <h3>Edit Lowongan</h3>

                <p>Ubah informasi lowongan pekerjaan Anda.</p>

            </div>

        </div>


        <div class="app-content">

            <div class="container-fluid">

                <div class="card card-warning card-outline">

                    <div class="card-header">

                        <h3 class="card-title">
                            Form Edit Lowongan
                        </h3>

                    </div>


                    <form method="POST">

                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">

                        <div class="card-body">

                            <?php if ($error !== ""): ?>

                                <div class="alert alert-danger">
                                    <?= e($error); ?>
                                </div>

                            <?php endif; ?>


                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label>Nama Pekerjaan *</label>

                                    <input type="text"
                                           name="nama_pekerjaan"
                                           class="form-control"
                                           value="<?= e($_POST['nama_pekerjaan'] ?? $loker['nama_pekerjaan']); ?>"
                                           required>

                                </div>


                                <div class="col-md-6 mb-3">

                                    <label>Nama Perusahaan *</label>

                                    <input type="text"
                                           name="nama_perusahaan"
                                           class="form-control"
                                           value="<?= e($_POST['nama_perusahaan'] ?? $loker['nama_perusahaan']); ?>"
                                           required>

                                </div>


                                <div class="col-md-6 mb-3">

                                    <label>Kategori Pekerjaan *</label>

                                    <select name="kategori" class="form-select" required>

                                        <option value="">-- Pilih Kategori --</option>

                                        <?php
                                        foreach ($kategoriList as $item):
                                            $selected = (
                                                ($_POST['kategori'] ?? $loker['kategori']) === $item
                                            ) ? 'selected' : '';
                                        ?>

                                            <option value="<?= e($item); ?>" <?= $selected; ?>>
                                                <?= e($item); ?>
                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </div>


                                <div class="col-md-6 mb-3">

                                    <label>Lokasi Pekerjaan *</label>

                                    <input type="text"
                                           name="lokasi"
                                           class="form-control"
                                           value="<?= e($_POST['lokasi'] ?? $loker['lokasi']); ?>"
                                           required>

                                </div>


                                <div class="col-md-6 mb-3">

                                    <label>Gaji</label>

                                    <input type="text"
                                           name="gaji"
                                           class="form-control"
                                           value="<?= e($_POST['gaji'] ?? $loker['gaji']); ?>">

                                </div>


                                <div class="col-md-6 mb-3">

                                    <label>Jam Kerja</label>

                                    <input type="text"
                                           name="jam_kerja"
                                           class="form-control"
                                           value="<?= e($_POST['jam_kerja'] ?? $loker['jam_kerja']); ?>">

                                </div>


                                <div class="col-md-12 mb-3">

                                    <label>Deskripsi Pekerjaan *</label>

                                    <textarea name="deskripsi"
                                              class="form-control"
                                              rows="4"
                                              required><?= e($_POST['deskripsi'] ?? $loker['deskripsi']); ?></textarea>

                                </div>


                                <div class="col-md-12 mb-3">

                                    <label>Persyaratan *</label>

                                    <textarea name="persyaratan"
                                              class="form-control"
                                              rows="4"
                                              required><?= e($_POST['persyaratan'] ?? $loker['persyaratan']); ?></textarea>

                                </div>


                                <div class="col-md-6 mb-3">

                                    <label>Nomor WhatsApp *</label>

                                    <input type="text"
                                           name="kontak_whatsapp"
                                           class="form-control"
                                           placeholder="Contoh: 6281234567890"
                                           pattern="62[0-9]{8,15}"
                                           value="<?= e($_POST['kontak_whatsapp'] ?? $loker['kontak_whatsapp']); ?>"
                                           required>

                                    <small class="text-muted">
                                        Gunakan kode negara 62, tanpa tanda + atau spasi.
                                    </small>

                                </div>

                            </div>

                            <small class="text-muted">
                                * Wajib diisi.
                            </small>

                        </div>


                        <div class="card-footer">

                            <button type="submit"
                                    name="update"
                                    class="btn btn-warning">

                                <i class="bi bi-save"></i>
                                Simpan Perubahan

                            </button>

                            <a href="data-lowongan.php"
                               class="btn btn-secondary">

                                Kembali

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </main>

</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/adminlte.js"></script>

</body>
</html>
