<?php
require "../../config/database.php";

$nama      = $_POST["nama"];
$username  = $_POST["username"];
$password  = $_POST["password"];
$role      = $_POST["role"];
$aktif     = $_POST["aktif"];
$password = password_hash($password, PASSWORD_DEFAULT);

mysqli_query($db_koneksi, "INSERT INTO users (nama, username, role, aktif, password) VALUES ('$nama','$username','$role','$aktif','$password')");
header("Location: list.php");
exit;
