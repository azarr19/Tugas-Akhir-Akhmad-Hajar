<?php
require_once __DIR__ . '/config/autoload.php';

// Variabel untuk notifikasi dan data tampilan
$pesan_notifikasi = null;
$tipe_notifikasi = 'info';
$data_siswa_scan = null; // Untuk menyimpan data siswa yang di-scan

if (isset($_POST['scancode'])) {
    $nim_scan = $_POST['scancode'];
    
    // 1. Cek apakah siswa terdaftar (MENGGUNAKAN PREPARED STATEMENT - LEBIH AMAN!)
    $stmt_siswa = $db_koneksi->prepare("SELECT * FROM siswa WHERE nim = ?");
    $stmt_siswa->bind_param("s", $nim_scan);
    $stmt_siswa->execute();
    $result_siswa = $stmt_siswa->get_result();
    $data_siswa_scan = $result_siswa->fetch_assoc();
    $stmt_siswa->close();

    if ($data_siswa_scan) {
        // --- Siswa Ditemukan ---
        $id_kelas   = $data_siswa_scan["id_kelas"];
        $nim        = $data_siswa_scan["nim"];
        $nama_siswa = $data_siswa_scan["nama_siswa"];
        $hari_ini   = date("Y-m-d");
        $jam_sekarang = date("H:i:s");

        // 2. Cek status absensi hari ini
        $stmt_cek = $db_koneksi->prepare("SELECT * FROM absensi WHERE nim = ? AND tanggal = ?");
        $stmt_cek->bind_param("ss", $nim, $hari_ini);
        $stmt_cek->execute();
        $result_cek = $stmt_cek->get_result();
        $data_absen_hari_ini = $result_cek->fetch_assoc();
        $stmt_cek->close();

        if (!$data_absen_hari_ini) {
            // === KONDISI 1: BELUM ABSEN SAMA SEKALI (PROSES ABSEN MASUK) ===
            $mulai_absen = "07:00:00";
            $batas_hadir = "08:00:00";
            $status = ($jam_sekarang <= $batas_hadir) ? "Hadir" : "Telat";

            $stmt_insert = $db_koneksi->prepare("INSERT INTO absensi (nim, tanggal, jam, status) VALUES (?, ?, ?, ?)");
            $stmt_insert->bind_param("ssss", $nim, $hari_ini, $jam_sekarang, $status);
            $stmt_insert->execute();
            $stmt_insert->close();

            $pesan_notifikasi = "<strong>Berhasil Absen Masuk!</strong><br>Terima kasih, $nama_siswa.";
            $tipe_notifikasi = 'success';

        } elseif ($data_absen_hari_ini && is_null($data_absen_hari_ini['jam_pulang'])) {
            // === KONDISI 2: SUDAH MASUK, BELUM PULANG (PROSES ABSEN PULANG) ===
            $stmt_update = $db_koneksi->prepare("UPDATE absensi SET jam_pulang = ? WHERE nim = ? AND tanggal = ?");
            $stmt_update->bind_param("sss", $jam_sekarang, $nim, $hari_ini);
            $stmt_update->execute();
            $stmt_update->close();

            $pesan_notifikasi = "<strong>Berhasil Absen Pulang!</strong><br>Hati-hati di jalan, $nama_siswa.";
            $tipe_notifikasi = 'success';

        } else {
            // === KONDISI 3: SUDAH ABSEN MASUK DAN PULANG ===
            $pesan_notifikasi = "<strong>Informasi!</strong><br>Anda sudah melakukan absensi masuk dan pulang hari ini.";
            $tipe_notifikasi = 'warning';
        }

    } else {
        // --- Siswa Tidak Ditemukan ---
        $pesan_notifikasi = "<strong>Gagal!</strong><br>Kartu Anda Tidak Terdaftar.";
        $tipe_notifikasi = 'danger';
    }

    // 3. Ambil data untuk ditampilkan di tabel (hanya jika siswa ditemukan)
    if ($data_siswa_scan) {
        $id_kelas = $data_siswa_scan['id_kelas'];
        
        $sql2 = "SELECT * FROM kelas WHERE id_kelas='$id_kelas'";
        $query2 = mysqli_query($db_koneksi, $sql2);
        $data2 = mysqli_fetch_array($query2);
        $kelas = $data2["kelas"];
        $jurusan = $data2["jurusan_kelas"];

        $sql3 = "SELECT * FROM siswa WHERE id_kelas='$id_kelas'";
        $query3 = mysqli_query($db_koneksi, $sql3);
        $d = 0;
        $semua_siswa = [];
        while ($data3 = mysqli_fetch_array($query3)) {
            $semua_siswa[$d]['nim'] = $data3["nim"];
            $semua_siswa[$d]['nama'] = $data3["nama_siswa"];
            $d++;
        }
        
        $tgl_terakhir = date('t');
        $dari_tanggal = date("Y-m-01");
        $sampai_tanggal = date("Y-m-t");

        for ($i = 0; $i < count($semua_siswa); $i++) {
            // Inisialisasi data absensi untuk setiap siswa
            for ($h = 1; $h <= $tgl_terakhir; $h++) {
                $keterangan[$i][$h] = "";
                $jam_absen[$i][$h] = "";
                $jam_pulang[$i][$h] = ""; // Inisialisasi jam pulang
            }

            $nim_siswa_loop = $semua_siswa[$i]['nim'];
            $sql4 = "SELECT * FROM absensi WHERE nim='$nim_siswa_loop' AND tanggal BETWEEN '$dari_tanggal' AND '$sampai_tanggal'";
            $query4 = mysqli_query($db_koneksi, $sql4);

            while ($data4 = mysqli_fetch_array($query4)) {
                $tgl_absen = (int)date('d', strtotime($data4['tanggal']));
                $keterangan[$i][$tgl_absen] = $data4["status"];
                $jam_absen[$i][$tgl_absen] = $data4["jam"];
                $jam_pulang[$i][$tgl_absen] = $data4["jam_pulang"]; // Ambil data jam pulang
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Absensi Siswa Qr-Code</title>
    <link href="assets/img/favicon.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/icofont/icofont.min.css" rel="stylesheet">
    <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="assets/vendor/venobox/venobox.css" rel="stylesheet">
    <link href="assets/vendor/owl.carousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <header id="header" class="d-flex align-items-center">
        <div class="container">
            <div class="logo d-block d-lg-none">
                <a href="index.html"><img src="./assets/logo/tut_wuri_handayani-removebg-preview.png" class="img-fluid"></a>
            </div>
            <nav class="nav-menu d-none d-lg-block">
                <ul class="nav-inner">
                    <li><a href="index.php">Home</a></li>
                    <li class="nav-logo"><a><img src="./assets/logo/tut_wuri_handayani-removebg-preview.png" width="60" class="img-fluid"></a></li>
                    <li class="active"><a href="absensi.php">Absensi</a></li>
                </ul>
            </nav></div>
    </header><main id="main">
        <section id="pricing" class="pricing section-bg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-2 col-md-2 mt-2 mt-md-0"></div>
                    <div class="col-lg-8 col-md-8 mt-8 mt-md-0">
                        <div class="box recommended" data-aos="zoom-in">
                            <span class="recommended-badge">Absensi Qr-Code<br>Arahkan Kartu Anda Ke Kamera</span>
                            <center>
                                <canvas></canvas>
                            </center>
                        </div>
                        
                        <?php if ($pesan_notifikasi): ?>
                            <div class="alert alert-<?php echo $tipe_notifikasi; ?> mt-3">
                                <center>
                                    <?php echo $pesan_notifikasi; ?>
                                </center>
                            </div>
                        <?php endif; ?>

                        <?php if ($data_siswa_scan): ?>
                            <div class="panel panel-default mt-3">
                                <div class="panel-heading">Data Siswa <?php echo $kelas . " " . $jurusan; ?></div>
                                <div class="panel">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th width="1%" rowspan="2">No</th>
                                                    <th rowspan="2">Nama Siswa</th>
                                                    <th colspan="<?php echo $tgl_terakhir; ?>">Absensi Bulan <?php echo date("F"); ?></th>
                                                </tr>
                                                <tr>
                                                    <?php for ($h = 1; $h <= $tgl_terakhir; $h++) { ?>
                                                        <th width="1%"><?php echo $h; ?></th>
                                                    <?php } ?>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php for ($i = 0; $i < count($semua_siswa); $i++) { ?>
                                                    <tr class="odd gradeX">
                                                        <td><?php echo $i + 1; ?></td>
                                                        <td><?php echo $semua_siswa[$i]['nama']; ?></td>
                                                        <?php for ($h = 1; $h <= $tgl_terakhir; $h++) { ?>
                                                            <td>
                                                                <?php 
                                                                    // --- TAMPILAN BARU DENGAN JAM PULANG ---
                                                                    echo $keterangan[$i][$h];
                                                                    if (!empty($jam_absen[$i][$h])) {
                                                                        echo "<br><small>" . date('H:i', strtotime($jam_absen[$i][$h])) . "</small>";
                                                                    }
                                                                    if (!empty($jam_pulang[$i][$h])) {
                                                                        echo "<br><i><small>" . date('H:i', strtotime($jam_pulang[$i][$h])) . "</small></i>";
                                                                    }
                                                                ?>
                                                            </td>
                                                        <?php } ?>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-lg-2 col-md-2 mt-2 mt-md-0"></div>
                </div>
                <br><br><br><br><br><br><br><br><br><br><br><br>
            </div>
        </section>
    </main><a href="#" class="back-to-top"><i class="icofont-simple-up"></i></a>

    <script src="assets/vendor/jquery/jquery.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/jquery.easing/jquery.easing.min.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>
    <script src="assets/vendor/jquery-sticky/jquery.sticky.js"></script>
    <script src="assets/vendor/venobox/venobox.min.js"></script>
    <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="assets/vendor/owl.carousel/owl.carousel.min.js"></script>
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/jquery-1.10.2.js"></script>
    <script type="text/javascript" src="assets/js/qrcodelib.js"></script>
    <script type="text/javascript" src="assets/js/webcodecamjquery.js"></script>
    <script type="text/javascript">
        var arg = {
            resultFunction: function(result) {
                var redirect = 'absensi.php';
                $.redirectPost(redirect, {
                    scancode: result.code
                });
            }
        };
        var decoder = $("canvas").WebCodeCamJQuery(arg).data().plugin_WebCodeCamJQuery;
        decoder.buildSelectMenu("select");
        decoder.play();
        $('select').on('change', function() {
            decoder.stop().play();
        });
        $.extend({
            redirectPost: function(location, args) {
                var form = '';
                $.each(args, function(key, value) {
                    form += '<input type="hidden" name="' + key + '" value="' + value + '">';
                });
                $('<form action="' + location + '" method="POST">' + form + '</form>').appendTo('body').submit();
            }
        });
    </script>
</body>
</html>