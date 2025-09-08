<?php

date_default_timezone_set('Asia/Jakarta');

$db_host = $_ENV['DB_HOST'];
$db_user = $_ENV['DB_USER'];
$db_pass = $_ENV['DB_PASSWORD'];
$db_nama = $_ENV['DB_DATABASE'];

$db_koneksi	= mysqli_connect($db_host, $db_user, $db_pass, $db_nama);

if (!$db_koneksi) {
	die("Koneksi gagal: " . mysqli_connect_error());
}
