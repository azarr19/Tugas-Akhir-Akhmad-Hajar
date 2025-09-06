<?php
require "../../config/database.php";

$id_user = $_GET["id_user"];

mysqli_query($db_koneksi, "DELETE FROM users WHERE id_user='$id_user'");
header("Location: list.php?id_user=$id_user");
exit;
