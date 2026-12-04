<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Memeriksa apakah aplikasi sedang dalam mode maintenance.
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Memuat paket yang dipasang melalui Composer.
require __DIR__.'/../vendor/autoload.php';

// Menjalankan Laravel dan memproses permintaan halaman.
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());