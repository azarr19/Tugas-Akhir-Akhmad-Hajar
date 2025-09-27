<?php
// ... (Bagian PHP Anda di atas sini tidak ada perubahan, sudah sangat bagus)
require_once __DIR__ . '../../../config/autoload.php';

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
if (!empty($siswa_list)) {
    $nim_list = array_column($siswa_list, 'nim');
    $placeholders = implode(',', array_fill(0, count($nim_list), '?'));

    $stmt_absen = $db_koneksi->prepare("
        SELECT nim, tanggal, jam, jam_pulang, status 
        FROM absensi 
        WHERE nim IN ($placeholders) AND MONTH(tanggal) = ? AND YEAR(tanggal) = ?
    ");
    $types = str_repeat('s', count($nim_list)) . 'ss'; 
    $params = array_merge($nim_list, [$bulan, $tahun]);
    $stmt_absen->bind_param($types, ...$params);
    $stmt_absen->execute();
    $result_absen = $stmt_absen->get_result();
    
    $data_absensi = [];
    while ($row = $result_absen->fetch_assoc()) {
        $hari = (int)date('d', strtotime($row['tanggal']));
        $data_absensi[$row['nim']][$hari] = $row;
    }
    $stmt_absen->close();
} else {
    $data_absensi = [];
}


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
    <link href="../../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* 4. Perbaikan pada CSS & Print Style */
        body { background-color: #f8f9fa; /* Warna latar yang lebih soft */ }
        .nama-siswa { text-align: left !important; }
        
        @media print {
            body { background-color: #fff; }
            .no-print { display: none; }
            .table { font-size: 10px; }
            .table td, .table th { padding: .3rem; }
            .card { border: 0; box-shadow: none; } /* Hilangkan border & shadow card saat print */
            .badge { border: 1px solid #ddd; } /* Beri border tipis pada badge saat print */
        }
    </style>
</head>
<body>
<div class="container my-4">
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Laporan Absensi Kelas <?= htmlspecialchars($kelas . ' ' . $jurusan); ?></h4>
            <p class="mb-0">Bulan <?= htmlspecialchars($bulan_nama . ' ' . $tahun); ?></p>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover table-sm text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th rowspan="2" class="align-middle">No</th>
                            <th rowspan="2" class="align-middle nama-siswa" style="width: 25%;">Nama Siswa</th>
                            <th colspan="<?= $tgl_terakhir ?>">Tanggal</th>
                        </tr>
                        <tr>
                            <?php for ($h = 1; $h <= $tgl_terakhir; $h++): ?>
                                <th class="p-1"><?= $h ?></th>
                            <?php endfor; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($siswa_list)): ?>
                            <tr>
                                <td colspan="<?= $tgl_terakhir + 2; ?>">Tidak ada data siswa di kelas ini.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($siswa_list as $index => $siswa): ?>
                                <tr>
                                    <td class="align-middle"><?= $index + 1 ?></td>
                                    <td class="align-middle nama-siswa"><?= htmlspecialchars($siswa['nama_siswa']) ?></td>
                                    <?php for ($h = 1; $h <= $tgl_terakhir; $h++): ?>
                                        <td class="align-middle p-1">
                                            <?php
                                            if (isset($data_absensi[$siswa['nim']][$h])) {
                                                $absen = $data_absensi[$siswa['nim']][$h];
                                                
                                                // 2. Ganti badge custom dengan kelas Bootstrap standar
                                                $status_badge = $absen['status'] === 'Hadir' ? 'badge-success' : 'badge-warning';
                                                
                                                echo "<span class='badge badge-pill {$status_badge}'>{$absen['status']}</span>";
                                                
                                                // 3. Tampilan jam dibuat lebih terstruktur
                                                echo "<div class='text-muted small mt-1'>";
                                                echo date('H:i', strtotime($absen['jam']));
                                                if (!empty($absen['jam_pulang'])) {
                                                    echo " - " . date('H:i', strtotime($absen['jam_pulang']));
                                                }
                                                echo "</div>";

                                            } else {
                                                echo "-";
                                            }
                                            ?>
                                        </td>
                                    <?php endfor; ?>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="no-print mt-4 text-center">
        <button onclick="window.print()" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer-fill" viewBox="0 0 16 16"><path d="M5 1a2 2 0 0 0-2 2v1h10V3a2 2 0 0 0-2-2H5zm4 8a1 1 0 0 1 1-1h1v1a1 1 0 0 1-1 1H9zm-4 0a1 1 0 0 1 1-1h1v1a1 1 0 0 1-1 1H5z"/><path d="M0 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-1v-2a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v2H2a2 2 0 0 1-2-2V7zm2.5 1a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/></svg>
            Cetak Laporan
        </button>
    </div>
</div>
</body>
</html>