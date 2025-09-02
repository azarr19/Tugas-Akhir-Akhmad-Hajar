<?php
// koneksi.php
date_default_timezone_set('Asia/Jakarta');

$db_host	= "localhost";
$db_user	= "root";
$db_pass	= "";
$db_nama	= "absensi_siswa";
$db_koneksi	= mysqli_connect($db_host, $db_user, $db_pass, $db_nama);
if (!$db_koneksi) {
	die("Koneksi gagal: " . mysqli_connect_error());
}
