<?php
session_start();
require "../../config/database.php";

$username = trim($_POST['username']);
$password = trim($_POST['password']);

$result = mysqli_query($db_koneksi, "SELECT * FROM users WHERE username='$username' LIMIT 1");
$user = mysqli_fetch_assoc($result);

if ($user && password_verify($password, $user['password'])) {
    // simpan data user ke session
    $_SESSION['user'] = [
        'id' => $user['id_user'],
        'username' => $user['username'],
        'role' => $user['role']
    ];
    header("Location: ../kelas/list.php");
    exit;
} else {
    header("Location: ./login.php?error=1");
    exit;
}
