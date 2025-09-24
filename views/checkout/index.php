<?php
session_start();
if ($_SESSION['role'] != "user") {
  header("Location: ./auth/login.php"); 
  exit;
}
require_once '../../config.php'; 
require_once '../../vendor/autoload.php';
require_once '../../models/Cart.php';
require_once '../../models/MidtransPayment.php';
require_once '../../models/Transaction.php';
require_once '../../controllers/CheckoutController.php';

// Inisialisasi objek
$cart = new Cart();
$cart->loadCart();

// Inisialisasi controller checkout
$checkoutController = new CheckoutController($koneksi); 

// Mendapatkan detail transaksi dari controller
$transaction_details = $checkoutController->processCheckout($cart); 

// Jika ada error dalam mempersiapkan transaksi
if (!$transaction_details) {
  echo "<div style='font-family: Arial, sans-serif; color: #333; background-color: #fff; padding: 20px; text-align: center; border-radius: 5px;'>
            <h2>Keranjang Anda kosong!</h2>
            <form action='../../index.php'>
                <button type='submit' style='padding: 10px 20px; background-color: #333; color: white; border: none; cursor: pointer; border-radius: 5px;'>Kembali ke Beranda</button>
            </form>
            <form action='../profil/tiket.php'>
                <button type='submit' style='padding: 10px 20px; background-color: #333; color: white; border: none; cursor: pointer; border-radius: 5px;'>Lihat Tiket</button>
            </form>
          </div>";
    exit;
}

// Jika Snap Token berhasil didapatkan
$_SESSION['snap_token'] = $transaction_details;  
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../../views/css/styles.css">
  <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="SB-Mid-client-PTjtok4sADvLSBet"></script>
  <title>Keranjang Belanja</title>
</head>

<body>
<div class="container">
  <h3>Keranjang Belanja</h3>
  <table>
    <thead>
      <tr>
        <th>Jenis Tiket</th>
        <th>Jumlah</th>
        <th>Harga</th>
        <th>Total</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($cart->getItems() as $item) { ?>
        <tr>
          <td><?php echo htmlspecialchars($item['jenis_tiket']); ?></td>
          <td style="text-align: center;"><?php echo $item['quantity']; ?></td>
          <td style="text-align: right;">Rp. <?php echo number_format($item['harga_tiket'], 0, ',', '.'); ?></td>
          <td style="text-align: right;">Rp.
            <?php echo number_format($item['quantity'] * $item['harga_tiket'], 0, ',', '.'); ?></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>

  <p class="total">Total Pembelian: Rp. <?php echo number_format($cart->getTotalPrice(), 0, ',', '.'); ?></p>

  <!-- Tombol Bayar yang akan memanggil fungsi Midtrans -->
  <div class="buttons">
    <a href="../../index.php">Kembali</a>
  <button onclick="payMidtrans()">Bayar Sekarang</button>
  </div>
</div>

  <script type="text/javascript">
  function payMidtrans() {
    var snapToken = '<?php echo $_SESSION['snap_token'] ?? ''; ?>'; 
    if (snapToken) {
      snap.pay(snapToken, {
        onSuccess: function(result) {
          var xhr = new XMLHttpRequest();
          xhr.open("POST", "handle_payment.php", true);
          xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
          xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
              window.location.href = "../../index.php";
            }
          };
          xhr.send("order_id=" + result.order_id + "&gross_amount=" + result.gross_amount);
        },
        onPending: function(result) {
          alert("Transaksi tertunda.");
        },
        onError: function(result) {
          alert("Transaksi gagal.");
        }
      });
    } else {
      alert("Snap Token tidak tersedia!");
    }
  }
  </script>
</body>

</html>