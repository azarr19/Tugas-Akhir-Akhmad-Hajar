<?php
require_once __DIR__ . '/../config/autoload.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Absensi Siswa QR-Code</title>
  <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="/assets/css/style.css" rel="stylesheet">
  <!-- <link href="/assets/css/font-awesome/all.min.css" rel="stylesheet"> -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <style>
    /* Biar halaman full height */
    html,
    body {
      height: 100%;
      margin: 0;
    }

    body {
      display: flex;
      flex-direction: column;
    }

    main {
      flex: 1;
      /* Isi konten akan memenuhi ruang sisa */
    }

    footer {
      background: #f8f9fa;
      padding: 10px 0;
    }
  </style>
</head>

<body>
  <header id="header" class="d-flex align-items-center">
    <div class="container d-flex justify-content-between align-items-center">
      <nav class="nav-menu d-none d-lg-block">
        <ul class="nav-inner d-flex">
          <li><a href="<?= BASE_URL; ?>index.php">Home</a></li>
          <!-- <li><a href="<?= BASE_URL; ?>modules/attendance/attendance.php">Absensi</a></li> -->
          <li><a href="<?= BASE_URL; ?>modules/kelas/list.php">Data Kelas</a></li>
          <li><a href="<?= BASE_URL; ?>modules/user/list.php">Data User</a></li>
          <li><a href="<?= BASE_URL; ?>modules/report/report.php">Laporan</a></li>
        </ul>
      </nav>

      <?php if (isset($_SESSION['user'])): ?>
        <div class="dropdown">
          <a href="#" class="dropdown-toggle" id="userDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-user"></i> Halo, <?= $_SESSION['user']['username']; ?>
          </a>
          <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
            <a class="dropdown-item text-danger" href="#" data-toggle="modal" data-target="#logoutModal">Logout</a>
          </div>
        </div>
      <?php else: ?>
        <a href="<?= BASE_URL; ?>/auth/login.php" class="btn btn-sm btn-primary">Login</a>
      <?php endif; ?>
    </div>
  </header>

  <!-- Modal Logout -->
  <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="logoutModalLabel">Konfirmasi Logout</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          Apakah kamu yakin ingin logout?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <a href="<?= BASE_URL; ?>modules/auth/logout.php" class="btn btn-danger">Ya, Logout</a>
        </div>
      </div>
    </div>
  </div>

  <main id="main">