<?php
include "../../includes/header.php";

require_once __DIR__ . '../../../config/autoload.php';

if (!isset($_SESSION['user'])) {
  header("Location: ../auth/login-form.php");
  exit;
}

$id_kelas = $_GET['id_kelas'] ?? 0;
$kelas = mysqli_fetch_assoc(mysqli_query($db_koneksi, "SELECT * FROM kelas WHERE id_kelas='$id_kelas'"));
?>

<main id="main">
  <section id="siswa" class="section-bg">
    <div class="container">
      <div class="d-flex justify-content-between mb-3">
        <h3>Data Siswa - <?= $kelas['kelas'] . " " . $kelas['jurusan_kelas']; ?></h3>
        <a href="#" class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalTambah">Tambah Data Siswa</a>
      </div>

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
          $siswa = mysqli_query($db_koneksi, "SELECT * FROM siswa WHERE id_kelas='$id_kelas' ORDER BY nama_siswa ASC");
          $no = 1;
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

            <!-- Modal Lihat QR -->
            <div class="modal fade" id="lihatQR<?= $row['id_siswa']; ?>" tabindex="-1">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">QR Code Siswa</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                  </div>
                  <div class="modal-body text-center">
                    <?php
                    $nim_siswa = $row['nim'];
                    $file = "../../img_qrcode/$nim_siswa.png";
                    ?>
                    <img src="<?= file_exists($file) ? $file : '../../img_qrcode/0000.png'; ?>" width="150">
                  </div>
                </div>
              </div>
            </div>

            <!-- Modal Edit -->
            <div class="modal fade" id="edit<?= $row['id_siswa']; ?>" tabindex="-1">
              <div class="modal-dialog">
                <div class="modal-content">
                  <form action="edit.php" method="POST">
                    <div class="modal-header">
                      <h5 class="modal-title">Edit Data</h5>
                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                      <input type="hidden" name="id_kelas" value="<?= $id_kelas; ?>">
                      <input type="hidden" name="id_siswa" value="<?= $row['id_siswa']; ?>">
                      <div class="form-group">
                        <label>Nama Siswa</label>
                        <input type="text" name="nama" class="form-control" value="<?= $row['nama_siswa']; ?>">
                      </div>
                      <div class="form-group">
                        <label>NIM</label>
                        <input type="text" name="nim" class="form-control" value="<?= $row['nim']; ?>">
                      </div>
                      <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jk" class="form-control">
                          <option value="L" <?= $row['jenis_kelamin'] == "L" ? "selected" : ""; ?>>Laki-laki</option>
                          <option value="P" <?= $row['jenis_kelamin'] == "P" ? "selected" : ""; ?>>Perempuan</option>
                        </select>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </section>
</main>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="./add.php" method="POST">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Data Siswa</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_kelas" value="<?= $id_kelas; ?>">
          <div class="form-group">
            <label>Nama Siswa</label>
            <input type="text" name="nama" class="form-control">
          </div>
          <div class="form-group">
            <label>NIM</label>
            <input type="text" name="nim" class="form-control">
          </div>
          <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jk" class="form-control">
              <option value="">-- Pilih --</option>
              <option value="L">Laki-laki</option>
              <option value="P">Perempuan</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Tambah</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include "../../includes/footer.php"; ?>