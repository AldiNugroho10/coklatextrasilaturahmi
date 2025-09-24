<?php
session_start();
if ($_SESSION['role'] != "user") {
    header("Location: ./auth/login.php"); 
    exit;
  }
include('../config.php');

// Check if ticket and quantity are provided
if (isset($_POST['id_tiket'], $_POST['quantity'])) {
    $id_tiket = intval($_POST['id_tiket']);
    $quantity = intval($_POST['quantity']);

    // Get the ticket details
    $sql = "SELECT id_tiket, stok_tiket, jenis_tiket, harga_tiket FROM tbl_tiket WHERE id_tiket = ?";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("i", $id_tiket);
    $stmt->execute();
    $result = $stmt->get_result();
    $ticket = $result->fetch_assoc();

    if ($ticket) {
        // Check if the requested quantity exceeds the available stock
        if ($ticket['stok_tiket'] < $quantity) {
            $_SESSION['error'] = 'Stok tiket tidak mencukupi!';
            header('Location: ../detail.php?id=' . $id_tiket);
            exit;
        }

        // Initialize cart if not set
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Check if the ticket is already in the cart
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id_tiket'] == $id_tiket) {
                $item['quantity'] += $quantity;
                $found = true;
                break;
            }
        }

        // If not found, add it to the cart
        if (!$found) {
            $_SESSION['cart'][] = [
                'id_tiket' => $ticket['id_tiket'],
                'jenis_tiket' => $ticket['jenis_tiket'],
                'harga_tiket' => $ticket['harga_tiket'],
                'quantity' => $quantity
            ];
        }

        // Save cart to a session
        $_SESSION['message'] = 'Tiket berhasil ditambahkan ke keranjang!';
        header('Location: ../index.php');
        exit;
    } else {
        $_SESSION['error'] = 'Tiket tidak ditemukan!';
        header('Location: ../index.php');
        exit;
    }
} else {
    $_SESSION['error'] = 'Tiket atau jumlah tidak valid!';
    header('Location: ../index.php');
    exit;
}
?>
