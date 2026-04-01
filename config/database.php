<?php

date_default_timezone_set('Asia/Jakarta');

// Ensure .env is available even when this file is required directly.
if (
	(!isset($_ENV['DB_HOST']) || $_ENV['DB_HOST'] === '') &&
	file_exists(__DIR__ . '/../vendor/autoload.php')
) {
	require_once __DIR__ . '/../vendor/autoload.php';
	if (class_exists('Dotenv\\Dotenv')) {
		$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
		$dotenv->safeLoad();
	}
}

$db_host = $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?: 'localhost';
$db_port = (int)($_ENV['DB_PORT'] ?? getenv('DB_PORT') ?: 3306);
$db_user = $_ENV['DB_USER'] ?? getenv('DB_USER') ?: 'root';
$db_pass = $_ENV['DB_PASSWORD'] ?? getenv('DB_PASSWORD') ?: '';
$db_nama = $_ENV['DB_DATABASE'] ?? getenv('DB_DATABASE') ?: 'absensi_siswa';

$db_koneksi	= mysqli_connect($db_host, $db_user, $db_pass, $db_nama, $db_port);

if (!$db_koneksi) {
	die("Koneksi gagal: " . mysqli_connect_error());
}
