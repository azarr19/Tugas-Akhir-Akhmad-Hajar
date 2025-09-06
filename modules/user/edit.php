<?php
require "../../config/database.php";

$id_user = $_POST["id_user"];
$username = $_POST["username"];
$role     = $_POST["role"];
$aktif    = $_POST["aktif"];

mysqli_query($db_koneksi, "UPDATE users SET username='$username', role='$role', aktif='$aktif' WHERE id_user='$id_user'");
header("Location: list.php?id_user=$id_user");
exit;
