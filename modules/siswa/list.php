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
            <th>Email</th>
            <th>Jenis Kelamin</th>
            <th>Kartu</th>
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
              <td><?= $row['email'] ?? '-'; ?></td>
              <td><?= $row['jenis_kelamin']; ?></td>
              <td>
                <a href="/buat_qrcode.php?id_kelas=<?= $row['id_kelas']; ?>&nim=<?= $row['nim']; ?>" class="btn btn-sm btn-secondary">Buat</a>
                <a href="javascript:void(0)" class="btn btn-sm btn-info" data-toggle="modal" data-target="#lihatKartu<?= $row['id_siswa']; ?>">Lihat</a>
              </td>
              <td>
                <a
                  href="kirim_kartu.php?id_siswa=<?= $row['id_siswa']; ?>"
                  class="btn btn-sm btn-success"
                >Kirim</a>
                <a href="javascript:void(0)" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#edit<?= $row['id_siswa']; ?>">Edit</a>
                <a href="delete.php?id_siswa=<?= $row['id_siswa']; ?>&id_kelas=<?= $row['id_kelas']; ?>" class="btn btn-sm btn-danger">Hapus</a>
              </td>
            </tr>

            <!-- Modal Lihat Kartu -->
            <div class="modal fade" id="lihatKartu<?= $row['id_siswa']; ?>" tabindex="-1">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Kartu Pelajar</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                  </div>
                  <div class="modal-body text-center">
                    <?php
                    $nim_siswa = $row['nim'];
                    $cardFileFromDb = $row['card_file'] ?? '';
                    $cardFile = $cardFileFromDb !== '' ? "../../" . ltrim($cardFileFromDb, '/') : "../../img_kartu/$nim_siswa.png";
                    $qrFile = "../../img_qrcode/$nim_siswa.png";
                    $imgSrc = file_exists($cardFile) ? $cardFile : (file_exists($qrFile) ? $qrFile : '');
                    ?>
                    <?php if ($imgSrc !== ''): ?>
                      <img src="<?= $imgSrc; ?>" width="260">
                    <?php else: ?>
                      <div class="text-muted">Kartu belum dibuat. Klik `Buat` terlebih dahulu.</div>
                    <?php endif; ?>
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
                      <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="<?= $row['email'] ?? ''; ?>">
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
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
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