<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

session_start();

// Cek apakah pengguna sudah login
if (!isset($_SESSION['ssUser'])) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit;
}

// Ambil data riwayat pembelian pengguna dari database
$user_id = $_SESSION['id'];

$query = "
    SELECT t.jenis_tiket, t.harga_tiket, tr.jumlah_tiket, tr.tanggal_transaksi, tr.id_transaksi, u.username
    FROM tbl_transaksi tr
    JOIN tbl_tiket t ON tr.id_tiket = t.id_tiket
    JOIN tbl_user u ON tr.id_user = u.id
    WHERE tr.id_user = ? ORDER BY tr.tanggal_transaksi DESC
";

$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Cek jika ada parameter untuk mendownload QR Code
if (isset($_GET['id_transaksi'])) {
    $id_transaksi = intval($_GET['id_transaksi']);

    $query = "
        SELECT tr.id_transaksi, t.jenis_tiket, tr.jumlah_tiket, u.username
        FROM tbl_transaksi tr
        JOIN tbl_tiket t ON tr.id_tiket = t.id_tiket
        JOIN tbl_user u ON tr.id_user = u.id
        WHERE tr.id_transaksi = ?
    ";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id_transaksi);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row) {
        $qrCode = new QrCode('Transaksi ID: ' . $row['id_transaksi'] . ', Tiket: ' . $row['jenis_tiket'] . ', Jumlah: ' . $row['jumlah_tiket'] . ', Nama: ' . $row['username']);
        $qrCode->getSize(150);
        $qrCode->getMargin(10);

        $writer = new PngWriter();
        $qrCodeImage = $writer->write($qrCode);

        header('Content-Type: image/png');
        header('Content-Disposition: attachment; filename="qrcode_' . $id_transaksi . '.png"');
        echo $qrCodeImage->getString();
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tiket Saya</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <style>
  .qr-code img {
    width: 80px;
    height: 80px;
  }

  body {
    background-color: #f8f9fa;
    color: #495057;
    font-family: 'Roboto', sans-serif;
  }

  .container {
    margin-top: 30px;
    background-color: #fff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  }

  h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #343a40;
  }

  .btn-back {
    background-color: #007bff;
    color: #fff;
    border: none;
    padding: 10px 20px;
    margin-bottom: 20px;
    display: block;
    width: 100%;
    text-align: center;
    border-radius: 5px;
    text-decoration: none;
    transition: background-color 0.3s;
  }

  .btn-back:hover {
    background-color: #0056b3;
  }

  table {
    width: 100%;
    margin-top: 20px;
    border-collapse: collapse;
  }

  th,
  td {
    text-align: center;
    padding: 12px;
  }

  th {
    background-color: #007bff;
    color: #fff;
    font-weight: bold;
  }

  tr:nth-child(even) {
    background-color: #f1f1f1;
  }

  tr:nth-child(odd) {
    background-color: #fff;
  }

  table,
  th,
  td {
    border: 1px solid #ddd;
  }

  .table-container {
    overflow-x: auto;
  }

  .table-responsive {
    margin-top: 20px;
  }
  </style>
</head>

<body>
  <div class="container mt-5">
    <h2 class="text-center mb-4">Tiket Saya</h2>

    <!-- Tombol Kembali -->
    <a href="../../index.php" class="btn btn-secondary mb-3">Kembali</a>

    <!-- Responsive Table dengan Scroll Horizontal -->
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark text-center">
          <tr>
            <th>No</th>
            <th>Username</th>
            <th>Tanggal Pembelian</th>
            <th>Nama Tiket</th>
            <th>Jumlah Tiket</th>
            <th>Harga Tiket</th>
            <th>QR Code</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $no = 1; 
          while ($row = $result->fetch_assoc()): ?>
          <tr class="text-center">
            <td><?= $no ?></td>
            <?php $no++; ?>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td><?= date('d F Y H:i:s', strtotime($row['tanggal_transaksi'])) ?></td>
            <td><?= htmlspecialchars($row['jenis_tiket']) ?></td>
            <td><?= htmlspecialchars($row['jumlah_tiket']) ?></td>
            <td>Rp <?= number_format($row['jumlah_tiket'] * $row['harga_tiket'], 2, ',', '.') ?></td>
            <td class="qr-code">
              <img src="data:image/png;base64,<?= base64_encode((new PngWriter())->write(new QrCode('Transaksi ID: ' . $row['id_transaksi']))->getString()) ?>" alt="QR Code">
              <br>
              <a href="?id_transaksi=<?= $row['id_transaksi'] ?>" class="btn btn-sm btn-primary">Download QR</a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>

</html>
