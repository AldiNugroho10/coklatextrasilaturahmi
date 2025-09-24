<?php
require_once '../../config.php';
require_once '../../models/Cart.php';
require_once '../../models/MidtransPayment.php';
require_once '../../models/Transaction.php';
class CheckoutController
{
    private $koneksi;
    private $cart;
    private $midtrans;
    private $transaction;

    public function __construct($koneksi)
    {
        $this->koneksi = $koneksi;
        $this->cart = new Cart();
        $this->cart->loadCart();
        $this->midtrans = new MidtransPayment();
        $this->transaction = new Transaction($koneksi, $this->cart);
    }

   // CheckoutController.php
public function processCheckout($cart)
{
    $items = [];
    foreach ($cart->getItems() as $item) {
        $items[] = [
            'id' => $item['id_tiket'],
            'price' => $item['harga_tiket'],
            'quantity' => $item['quantity'],
            'name' => $item['jenis_tiket']
        ];
    }

    $transaction_details = [
        'order_id' => uniqid(),
        'gross_amount' => $cart->getTotalPrice()
    ];

    $params = [
        'transaction_details' => $transaction_details,
        'item_details' => $items,
        'customer_details' => [
            'first_name' => $_SESSION['user_name'] ?? 'Guest',
            'email' => $_SESSION['user_email'] ?? 'guest@example.com'
        ]
    ];

    try {
        $snapToken = \Midtrans\Snap::getSnapToken($params);
        return $snapToken;
    } catch (Exception $e) {
        error_log($e->getMessage());
        return false;
    }
}


    public function handlePayment($transaction_details)
    {
        $success = $this->transaction->createTransaction($transaction_details);

        if ($success) {
            $this->cart->clear(); 
            return true;
        } else {
            error_log("Gagal menyimpan transaksi atau mengupdate stok.");
            return false;
        }
    }        
}

?>
