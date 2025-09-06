<?php
require "../../config/database.php";

// pastikan session sudah dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
  header("Location: ../auth/login-form.php");
  exit;
}

// current logged-in user (jika ada)
$currentUser = $_SESSION['user'] ?? null;

include "../../includes/header.php";
?>
<main id="main">
    <section id="user" class="section-bg">
        <div class="container">
            <div class="d-flex justify-content-between mb-3">
                <h3>Data User</h3>
                <?php if ($currentUser && $currentUser['role'] === 'administrator') { ?>
                    <a href="#" class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalTambah">Tambah Data User</a>
                <?php } ?>
            </div>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Aktif</th>
                        <?php if ($currentUser && $currentUser['role'] === 'administrator') { ?>
                            <th>Aksi</th>
                        <?php } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $users = mysqli_query($db_koneksi, "SELECT * FROM users ORDER BY nama ASC");
                    $no = 1;

                    if (mysqli_num_rows($users) > 0) {
                        while ($row = mysqli_fetch_assoc($users)) {
                            // gunakan htmlspecialchars untuk mencegah XSS saat menampilkan data
                            $nama = htmlspecialchars($row['nama']);
                            $username = htmlspecialchars($row['username']);
                            $role = htmlspecialchars(ucfirst($row['role']));
                            $aktif = $row['aktif'] == '1' ? 'Ya' : 'Tidak';
                    ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $nama; ?></td>
                                <td><?= $username; ?></td>
                                <td><?= $role; ?></td>
                                <td><?= $aktif; ?></td>

                                <?php if ($currentUser && $currentUser['role'] === 'administrator') { ?>
                                    <td>
                                        <a href="javascript:void(0)" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#edit<?= $row['id_user']; ?>">Edit</a>
                                        <a href="delete.php?id_user=<?= urlencode($row['id_user']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus user <?= addslashes($nama); ?> ?')">Hapus</a>
                                        <a href="javascript:void(0)" class="btn btn-sm btn-info" data-toggle="modal" data-target="#changePassword<?= $row['id_user']; ?>">Ubah Password</a>
                                    </td>
                                <?php } ?>
                            </tr>

                            <!-- Modal Edit -->
                            <div class="modal fade" id="edit<?= $row['id_user']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="edit.php" method="POST">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Data</h5>
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="id_user" value="<?= $row['id_user']; ?>">
                                                <div class="form-group">
                                                    <label>Nama</label>
                                                    <input type="text" name="nama" class="form-control" value="<?= $row['nama']; ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label>Username</label>
                                                    <input type="text" name="username" class="form-control" value="<?= $row['username']; ?>">
                                                </div>
                                                <?php if ($user['role'] == 'administrator') { ?>
                                                    <div class="form-group">
                                                        <label>Role</label>
                                                        <select name="role" class="form-control">
                                                            <option value="administrator" <?= $row['role'] == "administrator" ? "selected" : ""; ?>>Administrator</option>
                                                            <option value="guru" <?= $row['role'] == "guru" ? "selected" : ""; ?>>Guru</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Aktif</label>
                                                        <select name="aktif" class="form-control">
                                                            <option value="1" <?= $row['aktif'] == "1" ? "selected" : ""; ?>>Ya</option>
                                                            <option value="0" <?= $row['aktif'] == "0" ? "selected" : ""; ?>>Tidak</option>
                                                        </select>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal Change Password -->

                            <div class="modal fade" id="changePassword<?= $row['id_user']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="change_password.php" method="POST">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Change Password</h5>
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="id_user" value="<?= $row['id_user']; ?>">
                                                <div class="form-group">
                                                    <label>Password Baru</label>
                                                    <input type="password" name="new_password" class="form-control">
                                                </div>
                                                <div class="form-group">
                                                    <label>Konfirmasi Password</label>
                                                    <input type="password" name="confirm_password" class="form-control">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                    <?php
                        } // end while
                    } else {
                        $colspan = ($currentUser && $currentUser['role'] === 'administrator') ? 6 : 5;
                        echo "<tr><td colspan=\"{$colspan}\" class=\"text-center\">Tidak ada user</td></tr>";
                    }
                    ?>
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
                    <h5 class="modal-title">Tambah Data User</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_user" value="<?= $id_user; ?>">
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="text" name="password" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role" class="form-control">
                            <option value="">-- Pilih --</option>
                            <option value="administrator">Administrator</option>
                            <option value="guru">Guru</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Aktif</label>
                        <select name="aktif" class="form-control">
                            <option value="1">Ya</option>
                            <option value="0">Tidak</option>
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

<!-- Modal Tambah (sama seperti yang kamu punya) -->
<?php include "../../includes/footer.php"; ?>