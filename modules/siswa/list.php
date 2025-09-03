<?php
require "../../config/database.php";
include "../../includes/header.php";

$id_kelas = $_GET['id_kelas'] ?? 0;
$kelas = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM kelas WHERE id_kelas='$id_kelas'"));
?>
<div class="container mt-4">
  <h3>Data Siswa - <?= $kelas['kelas']." ".$kelas['jurusan_kelas']; ?></h3>
  <a href="#" class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalTambah">Tambah Data Siswa</a>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Jenis Kelamin</th>
        <th>QR-Code</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
    <?php
    $siswa = mysqli_query($db, "SELECT * FROM siswa WHERE id_kelas='$id_kelas' ORDER BY nama_siswa ASC");
    $no=1;
    while ($row = mysqli_fetch_assoc($siswa)) {
    ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['nama_siswa']; ?></td>
        <td><?= $row['nim']; ?></td>
        <td><?= $row['jenis_kelamin']; ?></td>
        <td>
          <a href="/buat_qrcode.php?id_kelas=<?= $row['id_kelas']; ?>&nim=<?= $row['nim']; ?>" class="btn btn-sm btn-secondary">Buat</a>
          <a href="javascript:void(0)" class="btn btn-sm btn-info" data-toggle="modal" data-target="#lihatQR<?= $row['id_siswa']; ?>">Lihat</a>
        </td>
        <td>
          <a href="javascript:void(0)" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#edit<?= $row['id_siswa']; ?>">Edit</a>
          <a href="delete.php?id_siswa=<?= $row['id_siswa']; ?>&id_kelas=<?= $row['id_kelas']; ?>" class="btn btn-sm btn-danger">Hapus</a>
        </td>
      </tr>
    <?php } ?>
    </tbody>
  </table>
</div>
<?php include "../../includes/footer.php"; ?>
