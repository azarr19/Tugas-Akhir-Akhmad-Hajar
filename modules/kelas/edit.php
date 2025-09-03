<?php
require "../../config/database.php";

$id_kelas = $_POST["id_kelas"];
$kelas    = $_POST["kelas"];
$jurusan  = $_POST["jurusan"];

$sql = "UPDATE kelas SET kelas='$kelas', jurusan_kelas='$jurusan' WHERE id_kelas='$id_kelas'";
mysqli_query($db, $sql);

header("Location: ../pages/kelas.php");
exit;
