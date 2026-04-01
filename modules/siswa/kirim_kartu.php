<?php
require_once __DIR__ . '/../../config/autoload.php';
require_once __DIR__ . '/kartu_helper.php';

if (!isset($_SESSION['user'])) {
  header('Location: ../auth/login-form.php');
  exit;
}

$id_siswa = isset($_GET['id_siswa']) ? (int)$_GET['id_siswa'] : 0;
if ($id_siswa <= 0) {
  header('Location: list.php');
  exit;
}

function kirim_kartu_mail_with_attachment(string $toEmail, string $toName, string $subject, string $body, string $attachmentPath): bool
{
  if (!file_exists($attachmentPath)) {
    throw new RuntimeException("File attachment tidak ditemukan: {$attachmentPath}");
  }

  $fromEmail = $_ENV['MAIL_FROM_EMAIL'] ?? getenv('MAIL_FROM_EMAIL') ?: 'noreply@example.com';
  $fromName = $_ENV['MAIL_FROM_NAME'] ?? getenv('MAIL_FROM_NAME') ?: 'Admin';

  $filename = basename($attachmentPath);
  $fileData = file_get_contents($attachmentPath);
  if ($fileData === false) {
    throw new RuntimeException("Gagal membaca file attachment: {$attachmentPath}");
  }

  $boundary = '=_Part_' . md5(uniqid((string)time(), true));
  $headers = [];
  $headers[] = 'From: ' . $fromName . ' <' . $fromEmail . '>';
  $headers[] = 'MIME-Version: 1.0';
  $headers[] = 'Content-Type: multipart/mixed; boundary="' . $boundary . '"';

  // Bagian isi email
  $message = '';
  $message .= '--' . $boundary . "\r\n";
  $message .= 'Content-Type: text/plain; charset="utf-8"' . "\r\n";
  $message .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
  $message .= $body . "\r\n\r\n";

  // Attachment kartu (PNG)
  $encoded = chunk_split(base64_encode($fileData));
  $message .= '--' . $boundary . "\r\n";
  $message .= 'Content-Type: image/png; name="' . $filename . '"' . "\r\n";
  $message .= "Content-Transfer-Encoding: base64\r\n";
  $message .= 'Content-Disposition: attachment; filename="' . $filename . '"' . "\r\n\r\n";
  $message .= $encoded . "\r\n";

  $message .= '--' . $boundary . '--';

  // Tambahkan nama penerima ke body (opsional)
  $ok = mail($toEmail, $subject, $message, implode("\r\n", $headers));
  return $ok;
}

function smtp_expect_code($socket, array $okCodes): array
{
  $response = '';
  while (!feof($socket)) {
    $line = fgets($socket, 515);
    if ($line === false) {
      break;
    }
    $response .= $line;
    // SMTP final line format: "250 <text>" (spasi di char ke-4)
    if (strlen($line) >= 4 && $line[3] === ' ') {
      break;
    }
  }

  $code = (int)substr($response, 0, 3);
  if (!in_array($code, $okCodes, true)) {
    throw new RuntimeException("SMTP error ($code): " . trim($response));
  }
  return [$code, trim($response)];
}

function smtp_cmd($socket, string $cmd, array $okCodes): void
{
  fwrite($socket, $cmd . "\r\n");
  smtp_expect_code($socket, $okCodes);
}

function kirim_kartu_smtp_with_attachment(
  string $host,
  int $port,
  string $username,
  string $password,
  string $encryption,
  string $fromEmail,
  string $fromName,
  string $toEmail,
  string $subject,
  string $body,
  string $attachmentPath
): bool {
  if (!file_exists($attachmentPath)) {
    throw new RuntimeException("File attachment tidak ditemukan: {$attachmentPath}");
  }

  $remote = ($encryption === 'ssl' ? 'ssl://' : '') . $host . ':' . $port;
  $socket = @stream_socket_client($remote, $errno, $errstr, 20, STREAM_CLIENT_CONNECT);
  if (!$socket) {
    throw new RuntimeException("Gagal konek SMTP: {$errstr} ({$errno})");
  }
  stream_set_timeout($socket, 20);

  smtp_expect_code($socket, [220]);
  smtp_cmd($socket, 'EHLO localhost', [250]);

  if ($encryption === 'tls') {
    smtp_cmd($socket, 'STARTTLS', [220]);
    if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
      throw new RuntimeException('Gagal mengaktifkan TLS SMTP');
    }
    smtp_cmd($socket, 'EHLO localhost', [250]);
  }

  smtp_cmd($socket, 'AUTH LOGIN', [334]);
  smtp_cmd($socket, base64_encode($username), [334]);
  smtp_cmd($socket, base64_encode($password), [235]);

  smtp_cmd($socket, 'MAIL FROM:<' . $fromEmail . '>', [250]);
  smtp_cmd($socket, 'RCPT TO:<' . $toEmail . '>', [250, 251]);
  smtp_cmd($socket, 'DATA', [354]);

  $filename = basename($attachmentPath);
  $fileData = file_get_contents($attachmentPath);
  if ($fileData === false) {
    throw new RuntimeException("Gagal membaca file attachment: {$attachmentPath}");
  }
  $boundary = '=_Part_' . md5(uniqid((string)time(), true));

  $headers = '';
  $headers .= 'From: ' . $fromName . ' <' . $fromEmail . ">\r\n";
  $headers .= 'To: <' . $toEmail . ">\r\n";
  $headers .= 'Subject: ' . $subject . "\r\n";
  $headers .= "MIME-Version: 1.0\r\n";
  $headers .= 'Content-Type: multipart/mixed; boundary="' . $boundary . '"' . "\r\n\r\n";

  $message = '';
  $message .= '--' . $boundary . "\r\n";
  $message .= 'Content-Type: text/plain; charset="utf-8"' . "\r\n";
  $message .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
  $message .= $body . "\r\n\r\n";
  $message .= '--' . $boundary . "\r\n";
  $message .= 'Content-Type: image/png; name="' . $filename . '"' . "\r\n";
  $message .= "Content-Transfer-Encoding: base64\r\n";
  $message .= 'Content-Disposition: attachment; filename="' . $filename . '"' . "\r\n\r\n";
  $message .= chunk_split(base64_encode($fileData)) . "\r\n";
  $message .= '--' . $boundary . "--\r\n";

  fwrite($socket, $headers . $message . "\r\n.\r\n");
  smtp_expect_code($socket, [250]);
  smtp_cmd($socket, 'QUIT', [221]);
  fclose($socket);
  return true;
}

// Ambil data siswa
$sql = "SELECT s.id_siswa, s.id_kelas, s.nim, s.nama_siswa, s.email,
               k.kelas, k.jurusan_kelas
        FROM siswa s
        JOIN kelas k ON k.id_kelas = s.id_kelas
        WHERE s.id_siswa = '$id_siswa' LIMIT 1";
$res = mysqli_query($db_koneksi, $sql);
$student = mysqli_fetch_assoc($res);

if (!$student) {
  header('Location: list.php');
  exit;
}

$id_kelas = (int)$student['id_kelas'];
$nim = (string)$student['nim'];
$nama = (string)($student['nama_siswa'] ?? '');
$email = trim((string)($student['email'] ?? ''));
$jurusan = (string)($student['jurusan_kelas'] ?? '');

if ($email === '') {
  echo "<script>alert('Email siswa belum diisi. Silakan edit data siswa terlebih dahulu.');document.location.href='list.php?id_kelas={$id_kelas}';</script>";
  exit;
}

$cardFilename = kartu_helper_build_card_filename($nim, $nama);
$cardPath = __DIR__ . '/../../img_kartu/' . $cardFilename;

try {
  if (!file_exists($cardPath)) {
    generate_kartu_pelajar_png($db_koneksi, $nim, $id_kelas);
  }

  $subject = 'Kartu Pelajar - ' . $nama;
  $body = "Halo {$nama},\n\n".
    "Berikut kartu pelajar kamu.\n".
    "Jurusan: {$jurusan}\n".
    "NIS/NIM: {$nim}\n\n".
    "Terima kasih.";

  $smtpHost = trim((string)($_ENV['SMTP_HOST'] ?? getenv('SMTP_HOST') ?: ''));
  $smtpPort = (int)($_ENV['SMTP_PORT'] ?? getenv('SMTP_PORT') ?: 0);
  $smtpUser = trim((string)($_ENV['SMTP_USERNAME'] ?? getenv('SMTP_USERNAME') ?: ''));
  $smtpPass = trim((string)($_ENV['SMTP_PASSWORD'] ?? getenv('SMTP_PASSWORD') ?: ''));
  $smtpEnc = strtolower(trim((string)($_ENV['SMTP_ENCRYPTION'] ?? getenv('SMTP_ENCRYPTION') ?: '')));
  $smtpFromEmail = trim((string)($_ENV['SMTP_FROM_EMAIL'] ?? getenv('SMTP_FROM_EMAIL') ?: ($_ENV['MAIL_FROM_EMAIL'] ?? 'noreply@example.com')));
  $smtpFromName = trim((string)($_ENV['SMTP_FROM_NAME'] ?? getenv('SMTP_FROM_NAME') ?: ($_ENV['MAIL_FROM_NAME'] ?? 'Admin')));

  $sent = false;
  $transport = 'mail';
  if ($smtpHost !== '' && $smtpPort > 0 && $smtpUser !== '' && $smtpPass !== '') {
    if (!in_array($smtpEnc, ['ssl', 'tls', ''], true)) {
      $smtpEnc = '';
    }
    $transport = 'smtp';
    $sent = kirim_kartu_smtp_with_attachment(
      $smtpHost,
      $smtpPort,
      $smtpUser,
      $smtpPass,
      $smtpEnc,
      $smtpFromEmail,
      $smtpFromName,
      $email,
      $subject,
      $body,
      $cardPath
    );
  } else {
    $sent = kirim_kartu_mail_with_attachment($email, $nama, $subject, $body, $cardPath);
  }

  if ($sent) {
    $now = date('Y-m-d H:i:s');
    mysqli_query($db_koneksi, "UPDATE siswa SET card_sent_at='$now' WHERE id_siswa='$id_siswa'");
    if ($transport === 'smtp') {
      echo "<script>alert('Kartu berhasil dikirim ke {$email} via SMTP.');document.location.href='list.php?id_kelas={$id_kelas}';</script>";
    } else {
      echo "<script>alert('Email diserahkan ke mail() lokal. Bisa saja tidak masuk inbox. Set SMTP_* di .env agar pengiriman lebih pasti.');document.location.href='list.php?id_kelas={$id_kelas}';</script>";
    }
  } else {
    echo "<script>alert('Pengiriman email gagal. Pastikan konfigurasi mail server PHP sudah benar.');document.location.href='list.php?id_kelas={$id_kelas}';</script>";
  }
} catch (Throwable $e) {
  $msg = addslashes($e->getMessage());
  echo "<script>alert('Gagal mengirim kartu: {$msg}');document.location.href='list.php?id_kelas={$id_kelas}';</script>";
}

