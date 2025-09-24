<?php 



//buat koneksi
$koneksi = mysqli_connect("localhost", "root", "", "belajar");
$host = "localhost";
$user = "root";
$dbpass = "";
$dbname = "belajar";


// if ($koneksi) {
//   # code...
//   echo "koneksi berhasil";
// } else {
//   # code...
//   echo "koneksi gagal";
// }
// config.php

require_once 'vendor/autoload.php'; // Pastikan path ini sesuai

\Midtrans\Config::$serverKey = 'SB-Mid-server-H6dMbzIsGOfzuViYdcpf_4Hl'; // Ganti dengan Server Key Midtrans Anda
\Midtrans\Config::$clientKey = 'SB-Mid-client-PTjtok4sADvLSBet'; // Ganti dengan Client Key Midtrans Anda
\Midtrans\Config::$isProduction = false; // Set ke true untuk mode produksi
\Midtrans\Config::$isSanitized = true;
\Midtrans\Config::$is3ds = true;

// url induk
define('BASE_URL',  'http://localhost/coklatextrasilaturahmi/');
