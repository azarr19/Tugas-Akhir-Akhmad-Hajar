<?php
// Mulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load composer autoload
require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;

// Load .env dari root project jika file-nya ada.
// Pada Docker, env biasanya di-inject dari compose sehingga file .env bisa tidak tersedia di container.
$envPath = __DIR__ . '/../.env';
if (file_exists($envPath)) {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/..');
    $dotenv->safeLoad();
}

// Definisikan BASE_URL
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
define('BASE_URL', $protocol . $_SERVER['HTTP_HOST'] . '/');


// autoload config
require_once __DIR__ . '/../config/database.php';

// Jika nanti ada folder class, misal "classes/", kita bisa autoload class
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/../classes/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});