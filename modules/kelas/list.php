<?php
include "../../includes/header.php";

require_once __DIR__ . '../../../config/autoload.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login-form.php");
    exit;
}
?>

<main id="main">
  <section id="kelas" class="section-bg">
    <div class="container">
      <div class="d-flex justify-content-between mb-3">
        <h3>Data Kelas</h3>
        <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#tambahKelas">Tambah Kelas</a>
      </div>

      <!-- Tabel -->
      <div class="table-responsive">
        <table class="table table-striped table-bordered">
          <thead>
            <tr>
              <th>No</th>
              <th>Kelas</th>
              <th>Jurusan</th>
              <th>Siswa</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql = "SELECT * FROM kelas ORDER BY kelas ASC";
            $query = mysqli_query($db_koneksi, $sql);
            $no = 1;
            while ($row = mysqli_fetch_assoc($query)) :
            ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['kelas']); ?></td>
                <td><?= htmlspecialchars($row['jurusan_kelas']); ?></td>
                <td>
                  <a href="../siswa/list.php?id_kelas=<?= $row['id_kelas']; ?>" class="btn btn-success btn-sm">Lihat Siswa</a>
                </td>
                <td>
                  <!-- Tombol Edit -->
                  <a href="#" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editKelas<?= $row['id_kelas']; ?>">Edit</a>
                  <!-- Tombol Hapus -->
                  <a href="./delete.php?id=<?= $row['id_kelas']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus kelas ini?')">Hapus</a>
                </td>
              </tr>

              <!-- Modal Edit -->
              <div class="modal fade" id="editKelas<?= $row['id_kelas']; ?>" tabindex="-1" role="dialog">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <form action="./edit.php" method="POST">
                      <div class="modal-header">
                        <h5>Edit Data Kelas</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                      </div>
                      <div class="modal-body">
                        <input type="hidden" name="id_kelas" value="<?= $row['id_kelas']; ?>">
                        <div class="form-group">
                          <label>Kelas</label>
                          <select name="kelas" class="form-control" required>
                            <option value="<?= $row['kelas']; ?>"><?= $row['kelas']; ?></option>
                            <option value="X">X</option>
                            <option value="XI">XI</option>
                            <option value="XII">XII</option>
                          </select>
                        </div>
                        <div class="form-group">
                          <label>Jurusan</label>
                          <input type="text" name="jurusan" class="form-control" value="<?= $row['jurusan_kelas']; ?>" required>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</main>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahKelas" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="./add.php" method="POST">
        <div class="modal-header">
          <h5>Tambah Data Kelas</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Kelas</label>
            <select name="kelas" class="form-control" required>
              <option value="">-- Pilih Kelas --</option>
              <option value="X">X</option>
              <option value="XI">XI</option>
              <option value="XII">XII</option>
            </select>
          </div>
          <div class="form-group">
            <label>Jurusan</label>
            <input type="text" name="jurusan" class="form-control" placeholder="Masukan Jurusan" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Tambah</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include "../../includes/footer.php"; ?>
