<?php
require "../../config/database.php";


$id = $_GET["id"];

// check masih ada siswa di kelas ini
$result = mysqli_query($db_koneksi, "SELECT COUNT(*) AS total FROM siswa WHERE id_kelas='$id'");
$row = mysqli_fetch_assoc($result);
if ($row['total'] > 0) {
    // jika masih ada siswa, tampilkan pesan error dan hentikan proses penghapusan
    echo "<script>alert('Tidak dapat menghapus kelas ini karena masih ada siswa yang terdaftar.'); window.location.href = './list.php';</script>";
    exit;
}
$sql = "DELETE FROM kelas WHERE id_kelas='$id'";
mysqli_query($db_koneksi, $sql);


header("Location: ./list.php");
exit;
