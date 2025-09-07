<?php

date_default_timezone_set('Asia/Jakarta');

$db_host = $_ENV['DB_HOST'] ?? 'mysql-server-main';
$db_user = $_ENV['DB_USER'] ?? 'qrcode_attendance_client_user';
$db_pass = $_ENV['DB_PASSWORD'] ?? 'VWs!7xte96NYK$IqA%e#';
$db_nama = $_ENV['DB_DATABASE'] ?? 'qrcode_attendance_client';

$db_host = 'mysql-server-main';
$db_port = 3306;
$db_user = 'qrcode_attendance_client_user';
$db_pass = 'VWs!7xte96NYK$IqA%e#';
$db_nama = 'qrcode_attendance_client';

$db_koneksi	= mysqli_connect($db_host, $db_user, $db_pass, $db_nama);

if (!$db_koneksi) {
	die("Koneksi gagal: " . mysqli_connect_error());
}
