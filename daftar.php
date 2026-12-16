<?php
session_start();

require_once 'config.php';

$error = "";
$success = "";

if (isset($_POST['cdaftar'])) {

    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = "Sesi formulir tidak valid. Silakan muat ulang halaman.";
    } else {
        $nama = trim($_POST['tnama'] ?? '');
        $username = trim($_POST['tuser'] ?? '');
        $email = trim($_POST['temail'] ?? '');
        $no_hp = trim($_POST['tnohp'] ?? '');
        $password = $_POST['tpass'] ?? '';
        $konfirmasi = $_POST['tkonfirmasi'] ?? '';
        $role = $_POST['trole'] ?? '';

        try {

            $db = new Database();

            // Validasi input
            if ($nama === '' || $username === '' || $email === '' || $no_hp === '') {

                $error = "Semua kolom wajib diisi!";

            } elseif (!in_array($role, ['mahasiswa', 'pemberi_kerja'], true)) {

                $error = "Jenis akun tidak valid!";

            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

                $error = "Format email tidak valid!";

            } elseif (!preg_match('/^[0-9+\-\s]{8,20}$/', $no_hp)) {

                $error = "Format nomor HP tidak valid!";

            } elseif (strlen($password) < 6) {

                $error = "Password minimal 6 karakter!";

            } elseif ($password !== $konfirmasi) {

                $error = "Konfirmasi password tidak sesuai!";

            } else {

                // Cek username
                $cekUser = $db->countWhere("users", [
                    'username' => $username
                ]);

                // Cek email
                $cekEmail = $db->countWhere("users", [
                    'email' => $email
                ]);

                if ($cekUser > 0) {

                    $error = "Username sudah digunakan!";

                } elseif ($cekEmail > 0) {

                    $error = "Email sudah terdaftar!";

                } else {

                    // Enkripsi password MD5
                    $password_hash = md5($password);

                    // Simpan data
                    $berhasil = $db->insert("users", [
                        'nama_lengkap' => $nama,
                        'username' => $username,
                        'email' => $email,
                        'no_hp' => $no_hp,
                        'password' => $password_hash,
                        'role' => $role
                    ]);

                    if ($berhasil) {
                        $success = "Pendaftaran berhasil! Silakan login.";
                        $_POST = [];
                    } else {
                        $error = "Pendaftaran gagal disimpan. Silakan coba lagi.";
                    }

                }
            }

        } catch (Exception $e) {

            $error = "Terjadi kesalahan saat memproses pendaftaran.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Daftar Akun - Portal Loker Part Time</title>

    <!-- AdminLTE & Tema CSS -->
    <link rel="stylesheet"
          href="./assets/css/adminlte.css">
    <link rel="stylesheet"
          href="./assets/css/tema.css?v=<?= filemtime(__DIR__ . '/assets/css/tema.css'); ?>">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>

        .login-logo a {
            text-decoration: none;
            color: #2446a5;
        }

        .login-box {
            width: 420px;
        }

    </style>

</head>

<body class="login-page bg-body-secondary">

    <main class="login-box">

        <!-- Judul -->
        <div class="login-logo">

            <a href="./">
                <b>DAFTAR AKUN</b>
            </a>

        </div>

        <div class="card">

            <div class="card-body login-card-body">

                <p class="login-box-msg">
                    Silakan isi data untuk membuat akun
                </p>

                <!-- Pesan Error -->
                <?php if (!empty($error)) : ?>

                    <div class="alert alert-danger">
                        <?php echo e($error); ?>
                    </div>

                <?php endif; ?>

                <!-- Pesan Berhasil -->
                <?php if (!empty($success)) : ?>

                    <div class="alert alert-success">
                        <?php echo e($success); ?>
                        <br>
                        <a href="login.php">Login di sini</a>
                    </div>

                <?php endif; ?>

                <!-- Form Daftar -->
                <form action="" method="POST">

                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">

                    <!-- Nama Lengkap -->
                    <div class="input-group mb-3">

                        <input
                            type="text"
                            class="form-control"
                            placeholder="Nama Lengkap"
                            name="tnama"
                            value="<?= e($_POST['tnama'] ?? ''); ?>"
                            required
                        >

                        <div class="input-group-text">
                            <span class="bi bi-person"></span>
                        </div>

                    </div>

                    <!-- Username -->
                    <div class="input-group mb-3">

                        <input
                            type="text"
                            class="form-control"
                            placeholder="Username"
                            name="tuser"
                            value="<?= e($_POST['tuser'] ?? ''); ?>"
                            required
                        >

                        <div class="input-group-text">
                            <span class="bi bi-people"></span>
                        </div>

                    </div>

                    <!-- Email -->
                    <div class="input-group mb-3">

                        <input
                            type="email"
                            class="form-control"
                            placeholder="Email"
                            name="temail"
                            value="<?= e($_POST['temail'] ?? ''); ?>"
                            required
                        >

                        <div class="input-group-text">
                            <span class="bi bi-envelope"></span>
                        </div>

                    </div>

                    <!-- Nomor HP -->
                    <div class="input-group mb-3">

                        <input
                            type="tel"
                            class="form-control"
                            placeholder="Nomor HP / WhatsApp"
                            name="tnohp"
                            value="<?= e($_POST['tnohp'] ?? ''); ?>"
                            required
                        >

                        <div class="input-group-text">
                            <span class="bi bi-telephone"></span>
                        </div>

                    </div>

                    <!-- Password -->
                    <div class="input-group mb-3">

                        <input
                            type="password"
                            class="form-control"
                            placeholder="Password"
                            name="tpass"
                            minlength="6"
                            required
                        >

                        <div class="input-group-text">
                            <span class="bi bi-lock-fill"></span>
                        </div>

                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="input-group mb-3">

                        <input
                            type="password"
                            class="form-control"
                            placeholder="Konfirmasi Password"
                            name="tkonfirmasi"
                            minlength="6"
                            required
                        >

                        <div class="input-group-text">
                            <span class="bi bi-shield-lock"></span>
                        </div>

                    </div>

                    <!-- Pilihan Role -->
                    <div class="input-group mb-3">

                        <select
                            class="form-select"
                            name="trole"
                            required
                        >

                            <option value="">
                                Pilih Jenis Akun
                            </option>

                            <option value="mahasiswa" <?= (($_POST['trole'] ?? '') === 'mahasiswa') ? 'selected' : ''; ?>>
                                Mahasiswa
                            </option>

                            <option value="pemberi_kerja" <?= (($_POST['trole'] ?? '') === 'pemberi_kerja') ? 'selected' : ''; ?>>
                                Pemberi Kerja
                            </option>

                        </select>

                        <div class="input-group-text">
                            <span class="bi bi-person-badge"></span>
                        </div>

                    </div>

                    <!-- Tombol Daftar -->
                    <div class="d-grid">

                        <button
                            type="submit"
                            name="cdaftar"
                            value="1"
                            class="btn btn-primary"
                        >
                            Daftar Sekarang
                        </button>

                    </div>

                </form>

                <p class="mt-3 mb-0 text-center">

                    Sudah punya akun?

                    <a href="login.php">
                        Login di sini
                    </a>

                </p>

            </div>

        </div>

        <p class="text-center mt-3">
            SISTEM INFORMASI LOKER PART TIME
            PURWOKERTO-PURBALINGGA
        </p>

    </main>

    <!-- Bootstrap & AdminLTE JS -->
    <script src="./assets/js/bootstrap.bundle.min.js"></script>
    <script src="./assets/js/adminlte.js"></script>

</body>

</html>
