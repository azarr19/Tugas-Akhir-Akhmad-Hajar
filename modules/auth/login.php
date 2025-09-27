<?php
session_start();
require "../../config/database.php"; // Pastikan path ini benar

// 1. Pastikan script ini hanya diakses melalui metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Jika diakses langsung (via GET), tendang ke halaman login
    header("Location: ./login-form.php");
    exit;
}

// 2. Ambil data dengan aman menggunakan null coalescing operator (??) untuk menghindari error
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

// Jika username atau password kosong setelah di-trim, jangan proses
if (empty($username) || empty($password)) {
    header("Location: ./login-form.php?error=1");
    exit;
}

// 3. Gunakan prepared statement untuk mencegah SQL Injection (Sangat Direkomendasikan!)
$stmt = $db_koneksi->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if ($user && password_verify($password, $user['password'])) {
    // simpan data user ke session
    $_SESSION['user'] = [
        'id'       => $user['id_user'],
        'username' => $user['username'],
        'nama'     => $user['nama'], // Mungkin Anda butuh nama juga
        'role'     => $user['role']
    ];

    // Redirect ke halaman index utama setelah login berhasil
    header("Location: ../../index.php"); 
    exit;
} else {
    // 4. Redirect ke LOKASI YANG BENAR jika login gagal
    header("Location: ./login-form.php?error=1");
    exit;
}