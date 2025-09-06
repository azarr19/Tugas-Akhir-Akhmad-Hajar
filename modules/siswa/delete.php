<?php
require "../../config/database.php";

$id_siswa = $_GET["id_siswa"];
$id_kelas = $_GET["id_kelas"];

// Delete data absensi
mysqli_query($db_koneksi, "DELETE FROM absensi WHERE nim=(SELECT nim FROM siswa WHERE id_siswa='$id_siswa')");

mysqli_query($db_koneksi, "DELETE FROM siswa WHERE id_siswa='$id_siswa'");
header("Location: list.php?id_kelas=$id_kelas");
exit;
