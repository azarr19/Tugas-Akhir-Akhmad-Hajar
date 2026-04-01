<?php
require "../../config/database.php";

$id_siswa = $_GET["id_siswa"];
$id_kelas = $_GET["id_kelas"];

// Ambil NIM + path kartu supaya bisa bersihkan file QR/kartu
$q = mysqli_query($db_koneksi, "SELECT nim, card_file FROM siswa WHERE id_siswa='$id_siswa' LIMIT 1");
$row = mysqli_fetch_assoc($q);
$nim = $row ? (string)$row['nim'] : '';
$cardFileRel = $row ? (string)($row['card_file'] ?? '') : '';

// Delete data absensi
mysqli_query($db_koneksi, "DELETE FROM absensi WHERE nim=(SELECT nim FROM siswa WHERE id_siswa='$id_siswa')");

mysqli_query($db_koneksi, "DELETE FROM siswa WHERE id_siswa='$id_siswa'");

// Hapus file QR & kartu jika ada
if ($nim !== '') {
  $qrPath = __DIR__ . '/../../img_qrcode/' . $nim . '.png';
  $cardPath = __DIR__ . '/../../img_kartu/' . $nim . '.png';
  if (file_exists($qrPath)) {
    unlink($qrPath);
  }
  if (file_exists($cardPath)) { // kompatibilitas nama lama berbasis NIM
    unlink($cardPath);
  }
  if ($cardFileRel !== '') {
    $cardPathFromDb = __DIR__ . '/../../' . ltrim($cardFileRel, '/');
    if (file_exists($cardPathFromDb)) {
      unlink($cardPathFromDb);
    }
  }
}
header("Location: list.php?id_kelas=$id_kelas");
exit;
