<?php
session_start();
if ($_SESSION['role'] != "user") {
  header("Location: ./auth/login.php"); 
  exit;
}
// Include your database connection
include('../config.php');

// Get the ticket ID from the URL
$id_tiket = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Query to get the ticket details
$sql = "SELECT id_tiket, stok_tiket, jenis_tiket, tanggal_acara, waktu_acara, deskripsi, harga_tiket 
        FROM tbl_tiket WHERE id_tiket = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $id_tiket);
$stmt->execute();
$result = $stmt->get_result();

// Fetch the ticket details
$ticket = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Tiket</title>
  <style>
    body {
      margin: 0;
      font-family: 'Courier New', Courier, monospace;
      background-color: #ffffff;
      color: #000;
    }
    .ticket-container {
      max-width: 400px;
      margin: 20px auto;
      padding: 20px;
      background: #fff;
      border: 1px solid #000;
      border-radius: 5px;
      position: relative;
      box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
    }
    .ticket-header {
      text-align: center;
      padding: 10px 0;
      border-bottom: 1px dashed #000;
      margin-bottom: 20px;
    }
    .ticket-header h3 {
      margin: 0;
      font-size: 20px;
      text-transform: uppercase;
    }
    .ticket-details p {
      margin: 10px 0;
      font-size: 14px;
      line-height: 1.4;
    }
    .ticket-details strong {
      display: inline-block;
      width: 120px;
    }
    .ticket-price {
      font-size: 16px;
      font-weight: bold;
      margin: 20px 0;
      text-align: center;
    }
    .actions {
      text-align: center;
      margin-top: 20px;
    }
    .actions a, .actions button {
      background-color: #000;
      color: #fff;
      padding: 8px 16px;
      border: none;
      border-radius: 3px;
      text-decoration: none;
      font-size: 14px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    .actions a:hover, .actions button:hover {
      background-color: #333;
    }
    .ticket-footer {
      text-align: center;
      margin-top: 20px;
      font-size: 12px;
      border-top: 1px dashed #000;
      padding-top: 10px;
    }
  </style>
</head>
<body>
  <div class="ticket-container">
    <?php if ($ticket): ?>
      <div class="ticket-header">
        <h3><?php echo htmlspecialchars($ticket['jenis_tiket']); ?></h3>
      </div>
      <div class="ticket-details">
        <p><strong>Deskripsi:</strong> <?php echo htmlspecialchars($ticket['deskripsi']); ?></p>
        <p><strong>Tanggal Acara:</strong> <?php echo date('d F Y', strtotime($ticket['tanggal_acara'])); ?></p>
        <p><strong>Waktu Acara:</strong> <?php echo htmlspecialchars($ticket['waktu_acara']); ?></p>
        <p><strong>Harga:</strong> Rp. <?php echo number_format($ticket['harga_tiket'], 0, ',', '.'); ?></p>
        <p><strong>Stok Tersedia:</strong> <?php echo $ticket['stok_tiket']; ?> Tiket</p>
      </div>
      <form action="add-to-cart.php" method="POST" class="actions">
        <input type="hidden" name="id_tiket" value="<?php echo $ticket['id_tiket']; ?>">
        <label for="quantity" style="display: block; margin-bottom: 10px;">Jumlah Tiket:</label>
        <input type="number" name="quantity" id="quantity" min="1" max="<?php echo $ticket['stok_tiket']; ?>" required 
               style="padding: 8px; width: calc(100% - 20px); margin-bottom: 20px; border: 1px solid #000; border-radius: 3px;">
        <button type="submit">Tambahkan ke Keranjang</button>
      </form>
      <div class="actions">
        <a href="../index.php">Kembali</a>
      </div>
    <?php else: ?>
      <p style="text-align: center; font-size: 14px; color: #000;">Tiket tidak ditemukan.</p>
      <div class="actions">
        <a href="../index.php">Kembali</a>
      </div>
    <?php endif; ?>
    <div class="ticket-footer">
      <p>Terima kasih atas pembelian Anda!</p>
    </div>
  </div>
</body>
</html>
