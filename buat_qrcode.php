<?php
require_once __DIR__ . '/config/autoload.php';
require_once __DIR__ . '/modules/siswa/kartu_helper.php';

if (!isset($_SESSION['user'])) {
  header('Location: modules/auth/login-form.php');
  exit;
}

$id_kelas = isset($_GET['id_kelas']) ? (int)$_GET['id_kelas'] : 0;
$nim = isset($_GET['nim']) ? trim((string)$_GET['nim']) : '';

if ($nim === '') {
  header("Location: modules/siswa/list.php?id_kelas=" . $id_kelas);
  exit;
}

try {
  generate_kartu_pelajar_png($db_koneksi, $nim, $id_kelas > 0 ? $id_kelas : null);
  echo "<script>alert('Kartu Pelajar berhasil dibuat. Silakan lihat & kirim.');document.location.href='./modules/siswa/list.php?id_kelas=$id_kelas';</script>";
} catch (Throwable $e) {
  $msg = addslashes($e->getMessage());
  echo "<script>alert('Gagal membuat kartu: $msg');document.location.href='./modules/siswa/list.php?id_kelas=$id_kelas';</script>";
}
?>