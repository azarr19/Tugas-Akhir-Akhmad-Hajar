<?php

require "../../config/database.php";

$id_user = $_POST["id_user"];
$new_password = trim($_POST["new_password"]);
$confirm_password = trim($_POST["confirm_password"]);

if ($new_password === $confirm_password) {
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    mysqli_query($db_koneksi, "UPDATE users SET password='$hashed_password' WHERE id_user='$id_user'");
}
header("Location: list.php?id_user=$id_user");