<?php
require_once __DIR__ . '/../../config.php';

session_start();
// Cek apakah pengguna sudah login
if (!isset($_SESSION['ssUser'])) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit;
}

// Ambil data pengguna dari database berdasarkan session user_id
$user_id = $_SESSION['id'];
$query = "SELECT password FROM tbl_user WHERE id = ?";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Proses perubahan kata sandi jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Verifikasi kata sandi lama
    if (password_verify($current_password, $user['password'])) {
        // Cek apakah kata sandi baru dan konfirmasi kata sandi sama
        if ($new_password == $confirm_password) {
            // Hash kata sandi baru
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Update kata sandi di database
            $update_query = "UPDATE tbl_user SET password = ? WHERE id = ?";
            $update_stmt = $koneksi->prepare($update_query);
            $update_stmt->bind_param("si", $hashed_password, $user_id);
            $update_stmt->execute();

            // Set session untuk menampilkan SweetAlert setelah berhasil
            $success = true;
        } else {
            // Set session untuk menampilkan SweetAlert error
            $error = 'Konfirmasi kata sandi tidak sesuai.';
        }
    } else {
        // Set session untuk menampilkan SweetAlert error
        $error = 'Kata sandi lama tidak sesuai.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Kata Sandi</title>
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.6.6/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa; /* Latar belakang abu-abu muda */
            color: #495057; /* Warna teks lebih gelap */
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
            background-color: black; /* Warna biru tombol */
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

        .form-group {
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
            color: #495057;
        }

        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        button {
            background-color: black;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            width: 100%;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: gray;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Ganti Kata Sandi</h2>

    <!-- Tombol Kembali -->
    <a href="../../index.php" class="btn btn-secondary mb-3">Kembali</a>

    <!-- Formulir Ganti Kata Sandi -->
    <form method="POST">
        <div class="form-group">
            <label for="current_password">Kata Sandi Lama:</label>
            <input type="password" name="current_password" required><br><br>
        </div>

        <div class="form-group">
            <label for="new_password">Kata Sandi Baru:</label>
            <input type="password" name="new_password" required><br><br>
        </div>

        <div class="form-group">
            <label for="confirm_password">Konfirmasi Kata Sandi Baru:</label>
            <input type="password" name="confirm_password" required><br><br>
        </div>

        <button type="submit">Ganti Kata Sandi</button>
    </form>
</div>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.6.6/dist/sweetalert2.all.min.js"></script>

<script>
    // Jika kata sandi berhasil diperbarui
    <?php if (isset($success) && $success): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Kata sandi berhasil diperbarui.',
            imageUrl: 'https://cdn.jsdelivr.net/npm/sweetalert2@11.6.6/dist/animations/zoom-in-checkmark.gif', // Animasi ceklis
            imageWidth: 100,
            imageHeight: 100,
            showConfirmButton: false,
            timer: 2000
        });
    <?php endif; ?>

    // Jika ada error
    <?php if (isset($error)): ?>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: '<?php echo $error; ?>'
        });
    <?php endif; ?>
</script>

<!-- Bootstrap JS and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>

</body>
</html>
