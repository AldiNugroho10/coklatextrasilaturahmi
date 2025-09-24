<?php
require_once __DIR__ . '/../../config.php';

session_start();

// Cek apakah pengguna sudah login
if (!isset($_SESSION['ssUser'])) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit;
}

// Ambil data riwayat pembelian pengguna dari database
$user_id = $_SESSION['id'];

// Pastikan query hanya mengambil data transaksi milik pengguna yang sedang login
$query = "
    SELECT t.jenis_tiket, t.harga_tiket, SUM(tr.jumlah_tiket) AS total_tiket, tr.tanggal_transaksi, tr.status
    FROM tbl_transaksi tr
    JOIN tbl_tiket t ON tr.id_tiket = t.id_tiket
    JOIN tbl_user u ON tr.id_user = u.id
    WHERE tr.id_user = ?
    GROUP BY t.jenis_tiket, tr.tanggal_transaksi, t.harga_tiket, tr.status
    ORDER BY tr.tanggal_transaksi DESC
";

$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $user_id); // Pastikan id_user yang dibaca adalah ID pengguna yang sedang login
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pembelian Tiket</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa; /* Mengubah latar belakang menjadi abu-abu muda */
            color: #495057; /* Mengubah warna teks menjadi lebih gelap */
            font-family: 'Roboto', sans-serif;
        }

        .container {
            margin-top: 30px;
            background-color: #fff; /* Background putih untuk konten utama */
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
            background-color: #007bff; /* Warna biru untuk tombol */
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
            background-color: #0056b3; /* Efek hover pada tombol */
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        th, td {
            text-align: center;
            padding: 12px;
        }

        th {
            background-color: #007bff; /* Latar belakang header berwarna biru */
            color: #fff;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f1f1f1; /* Latar belakang baris genap */
        }

        tr:nth-child(odd) {
            background-color: #fff; /* Latar belakang baris ganjil */
        }

        table, th, td {
            border: 1px solid #ddd; /* Border yang lebih terang */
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
<div class="container">
    <h2>Riwayat Pembelian Tiket</h2>

    <!-- Tombol Kembali -->
    <a href="../../index.php" class="btn btn-secondary mb-3">Kembali</a>

    <!-- Tabel Riwayat Pembelian -->
    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
            <thead class="table-dark text-center">
                    <tr>
                        <th>Tanggal Pembelian</th>
                        <th>Nama Tiket</th>
                        <th>Jumlah Tiket</th>
                        <th>Harga Tiket</th>
                        <th>Total Pembayaran</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= date('l, d F Y', strtotime($row['tanggal_transaksi'])) ?></td>
                        <td><?= htmlspecialchars($row['jenis_tiket']) ?></td>
                        <td><?= htmlspecialchars($row['total_tiket']) ?></td>
                        <td>Rp <?= number_format($row['harga_tiket'], 2, ',', '.') ?></td>
                        <td>Rp <?= number_format($row['total_tiket'] * $row['harga_tiket'], 2, ',', '.') ?></td>
                        <td><?= htmlspecialchars($row['status']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Bootstrap JS and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
</body>
</html>
