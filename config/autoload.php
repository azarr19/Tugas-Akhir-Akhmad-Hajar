<?php
// Mulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// load composer autoload
require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Definisikan BASE_URL
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
define('BASE_URL', $protocol . $_SERVER['HTTP_HOST'] . '/');

// Include semua file di folder includes otomatis
// foreach (glob(__DIR__ . '/../includes/*.php') as $file) {
//     require_once $file;
// }

// autoload config
require_once __DIR__ . '/../config/database.php';

// Jika nanti ada folder class, misal "classes/", kita bisa autoload class
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/../classes/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});