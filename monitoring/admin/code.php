<?php
session_start();
include("includes/db.php");
error_reporting(E_ALL);
ini_set('display_errors', 1);


if (isset($_POST['registerbtn'])) {

    // Ambil data dari form
    $stok_tiket = $_POST['stok_tiket'];
    $jenis_tiket = $_POST['jenis_tiket'];
    $tanggal_acara = $_POST['tanggal_acara'];
    $waktu_acara = $_POST['waktu_acara'];
    $deskripsi = $_POST['deskripsi'];
    $harga_tiket = $_POST['harga_tiket'];

    // Cek apakah ada tiket dengan jenis_tiket, tanggal_acara, dan waktu_acara yang sama
    $check_query = "SELECT * FROM tbl_tiket WHERE jenis_tiket = '$jenis_tiket' AND tanggal_acara = '$tanggal_acara' AND waktu_acara = '$waktu_acara'";
    $check_result = $conn->query($check_query);
    

    if ($check_result->num_rows > 0) {
        // Jika sudah ada tiket dengan kombinasi yang sama, tampilkan pesan error
        echo "<script>
                alert('Tiket dengan jenis yang sama sudah ada pada jam dan hari yang sama!');
                 window.location.href = 'kelola_tiket.php';
              </script>";
    } else {
        // Query untuk menyimpan data dengan jumlah_tiket = 0
        $sql = "INSERT INTO tbl_tiket (stok_tiket, jenis_tiket, tanggal_acara, waktu_acara, deskripsi, harga_tiket, jumlah_tiket)
                VALUES ('$stok_tiket', '$jenis_tiket', '$tanggal_acara', '$waktu_acara', '$deskripsi', '$harga_tiket', 0)";

if ($conn->query($sql) === TRUE) {
    $_SESSION['success_add'] = "Tiket berhasil ditambahkan!";
    header('Location: kelola_tiket.php');
} else {
    echo "Error: " . $conn->error;
}
}
}


if (isset($_POST['update_ticket'])) {
    // Ambil data dari form
    $id_tiket = $_POST['edit_tiket_id'];
    $jenis_tiket = $_POST['edit_jenis_tiket'];
    $stok_tiket = $_POST['edit_stok_tiket'];
    $jumlah_tiket = $_POST['edit_jumlah_tiket'];
    $harga_tiket = $_POST['edit_harga_tiket'];
    $tanggal_acara = $_POST['edit_tanggal_acara'];
    $waktu_acara = $_POST['edit_waktu_acara'];
    $deskripsi = $_POST['edit_deskripsi'];

    // Cek apakah tiket dengan jenis_tiket, tanggal_acara, dan waktu_acara yang sama sudah ada
    // Kecuali tiket yang sedang diupdate
    $check_query = "SELECT * FROM tbl_tiket WHERE jenis_tiket = '$jenis_tiket' AND tanggal_acara = '$tanggal_acara' AND waktu_acara = '$waktu_acara' AND id_tiket != '$id_tiket'";
    $check_result = $conn->query($check_query);

    if ($check_result->num_rows > 0) {
        // Jika sudah ada tiket dengan kombinasi yang sama, tampilkan pesan error
        echo "<script>
                alert('Tiket dengan jenis yang sama sudah ada pada jam dan hari yang sama!');
              </script>";
    } else {
        // Update data tiket
        $query = "UPDATE tbl_tiket SET jenis_tiket='$jenis_tiket', stok_tiket='$stok_tiket', jumlah_tiket='$jumlah_tiket', harga_tiket='$harga_tiket', tanggal_acara='$tanggal_acara', waktu_acara='$waktu_acara', deskripsi='$deskripsi' WHERE id_tiket='$id_tiket'";

        if ($conn->query($query) === TRUE) {
            $_SESSION['success_update'] = "Data tiket berhasil diperbarui!";
            header('Location: kelola_tiket.php');
        } else {
            echo "Error: " . $conn->error;
        }
    }
}

// Proses untuk mendapatkan data tiket berdasarkan id_tiket
if (isset($_POST['id_tiket'])) {
    $id_tiket = $_POST['id_tiket'];
    $query = "SELECT * FROM tbl_tiket WHERE id_tiket = '$id_tiket'";
    $result = $conn->query($query);
    if ($result && $result->num_rows > 0) {
        $ticket = $result->fetch_assoc();
        echo json_encode(['success' => true, 'data' => $ticket]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Ticket not found']);
    }
    exit;
}

// Periksa apakah delete_ticket dikirim melalui POST
if (isset($_POST['delete_ticket'])) {
    // Ambil ID tiket yang dikirim
    $id_tiket = $_POST['delete_tiket_id'];

    // Validasi input
    if (!empty($id_tiket)) {
        // Query untuk menghapus tiket
        $query = "DELETE FROM tbl_tiket WHERE id_tiket = ?";
        $stmt = mysqli_prepare($con, $query);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'i', $id_tiket);
            $result = mysqli_stmt_execute($stmt);

            if ($result) {
                $_SESSION['success'] = "Tiket berhasil dihapus.";
            } else {
                $_SESSION['error'] = "Gagal menghapus tiket.";
            }

            mysqli_stmt_close($stmt);
        } else {
            $_SESSION['error'] = "Terjadi kesalahan pada query.";
        }
    } else {
        $_SESSION['error'] = "ID Tiket tidak ditemukan.";
    }

    // Redirect kembali ke halaman sebelumnya
    header("Location: kelola_tiket.php"); // Ganti dengan file tujuan Anda
    exit();
}


// Menampilkan error jika ada
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Koneksi ke database
include('includes/db.php');

// Cek koneksi database
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Cek apakah data POST id_tiket dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Cek apakah id_tiket ada dalam request POST
    if (isset($_POST['id_tiket'])) {
        $id_tiket = $_POST['id_tiket'];

        // Query untuk mengambil data tiket berdasarkan id_tiket
        $query = "SELECT 
                      t.id_tiket, 
                      tk.jenis_tiket, 
                      tk.tanggal_acara, 
                      tk.waktu_acara, 
                      tk.harga_tiket, 
                      t.jumlah_tiket,
                      t.status,
                      (t.jumlah_tiket * CAST(tk.harga_tiket AS UNSIGNED)) AS penghasilan,
                      u.username, 
                      u.email 
                  FROM tbl_transaksi t
                  JOIN tbl_tiket tk ON t.id_tiket = tk.id_tiket
                  JOIN tbl_user u ON t.id_user = u.id
                  WHERE t.id_tiket = ?";

        // Menyiapkan dan mengeksekusi query
        if ($stmt = mysqli_prepare($con, $query)) {
            mysqli_stmt_bind_param($stmt, "i", $id_tiket);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $id_tiket, $jenis_tiket, $tanggal_acara, $waktu_acara, $harga_tiket, $jumlah_tiket, $status, $penghasilan, $username, $email);

            if (mysqli_stmt_fetch($stmt)) {
                // Mengembalikan data sebagai JSON jika berhasil
                echo json_encode([
                    'success' => true,
                    'data' => [
                        'id_tiket' => $id_tiket,
                        'jenis_tiket' => $jenis_tiket,
                        'tanggal_acara' => $tanggal_acara,
                        'waktu_acara' => $waktu_acara,
                        'harga_tiket' => $harga_tiket,
                        'jumlah_tiket' => $jumlah_tiket,
                        'status' => $status,
                        'penghasilan' => $penghasilan,
                        'username' => $username,
                        'email' => $email
                    ]
                ]);
            } else {
                // Jika tiket tidak ditemukan
                echo json_encode(['success' => false, 'message' => 'Ticket not found']);
            }

            // Menutup statement
            mysqli_stmt_close($stmt);
        } else {
            // Jika query gagal
            echo json_encode(['success' => false, 'message' => 'Database query failed']);
        }
    } else {
        // Jika id_tiket tidak ada dalam request
        echo json_encode(['success' => false, 'message' => 'Missing ticket ID']);
    }
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Cek apakah ada request untuk menghapus tiket
    if (isset($_POST['delete_penjualan_ticket'])) {
        // Mendapatkan ID tiket yang akan dihapus
        $id_tiket = $_POST['delete_penjualan_tiket_id'];

        // Query untuk menghapus data tiket
        $query = "DELETE FROM tbl_transaksi WHERE id_tiket = ?";
        if ($stmt = mysqli_prepare($con, $query)) {
            // Bind parameter
            mysqli_stmt_bind_param($stmt, "i", $id_tiket);

            // Eksekusi query
            if (mysqli_stmt_execute($stmt)) {
                // Jika berhasil, tampilkan pesan sukses
                echo "<script>alert('Tiket berhasil dihapus'); window.location.href='rekap_penjualan.php';</script>";
            } else {
                // Jika gagal, tampilkan pesan error
                echo "<script>alert('Gagal menghapus tiket'); window.location.href='rekap_penjualan.php';</script>";
            }

            // Menutup statement
            mysqli_stmt_close($stmt);
        } else {
            echo "<script>alert('Terjadi kesalahan pada query'); window.location.href='index.php';</script>";
        }
    }
}

?>

