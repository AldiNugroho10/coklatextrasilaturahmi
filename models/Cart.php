<?php
class Cart
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        // Pastikan keranjang diinisialisasi
        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    // Memuat keranjang dari sesi atau cookie
    public function loadCart()
    {
        if (isset($_SESSION['id']) && isset($_COOKIE['cart' . $_SESSION['id']])) {
            $_SESSION['cart'] = unserialize($_COOKIE['cart' . $_SESSION['id']]);
        }
    }

    // Menambahkan item ke keranjang
    public function addItem($item)
    {
        $_SESSION['cart'][] = $item;
    }

    // Menghitung total harga keranjang
    public function getTotalPrice()
    {
        $totalPrice = 0;
        if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $item) {
                $totalPrice += $item['quantity'] * $item['harga_tiket'];
            }
        }
        return $totalPrice;
    }

    // Mendapatkan item di keranjang
    public function getItems()
    {
        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        return $_SESSION['cart'];
    }

    // Menghapus keranjang
    public function clear()
    {
        unset($_SESSION['cart']);
        setcookie('cart_' . $_SESSION['id'], '', time() - 3600, '/');
    }
}
