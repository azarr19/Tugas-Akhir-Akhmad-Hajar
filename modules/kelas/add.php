<?php
require "../../config/database.php";

$kelas   = $_POST["kelas"];
$jurusan = $_POST["jurusan"];

$sql = "INSERT INTO kelas (kelas, jurusan_kelas) VALUES ('$kelas', '$jurusan')";
mysqli_query($db_koneksi, $sql);

header("Location: ./list.php");
exit;
