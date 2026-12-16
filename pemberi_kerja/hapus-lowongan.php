<?php
session_start();

require_once '../config.php';

$db = new Database();

// Cek session pemberi kerja dan validasi di database
$akun = require_role('pemberi_kerja', $db);

// Hanya menerima metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: data-lowongan.php");
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    $_SESSION['pesan'] = "Permintaan tidak valid. Silakan coba lagi.";
    $_SESSION['pesan_tipe'] = "danger";
    header("Location: data-lowongan.php");
    exit;
}

$userId = $akun['id'];

// Ambil ID lowongan
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id <= 0) {
    $_SESSION['pesan'] = "ID lowongan tidak valid.";
    $_SESSION['pesan_tipe'] = "warning";
    header("Location: data-lowongan.php");
    exit;
}

// Pastikan lowongan benar-benar milik pengguna yang login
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

// Hapus data lowongan
$berhasil = $db->del("lowongan", [
    "id" => $id,
    "user_id" => $userId
]);

if ($berhasil > 0) {
    $_SESSION['pesan'] = "Lowongan berhasil dihapus.";
    $_SESSION['pesan_tipe'] = "success";
} else {
    $_SESSION['pesan'] = "Lowongan gagal dihapus.";
    $_SESSION['pesan_tipe'] = "danger";
}

// Kembali ke halaman data lowongan
header("Location: data-lowongan.php");
exit;
?>
