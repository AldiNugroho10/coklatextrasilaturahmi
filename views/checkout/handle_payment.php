<?php
session_start();
if ($_SESSION['role'] != "user") {
    header("Location: ./auth/login.php"); 
    exit;
  }
require_once '../../config.php';
require_once '../../models/Cart.php';
require_once '../../models/Transaction.php';
require_once '../../controllers/CheckoutController.php';

// Aktifkan error debugging
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

// Initialize objects
$cart = new Cart();
$cart->loadCart();

// Periksa koneksi database
if ($koneksi->connect_error) {
    error_log("Koneksi database gagal: " . $koneksi->connect_error);
    die("Koneksi database gagal.");
}

// Initialize controller
$checkoutController = new CheckoutController($koneksi);

// Ambil detail transaksi dari POST request
$order_id = $_POST['order_id'] ?? null;
$gross_amount = $_POST['gross_amount'] ?? null;

// Validasi data POST
if (empty($order_id) || empty($gross_amount)) {
    error_log("Data POST tidak lengkap: order_id=" . ($order_id ?? 'null') . ", gross_amount=" . ($gross_amount ?? 'null'));
    die("Data POST tidak lengkap.");
}

// Debug data transaksi
error_log("Proses transaksi dengan order_id: $order_id, gross_amount: $gross_amount");

// Buat array detail transaksi
$transaction_details = [
    'order_id' => $order_id,
    'gross_amount' => $gross_amount,
];

// Proses pembayaran melalui controller
$payment_success = $checkoutController->handlePayment($transaction_details);

// Berikan respon berdasarkan hasil proses
if ($payment_success) {
    error_log("Transaksi berhasil disimpan.");
    echo "Pembayaran berhasil dan transaksi telah disimpan!";
} else {
    error_log("Transaksi gagal disimpan.");
    echo "Keranjang Anda masih kosong.";
}
