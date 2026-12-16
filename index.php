<?php
session_start();
require_once 'config.php';

$activeRole = null;
if (!empty($_SESSION['user'])) {
    foreach (['admin', 'pemberi_kerja', 'mahasiswa'] as $r) {
        if (!empty($_SESSION[$r])) {
            $activeRole = $r;
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Loker Part Time Purwokerto-Purbalingga</title>

    <link rel="stylesheet" href="assets/css/adminlte.css">
    <link rel="stylesheet" href="assets/css/tema.css?v=<?= filemtime(__DIR__ . '/assets/css/tema.css'); ?>">

    <style>
        * {
            box-sizing: border-box;
        }

        /* NAVBAR */
        .navbar-landing {
            width: 100%;
            min-height: 75px;
            background: #2446a5;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 7%;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            gap: 15px;
            flex-wrap: wrap;
        }

        .logo h3 {
            color: #ffffff;
            font-size: 20px;
            margin: 0;
            font-weight: 600;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .hero-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        @media (max-width: 768px) {
            .navbar-landing {
                justify-content: center;
                text-align: center;
                padding: 15px 5%;
            }

            .hero-buttons {
                justify-content: center;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar-landing">
        <div class="logo">
            <h3>Portal Informasi Loker Part Time | Purwokerto-Purbalingga</h3>
        </div>

        <div class="nav-actions">
            <?php if ($activeRole): ?>
                <a href="<?= e($activeRole); ?>/" class="btn btn-light btn-sm fw-semibold">
                    Dashboard
                </a>
                <a href="logout.php" class="btn btn-outline-light btn-sm">
                    Logout
                </a>
            <?php else: ?>
                <a href="login.php" class="btn btn-light btn-sm fw-semibold">
                    Login
                </a>
                <a href="daftar.php" class="btn btn-outline-light btn-sm">
                    Daftar
                </a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- HALAMAN UTAMA -->
    <section class="hero">
        <div class="hero-content">
            <span class="badge bg-light text-primary mb-2">
                SELAMAT DATANG
            </span>

            <h1>PORTAL LOKER PART TIME</h1>

            <p>
                Temukan pekerjaan part time yang sesuai
                dengan minat dan waktumu.
            </p>

            <div class="hero-buttons">
                <?php if ($activeRole): ?>
                    <a href="<?= e($activeRole); ?>/" class="btn btn-primary btn-lg">
                        Buka Dashboard
                    </a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-primary btn-lg">
                        Login
                    </a>
                    <a href="daftar.php" class="btn btn-outline-light btn-lg">
                        Daftar
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="hero-image">
            <img src="assets/img/mahasiswa.png" alt="Ilustrasi mahasiswa bekerja part time">
        </div>
    </section>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/adminlte.js"></script>

</body>
</html>
