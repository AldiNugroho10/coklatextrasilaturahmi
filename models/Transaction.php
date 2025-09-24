<?php
class Transaction
{
    private $koneksi;
    private $cart;

    public function __construct($koneksi, $cart)
    {
        $this->koneksi = $koneksi;
        $this->cart = $cart;
    }

    public function createTransaction($transaction_details)
    {
        $order_id = $transaction_details['order_id'];
        $totalPrice = $transaction_details['gross_amount'];
        $success = true;

        foreach ($this->cart->getItems() as $item) {
            $id_user = $_SESSION['id'];
            $id_tiket = $item['id_tiket'];
            $jumlah_tiket = $item['quantity'];
            $status = 'dibayar';

            // Insert ke tbl_transaksi
            $query = "INSERT INTO tbl_transaksi (id_user, id_tiket, jumlah_tiket, total_harga, order_id, status) 
                      VALUES ('$id_user', '$id_tiket', '$jumlah_tiket', '$totalPrice', '$order_id', '$status')";

            if ($this->koneksi->query($query) !== TRUE) {
                $success = false;
                error_log("Error INSERT tbl_transaksi: " . $this->koneksi->error);
                error_log("Query: $query");
            }

            // Update stok tiket
            $update_stok_query = "UPDATE tbl_tiket SET stok_tiket = stok_tiket - ? WHERE id_tiket = ? AND stok_tiket >= ?";
            $stmt = $this->koneksi->prepare($update_stok_query);
            $stmt->bind_param("iii", $jumlah_tiket, $id_tiket, $jumlah_tiket);
            $stmt->execute();

            if ($stmt->affected_rows <= 0) {
                $success = false;
                error_log("Error UPDATE stok: id_tiket=$id_tiket, jumlah_tiket=$jumlah_tiket. Query mungkin tidak berhasil.");
            }

            $stmt->close();
        }

        return $success;
    }
}
