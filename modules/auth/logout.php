<?php
session_start();
session_destroy();

require_once '../../config/autoload.php';

$locationPath = BASE_URL . 'index.php';
header("Location: $locationPath");
exit;