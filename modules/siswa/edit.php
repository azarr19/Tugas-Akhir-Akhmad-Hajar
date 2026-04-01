<?php
require "../../config/database.php";

$id_kelas = $_POST["id_kelas"];
$id_siswa = $_POST["id_siswa"];
$nim      = $_POST["nim"];
$nama     = $_POST["nama"];
$jk       = $_POST["jk"];
$email    = $_POST["email"] ?? null;

mysqli_query(
  $db_koneksi,
  "UPDATE siswa
   SET nim='$nim',
       nama_siswa='$nama',
       jenis_kelamin='$jk',
       email=" . ($email !== null ? "'" . mysqli_real_escape_string($db_koneksi, $email) . "'" : "NULL") . "
   WHERE id_siswa='$id_siswa'"
);
header("Location: list.php?id_kelas=$id_kelas");
exit;
