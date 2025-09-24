<?php
session_start();
include_once('includes/db.php');

// Function to get new transactions count
function getNewTransactions($lastCount) {
    global $koneksi;
    $query = "SELECT COUNT(*) as total FROM tbl_transaksi";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $currentCount = $row['total'];

        return max($currentCount - $lastCount, 0);
    }

    return 0; // Return 0 if there's an error
}

if (isset($_SESSION['lastTransactionCount'])) {
    $newTransactions = getNewTransactions($_SESSION['lastTransactionCount']);
    $_SESSION['lastTransactionCount'] += $newTransactions; // Update the session count
    echo json_encode(['count' => $newTransactions]);
} else {
    echo json_encode(['count' => 0]); // If session value is not set
}
?>
