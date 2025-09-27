<?php
// require('koneksi.php');
require_once __DIR__ . '/config/autoload.php';

// Ambil data dari form dengan aman
$id_kelas = $_POST['id_kelas'] ?? null;
$bulan    = $_POST['bulan'] ?? date('m');
$tahun    = $_POST['tahun'] ?? date('Y');

if (!$id_kelas) {
    die("Kelas tidak dipilih. Silakan kembali dan pilih kelas.");
}

// 1. Ambil data kelas dan daftar siswa (Lebih aman dengan prepared statements)
$stmt_kelas = $db_koneksi->prepare("SELECT kelas, jurusan_kelas FROM kelas WHERE id_kelas = ?");
$stmt_kelas->bind_param("i", $id_kelas);
$stmt_kelas->execute();
$data_kelas = $stmt_kelas->get_result()->fetch_assoc();
$kelas = $data_kelas['kelas'];
$jurusan = $data_kelas['jurusan_kelas'];
$stmt_kelas->close();

$stmt_siswa = $db_koneksi->prepare("SELECT nim, nama_siswa FROM siswa WHERE id_kelas = ? ORDER BY nama_siswa ASC");
$stmt_siswa->bind_param("i", $id_kelas);
$stmt_siswa->execute();
$siswa_list = $stmt_siswa->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_siswa->close();

// 2. Ambil SEMUA data absensi untuk kelas dan bulan ini dalam SATU KALI query (Sangat Efisien!)
$nim_list = array_column($siswa_list, 'nim');
$placeholders = implode(',', array_fill(0, count($nim_list), '?'));

$stmt_absen = $db_koneksi->prepare("
    SELECT nim, tanggal, jam, jam_pulang, status 
    FROM absensi 
    WHERE nim IN ($placeholders) AND MONTH(tanggal) = ? AND YEAR(tanggal) = ?
");
// Tipe data binding: 's' untuk setiap nim, 's' untuk bulan, 's' untuk tahun
$types = str_repeat('s', count($nim_list)) . 'ss'; 
$params = array_merge($nim_list, [$bulan, $tahun]);
$stmt_absen->bind_param($types, ...$params);
$stmt_absen->execute();
$result_absen = $stmt_absen->get_result();

// 3. Olah data absensi ke dalam format yang mudah diakses: [nim][hari]
$data_absensi = [];
while ($row = $result_absen->fetch_assoc()) {
    $hari = (int)date('d', strtotime($row['tanggal']));
    $data_absensi[$row['nim']][$hari] = $row;
}
$stmt_absen->close();

// Persiapan data untuk ditampilkan
$tgl_terakhir  = date('t', strtotime("$tahun-$bulan-01"));
$nama_bulan_arr = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
$bulan_nama = $nama_bulan_arr[(int)$bulan];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Absensi Kelas <?= $kelas . ' ' . $jurusan; ?></title>
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fff; }
        @media print {
            .no-print { display: none; }
            .table { font-size: 10px; }
            .table td, .table th { padding: .3rem; }
        }
        .badge-hadir { background-color: #28a745; color: white; }
        .badge-telat { background-color: #ffc107; color: black; }
        td { vertical-align: middle !important; }
        td.nama-siswa { text-align: left; }
    </style>
</head>
<body>
<div class="container-fluid my-4">
    <div class="text-center mb-4">
        <h4>Laporan Absensi Kelas <?= htmlspecialchars($kelas . ' ' . $jurusan); ?></h4>
        <h5>Bulan <?= htmlspecialchars($bulan_nama . ' ' . $tahun); ?></h5>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-sm text-center">
            <thead class="thead-light">
                <tr>
                    <th rowspan="2">No</th>
                    <th rowspan="2" style="width: 25%;">Nama Siswa</th>
                    <th colspan="<?= $tgl_terakhir ?>">Tanggal</th>
                </tr>
                <tr>
                    <?php for ($h = 1; $h <= $tgl_terakhir; $h++): ?>
                        <th><?= $h ?></th>
                    <?php endfor; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($siswa_list as $index => $siswa): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td class="nama-siswa"><?= htmlspecialchars($siswa['nama_siswa']) ?></td>
                        <?php for ($h = 1; $h <= $tgl_terakhir; $h++): ?>
                            <td>
                                <?php
                                // Cukup periksa dari data yang sudah kita siapkan, tidak perlu query lagi!
                                if (isset($data_absensi[$siswa['nim']][$h])) {
                                    $absen = $data_absensi[$siswa['nim']][$h];
                                    $status_badge = $absen['status'] === 'Hadir' ? 'badge-hadir' : 'badge-telat';
                                    
                                    echo "<span class='badge $status_badge'>{$absen['status']}</span><br>";
                                    echo "<small>" . date('H:i', strtotime($absen['jam'])) . "</small>";
                                    
                                    // Tampilkan jam pulang jika ada
                                    if (!empty($absen['jam_pulang'])) {
                                        echo " - <i><small>" . date('H:i', strtotime($absen['jam_pulang'])) . "</small></i>";
                                    }
                                } else {
                                    echo "-"; // Tanda strip jika tidak ada data absen
                                }
                                ?>
                            </td>
                        <?php endfor; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div class="no-print mt-4 text-center">
        <button onclick="window.print()" class="btn btn-primary">Cetak Laporan</button>
    </div>
</div>
</body>
</html>