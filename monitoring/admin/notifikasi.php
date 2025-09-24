<?php
// Sambungkan ke database
include_once('includes/db.php'); 
session_start();

// Inisialisasi jumlah transaksi terakhir jika belum ada
if (!isset($_SESSION['lastTransactionCount'])) {
    $_SESSION['lastTransactionCount'] = 0;
}

// Ambil jumlah total transaksi dari database
$query = "SELECT COUNT(*) as total FROM tbl_transaksi";
$result = mysqli_query($koneksi, $query);

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $currentCount = $row['total'];

    // Hitung jumlah transaksi baru
    $newTransactions = $currentCount - $_SESSION['lastTransactionCount'];

    // Update jumlah transaksi terakhir jika ada transaksi baru
    if ($newTransactions > 0) {
        $_SESSION['lastTransactionCount'] += $newTransactions;
    }

    // Kembalikan jumlah transaksi baru
    echo $newTransactions;
} else {
    // Jika query gagal, kembalikan 0
    echo 0;
}

// Tutup koneksi
mysqli_close($koneksi);
?>
