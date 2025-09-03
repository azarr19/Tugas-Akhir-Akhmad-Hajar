<?php
require "../../config/database.php";

$id_siswa = $_GET["id_siswa"];
$id_kelas = $_GET["id_kelas"];

mysqli_query($db, "DELETE FROM siswa WHERE id_siswa='$id_siswa'");
header("Location: list.php?id_kelas=$id_kelas");
exit;
