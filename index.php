<?php
  session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Absensi Siswa/Siswi</title>
  <meta content="" name="descriptison">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">
  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/icofont/icofont.min.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/venobox/venobox.css" rel="stylesheet">
  <link href="assets/vendor/owl.carousel/assets/owl.carousel.min.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Knight - v2.1.0
  * Template URL: https://bootstrapmade.com/knight-free-bootstrap-theme/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

  <!-- ======= Hero Section ======= -->
  <section id="hero">
    <div class="hero-container">
      <a href="#" class="hero-logo" data-aos="zoom-in"><img src="./assets/logo/tut_wuri_handayani-removebg-preview.png" width="120"></a>
      <h1 data-aos="zoom-in" style="color: #000;">Absensi Siswa/Siswi</h1>
      <h2 data-aos="zoom-in" style="color: #000;">Berbasis Qr-code</h2>
      <!-- <a data-aos="fade-up" href="modules/kelas/list.php" class="btn-get-started scrollto">Data Kelas</a> -->
      
      <!-- Login -->
      <?php if (!isset($_SESSION['user'])): ?>
        <a data-aos="fade-up" href="absensi.php" class="btn-get-started scrollto">Mulai Absensi</a>
        <a data-aos="fade-up" href="modules/auth/login-form.php" class="btn-primary scrollto">Login Admin</a>
      <?php else: ?>
        <a data-aos="fade-up" href="modules/kelas/list.php" class="btn-get-started scrollto">Data Kelas</a>
      <?php endif; ?>
  </section><!-- End Hero -->
  </main>
  <!-- Vendor JS Files -->
  <script src="assets/vendor/jquery/jquery.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/jquery.easing/jquery.easing.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/jquery-sticky/jquery.sticky.js"></script>
  <script src="assets/vendor/venobox/venobox.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/owl.carousel/owl.carousel.min.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>