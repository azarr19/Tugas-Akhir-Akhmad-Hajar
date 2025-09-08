<?php
require "../../config/database.php";

$id_kelas = $_POST["id_kelas"];
$nim      = $_POST["nim"];
$nama     = $_POST["nama"];
$jk       = $_POST["jk"];

mysqli_query($db_koneksi, "INSERT INTO siswa (id_kelas, nim, nama_siswa, jenis_kelamin) VALUES ('$id_kelas','$nim','$nama','$jk')");
header("Location: list.php?id_kelas=$id_kelas");
exit;
