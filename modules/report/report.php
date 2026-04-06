<?php
require_once __DIR__ . '../../../config/autoload.php';

if (!isset($_SESSION['user'])) {
  header("Location: ../auth/login-form.php");
  exit;
}

include "../../includes/header.php";
?>

<!DOCTYPE html>
<html lang="en">

<main id="main">
  <section id="contact" class="contact section-bg">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="info d-flex flex-column justify-content-center">
            <form action="./report-action.php" target="_blank" method="POST">
              <div class="form-row">
                <div class="col-md-6 form-group">
                  <label>Pilih Kelas :</label>
                  <select class="form-control" name="id_kelas">
                    <?php
                    $sql    = "SELECT * FROM kelas ORDER BY kelas ASC";
                    $query    = mysqli_query($db_koneksi, $sql);
                    while ($data = mysqli_fetch_array($query)) {
                    ?>
                      <option value="<?php echo $data["id_kelas"]; ?>"><?php echo $data["kelas"] . " - " . $data["jurusan_kelas"]; ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="col-md-6 form-group">
                  <label>Pilih Bulan:</label>
                  <select class="form-control" name="bulan">
                    <option value="01">Januari</option>
                    <option value="02">Februari</option>
                    <option value="03">Maret</option>
                    <option value="04">April</option>
                    <option value="05">Mei</option>
                    <option value="06">Juni</option>
                    <option value="07">Juli</option>
                    <option value="08">Agustus</option>
                    <option value="09">September</option>
                    <option value="10">Oktober</option>
                    <option value="11">November</option>
                    <option value="12">Desember</option>
                  </select>
                </div>
              </div>
              <div class="text-center"><button type="submit" class="btn btn-success">Cetak Laporan</button></div>
            </form>
          </div>
        </div>
      </div>
      <br><br><br><br><br><br><br><br><br><br><br><br>
    </div>
  </section>
</main><!-- End #main -->

<?php include "../../includes/footer.php"; ?>