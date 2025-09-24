<?php
if (isset($_SESSION['sslogin'])) {
    header("Location: ./../../auth/logout.php");
    exit;
}
session_start(); // Pastikan session dimulai
// Include autoloader PhpSpreadsheet
require 'vendor/autoload.php';
// Koneksi ke database
include('includes/db.php');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Query untuk mengambil data transaksi dengan nama user dan nama tiket
$sql = "
   SELECT 
    t.id_transaksi, 
    u.username AS nama_user, 
    tk.jenis_tiket AS nama_tiket, 
    t.jumlah_tiket, 
    t.tanggal_transaksi, 
    t.status, 
    t.total_harga, 
    t.order_id
FROM tbl_transaksi t
JOIN tbl_user u ON t.id_user = u.id  -- Hubungkan id_user di tbl_transaksi dengan id di tbl_user
JOIN tbl_tiket tk ON t.id_tiket = tk.id_tiket;  -- Hubungkan id_tiket di tbl_transaksi dengan id_tiket di tbl_tiket

";
$result = $conn->query($sql);

// Buat spreadsheet baru
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set header untuk file Excel
$sheet->setCellValue('A1', 'ID Transaksi');
$sheet->setCellValue('B1', 'Nama User');
$sheet->setCellValue('C1', 'Nama Tiket');
$sheet->setCellValue('D1', 'Jumlah Tiket');
$sheet->setCellValue('E1', 'Tanggal Transaksi');
$sheet->setCellValue('F1', 'Status');
$sheet->setCellValue('G1', 'Total Harga');
$sheet->setCellValue('H1', 'Order ID');

// Masukkan data ke Excel
$row = 2; // Mulai dari baris kedua
if ($result->num_rows > 0) {
    while ($data = $result->fetch_assoc()) {
        $sheet->setCellValue('A' . $row, $data['id_transaksi']);
        $sheet->setCellValue('B' . $row, $data['nama_user']);
        $sheet->setCellValue('C' . $row, $data['nama_tiket']);
        $sheet->setCellValue('D' . $row, $data['jumlah_tiket']);
        $sheet->setCellValue('E' . $row, $data['tanggal_transaksi']);
        $sheet->setCellValue('F' . $row, $data['status']);
        $sheet->setCellValue('G' . $row, $data['total_harga']);
        $sheet->setCellValue('H' . $row, $data['order_id']);
        $row++;
    }
}

// Atur nama file dan format
$writer = new Xlsx($spreadsheet);
$fileName = 'laporan_transaksi.xlsx';

// Kirim header untuk mendownload file Excel
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $fileName . '"');
header('Cache-Control: max-age=0');

// Simpan dan unduh file
$writer->save('php://output');

// Tutup koneksi database
$conn->close();
exit;
?>
