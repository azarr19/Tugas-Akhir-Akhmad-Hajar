<?php
require('koneksi.php');
$id_kelas = $_POST['id_kelas'];
$bulan    = $_POST['bulan'];

// Ambil data kelas
$sql    = "SELECT * FROM kelas WHERE id_kelas='$id_kelas'";
$query  = mysqli_query($db_koneksi, $sql);
$data   = mysqli_fetch_array($query);
$kelas  = $data["kelas"];
$jurusan = $data["jurusan_kelas"];

// Tanggal
$dari_tanggal  = date("Y-$bulan-01");
$tgl_terakhir  = date('t', strtotime($dari_tanggal));

// Ambil daftar siswa
$sql    = "SELECT nim, nama_siswa FROM siswa WHERE id_kelas='$id_kelas'";
$query  = mysqli_query($db_koneksi, $sql);
$siswa_list = [];
while ($row = mysqli_fetch_assoc($query)) {
    $siswa_list[] = $row;
}

// Nama bulan
$nama_bulan = [
    '01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni',
    '07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'
];
$bulan_nama = $nama_bulan[$bulan];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Absensi Kelas <?= $kelas . ' ' . $jurusan; ?></title>
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
            table { font-size: 12px; }
        }
        .badge-hadir { background-color: #28a745; }
        .badge-telat { background-color: #dc3545; }
        td { vertical-align: middle; text-align: center; }
        td.name-col { text-align: left; }
    </style>
</head>
<body>
<div class="container my-4">
    <h2 class="text-center mb-4">Absensi Kelas <?= $kelas . ' ' . $jurusan; ?><br>Bulan <?= $bulan_nama; ?></h2>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-sm text-center">
            <thead class="thead-light">
                <tr>
                    <th class="align-middle" rowspan="2">No</th>
                    <th class="align-middle" rowspan="2">Nama Siswa</th>
                    <th colspan="<?= $tgl_terakhir ?>">Tanggal</th>
                </tr>
                <tr>
                    <?php for ($h=1; $h<=$tgl_terakhir; $h++): ?>
                        <th><?= $h ?></th>
                    <?php endfor; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($siswa_list as $index => $siswa): ?>
                    <tr>
                        <td class="align-middle"><?= $index+1 ?></td>
                        <td class="align-middle name-col"><?= $siswa['nama_siswa'] ?></td>
                        <?php
                        for ($h=1; $h<=$tgl_terakhir; $h++) {
                            $tgl = sprintf("%02d", $h);
                            $sql_absen = "SELECT * FROM absensi WHERE nim='{$siswa['nim']}' AND tanggal='2025-$bulan-$tgl'";
                            $res_absen = mysqli_query($db_koneksi, $sql_absen);
                            $absen_data = mysqli_fetch_assoc($res_absen);

                            if ($absen_data) {
                                $status = $absen_data['status'] === 'H' ? 'Hadir' : 'Telat';
                                $badge = $absen_data['status'] === 'H' ? 'badge-hadir' : 'badge-telat';
                                echo "<td><span class='badge $badge'>$status</span><br>{$absen_data['jam']}</td>";
                            } else {
                                echo "<td>-</td>";
                            }
                        }
                        ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<script>
    window.print();
</script>
</body>
</html>
