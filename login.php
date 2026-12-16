<?php
session_start();

require_once 'config.php';

$db = new Database();

// Jika sudah login, arahkan ke dashboard sesuai role
if (!empty($_SESSION['user'])) {
    $akunLogin = $db->get("users", ['username' => $_SESSION['user']]);
    if ($akunLogin && in_array($akunLogin['role'] ?? '', ['admin', 'pemberi_kerja', 'mahasiswa'], true)) {
        $roleLogin = $akunLogin['role'];
        if (!empty($_SESSION[$roleLogin])) {
            header("Location: ./$roleLogin/");
            exit;
        }
    }
}

$error = "";
$rememberedUser = $_COOKIE['remember_username'] ?? '';

if (isset($_POST['clogin'])) {

    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = "Sesi formulir tidak valid. Silakan muat ulang halaman.";
    } else {
        $tuser = trim($_POST['tuser'] ?? '');
        $rawPass = $_POST['tpass'] ?? '';

        if ($tuser === '' || $rawPass === '') {
            $error = "Username dan password wajib diisi!";
        } else {
            $tpass = md5($rawPass);

            try {
                // Memeriksa username dan password
                $d = $db->get("users", [
                    'username' => $tuser,
                    'password' => $tpass
                ]);

                if ($d) {
                    $role = $d['role'] ?? '';

                    // Memastikan role sesuai
                    if (in_array($role, ['admin', 'pemberi_kerja', 'mahasiswa'], true)) {

                        session_regenerate_id(true);
                        unset($_SESSION['admin'], $_SESSION['pemberi_kerja'], $_SESSION['mahasiswa']);

                        $_SESSION[$role] = true;
                        $_SESSION['user'] = $d['username'];

                        // Simpan atau hapus cookie "Ingat saya" (hanya username)
                        if (!empty($_POST['ingat'])) {
                            setcookie('remember_username', $d['username'], time() + (86400 * 30), '/', '', false, true);
                        } else {
                            setcookie('remember_username', '', time() - 3600, '/', '', false, true);
                        }

                        // Mengarahkan ke halaman sesuai role
                        header("Location: ./$role/");
                        exit;

                    } else {
                        $error = "Role pengguna tidak dikenali!";
                    }

                } else {
                    $error = "Username atau Password salah!";
                }

            } catch (Exception $e) {
                $error = "Terjadi kesalahan saat memproses login.";
            }
        }
    }
}

$usernameValue = $_POST['tuser'] ?? $rememberedUser;
$ingatChecked = isset($_POST['clogin']) ? !empty($_POST['ingat']) : ($rememberedUser !== '');
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>PORTAL LOKER PART TIME PURWOKERTO-PURBALINGGA - Login</title>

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
            width: 360px;
        }

    </style>

</head>

<body class="login-page bg-body-secondary">

    <main class="login-box">

        <!-- Judul -->
        <div class="login-logo">

            <a href="./">
                <b>SELAMAT DATANG</b>
            </a>

        </div>

        <div class="card">

            <div class="card-body login-card-body">

                <p class="login-box-msg">
                    Masukkan Username dan Password
                </p>

                <!-- Pesan Error -->
                <?php if (!empty($error)) : ?>

                    <div class="alert alert-danger">
                        <?php echo e($error); ?>
                    </div>

                <?php endif; ?>

                <!-- Form Login -->
                <form action="" method="POST">

                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">

                    <!-- Username -->
                    <div class="input-group mb-3">

                        <input
                            type="text"
                            class="form-control"
                            placeholder="Username"
                            name="tuser"
                            value="<?= e($usernameValue); ?>"
                            required
                        >

                        <div class="input-group-text">
                            <span class="bi bi-people"></span>
                        </div>

                    </div>

                    <!-- Password -->
                    <div class="input-group mb-3">

                        <input
                            type="password"
                            class="form-control"
                            placeholder="Password"
                            name="tpass"
                            required
                        >

                        <div class="input-group-text">
                            <span class="bi bi-lock-fill"></span>
                        </div>

                    </div>

                    <!-- Tombol Login -->
                    <div class="row">

                        <div class="col-8">

                            <div class="form-check">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="ingat"
                                    value="1"
                                    id="ingat"
                                    <?= $ingatChecked ? 'checked' : ''; ?>
                                >

                                <label
                                    class="form-check-label"
                                    for="ingat"
                                >
                                    Ingat saya
                                </label>

                            </div>

                        </div>

                        <div class="col-4">

                            <div class="d-grid">

                                <button
                                    type="submit"
                                    name="clogin"
                                    value="1"
                                    class="btn btn-primary"
                                >
                                    Masuk
                                </button>

                            </div>

                        </div>

                    </div>

                </form>

                <p class="mt-3 mb-0 text-center">
                    Belum punya akun?
                    <a href="daftar.php">
                        Daftar di sini
                    </a>
                </p>

            </div>

        </div>

        <p class="text-center mt-3">
            SISTEM INFORMASI LOKER PART TIME PURWOKERTO-PURBALINGGA
        </p>

    </main>

    <!-- Bootstrap & AdminLTE JS -->
    <script src="./assets/js/bootstrap.bundle.min.js"></script>
    <script src="./assets/js/adminlte.js"></script>

</body>

</html>
