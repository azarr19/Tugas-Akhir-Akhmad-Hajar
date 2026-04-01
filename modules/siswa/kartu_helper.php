<?php

/**
 * Utility untuk generate "kartu pelajar" berbentuk PNG yang berisi:
 * - nama siswa
 * - jurusan (kelas)
 * - email
 * - NIS (nim)
 * - QR code (yang di-generate dari nim)
 *
 * Dipakai oleh:
 * - buat_qrcode.php (sekarang: generate kartu + QR)
 * - modules/siswa/kirim_kartu.php (generate kartu dulu jika belum ada, lalu kirim)
 */

function kartu_helper_findTtfFontPath(): ?string
{
  $candidates = [
    '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',
    '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
    '/Library/Fonts/Arial.ttf',
    '/System/Library/Fonts/Supplemental/Arial.ttf',
  ];

  foreach ($candidates as $p) {
    if (file_exists($p)) {
      return $p;
    }
  }
  return null;
}

function kartu_helper_drawText($im, string $text, int $x, int $y, int $size, int $color, string $fontPath): void
{
  // imagettftext mengasumsikan baseline di $y, jadi pakai y sedikit di bawah.
  imagettftext($im, $size, 0, $x, $y, $color, $fontPath, $text);
}

function kartu_helper_wrapTextByChars(string $text, int $maxCharsPerLine): array
{
  $text = trim($text);
  if ($text === '') {
    return [''];
  }
  return preg_split('/\s+/', $text) ?: [$text];
}

function kartu_helper_build_card_filename(string $nim, string $nama): string
{
  // Pertahankan format yang diminta user:
  // "Kartu Pelajar_NIM_Nama Siswa.png"
  // Sanitasi karakter yang tidak valid untuk nama file.
  $nama = trim($nama);
  $nama = preg_replace('/[\\\\\\/\\:\\*\\?\"\\<\\>\\|]+/', '', $nama);
  $nama = preg_replace('/\\s+/', ' ', $nama ?? '');
  if ($nama === null || $nama === '') {
    $nama = 'Tanpa Nama';
  }

  $nimSafe = preg_replace('/[\\\\\\/\\:\\*\\?\"\\<\\>\\|]+/', '', trim($nim));
  if ($nimSafe === null || $nimSafe === '') {
    $nimSafe = 'TanpaNIM';
  }

  return 'Kartu Pelajar_' . $nimSafe . '_' . $nama . '.png';
}

function generate_kartu_pelajar_png(mysqli $db_koneksi, string $nim, ?int $id_kelas_hint = null): array
{
  include_once __DIR__ . '/../../phpqrcode/qrlib.php';

  // Ambil data siswa + kelas
  $sql = "SELECT s.id_siswa, s.id_kelas, s.nim, s.nama_siswa, s.jenis_kelamin, s.email,
                 k.kelas, k.jurusan_kelas
          FROM siswa s
          JOIN kelas k ON k.id_kelas = s.id_kelas
          WHERE s.nim = '$nim' LIMIT 1";
  $res = mysqli_query($db_koneksi, $sql);
  $student = mysqli_fetch_assoc($res);
  if (!$student) {
    throw new RuntimeException("Data siswa tidak ditemukan untuk NIS: {$nim}");
  }

  // Kalau hint id_kelas diberikan, pastikan konsisten (opsional, hanya untuk validasi)
  if ($id_kelas_hint !== null && (int)$student['id_kelas'] !== (int)$id_kelas_hint) {
    // Tidak hard fail, tapi tulis nilai hint agar redirect user konsisten
  }

  $id_kelas = (int)$student['id_kelas'];
  $id_siswa = (int)$student['id_siswa'];
  $nama = (string)($student['nama_siswa'] ?? '');
  $jurusan = (string)($student['jurusan_kelas'] ?? '');
  $email = (string)($student['email'] ?? '');

  // Pastikan folder output ada
  $qrDir = __DIR__ . '/../../img_qrcode/';
  $cardDir = __DIR__ . '/../../img_kartu/';
  if (!file_exists($qrDir)) {
    mkdir($qrDir, 0775, true);
  }
  if (!file_exists($cardDir)) {
    mkdir($cardDir, 0775, true);
  }

  // 1) Generate QR png (nim)
  $qrPath = $qrDir . $nim . '.png';
  // Parameter mengikuti bawaan buat_qrcode.php
  // QRcode::png mengharapkan $outfile = path file lengkap (.png)
  QRCode::png($nim, $qrPath, 'H', 10, 2);

  // 2) Generate kartu PNG dengan GD (tema sekolah Islam)
  $cardFilename = kartu_helper_build_card_filename($nim, $nama);
  $cardPath = $cardDir . $cardFilename;

  // Ukuran kartu
  $w = 1200;
  $h = 750;

  $im = imagecreatetruecolor($w, $h);
  imageantialias($im, true);
  $white = imagecolorallocate($im, 255, 255, 255);
  $black = imagecolorallocate($im, 25, 25, 25);
  $gold = imagecolorallocate($im, 184, 134, 11);
  $greenDark = imagecolorallocate($im, 11, 79, 56);
  $greenMid = imagecolorallocate($im, 22, 120, 83);
  $grayText = imagecolorallocate($im, 90, 90, 90);
  $panel = imagecolorallocate($im, 248, 252, 249);

  // Background gradasi hijau
  for ($yBg = 0; $yBg < $h; $yBg++) {
    $ratio = $yBg / max(1, $h - 1);
    $r = (int)(235 - (25 * $ratio));
    $g = (int)(250 - (30 * $ratio));
    $b = (int)(240 - (18 * $ratio));
    $lineColor = imagecolorallocate($im, $r, $g, $b);
    imageline($im, 0, $yBg, $w, $yBg, $lineColor);
  }

  // Border luar-dalam
  imagerectangle($im, 16, 16, $w - 16, $h - 16, $greenDark);
  imagerectangle($im, 26, 26, $w - 26, $h - 26, $gold);

  // Header banner
  imagefilledrectangle($im, 35, 35, $w - 35, 165, $greenDark);
  imagefilledrectangle($im, 35, 165, $w - 35, 182, $gold);

  // Ornamen geometris sederhana
  for ($i = 0; $i < 8; $i++) {
    $cx = 75 + ($i * 135);
    imagepolygon(
      $im,
      [$cx, 95, $cx + 20, 115, $cx, 135, $cx - 20, 115],
      4,
      $greenMid
    );
  }

  // Judul
  $fontPath = kartu_helper_findTtfFontPath();
  $title = 'KARTU PELAJAR';
  $subtitle = 'SMA ISLAM JABAL RAHMAH';
  if ($fontPath) {
    kartu_helper_drawText($im, $title, 50, 105, 40, $white, $fontPath);
    kartu_helper_drawText($im, $subtitle, 50, 145, 22, $gold, $fontPath);
  } else {
    imagestring($im, 5, 50, 75, $title, $white);
    imagestring($im, 4, 50, 120, $subtitle, $gold);
  }

  // Panel informasi siswa
  imagefilledrectangle($im, 45, 210, 790, 665, $panel);
  imagerectangle($im, 45, 210, 790, 665, $greenMid);

  $lines = [
    'Nama Siswa: ' . $nama,
    'Jurusan: ' . $student['kelas'] . ' - ' . $jurusan,
    'Email: ' . ($email !== '' ? $email : '-'),
    'NIS: ' . $nim,
  ];

  $y = 290;
  foreach ($lines as $line) {
    if ($fontPath) {
      kartu_helper_drawText($im, $line, 75, $y, 28, $black, $fontPath);
    } else {
      imagestring($im, 4, 75, $y - 18, $line, $black);
    }
    $y += 86;
  }

  if ($fontPath) {
    kartu_helper_drawText($im, 'Disiplin, Berilmu, Berakhlak Mulia', 65, 625, 18, $grayText, $fontPath);
  } else {
    imagestring($im, 2, 65, 606, 'Disiplin, Berilmu, Berakhlak Mulia', $grayText);
  }

  // Logo sekolah (opsional, kalau file ada)
  $logoPath = __DIR__ . '/../../assets/img/logo-sma-jabal-rahmah.jpeg';
  if (file_exists($logoPath)) {
    $logoIm = @imagecreatefromjpeg($logoPath);
    if ($logoIm) {
      $logoW = 120;
      $logoH = 120;
      imagecopyresampled($im, $logoIm, 1030, 45, 0, 0, $logoW, $logoH, imagesx($logoIm), imagesy($logoIm));
      imagedestroy($logoIm);
    }
  }

  // 3) Panel QR di sisi kanan
  imagefilledrectangle($im, 830, 210, 1155, 665, $white);
  imagerectangle($im, 830, 210, 1155, 665, $greenMid);

  if ($fontPath) {
    kartu_helper_drawText($im, 'SCAN QR', 925, 260, 22, $greenDark, $fontPath);
  } else {
    imagestring($im, 5, 935, 235, 'SCAN QR', $greenDark);
  }

  $qrIm = @imagecreatefrompng($qrPath);
  if ($qrIm) {
    $qrBoxX = 865;
    $qrBoxY = 285;
    $qrBoxW = 255;
    $qrBoxH = 255;
    imagefilledrectangle($im, $qrBoxX, $qrBoxY, $qrBoxX + $qrBoxW, $qrBoxY + $qrBoxH, $white);
    imagerectangle($im, $qrBoxX, $qrBoxY, $qrBoxX + $qrBoxW, $qrBoxY + $qrBoxH, $gold);
    imagecopyresampled(
      $im,
      $qrIm,
      $qrBoxX + 8,
      $qrBoxY + 8,
      0,
      0,
      $qrBoxW - 16,
      $qrBoxH - 16,
      imagesx($qrIm),
      imagesy($qrIm)
    );
    imagedestroy($qrIm);
  }

  if ($fontPath) {
    kartu_helper_drawText($im, 'Tunjukkan kartu ini saat absensi', 860, 595, 16, $grayText, $fontPath);
    kartu_helper_drawText($im, 'Valid selama menjadi siswa aktif', 870, 625, 15, $grayText, $fontPath);
  } else {
    imagestring($im, 2, 860, 580, 'Tunjukkan kartu ini saat absensi', $grayText);
    imagestring($im, 2, 870, 605, 'Valid selama menjadi siswa aktif', $grayText);
  }

  imagepng($im, $cardPath);
  imagedestroy($im);

  // Simpan path & waktu generate ke DB
  $cardRelPath = 'img_kartu/' . $cardFilename;
  $now = date('Y-m-d H:i:s');
  mysqli_query(
    $db_koneksi,
    "UPDATE siswa SET card_file='" . mysqli_real_escape_string($db_koneksi, $cardRelPath) . "',
                       card_generated_at='$now'
     WHERE nim='$nim'"
  );

  return [
    'id_kelas' => $id_kelas,
    'id_siswa' => $id_siswa,
    'nim' => $nim,
    'card_path' => $cardPath,
    'card_rel_path' => $cardRelPath,
    'email' => $email,
  ];
}

