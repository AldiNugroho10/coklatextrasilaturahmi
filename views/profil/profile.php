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
$query = "SELECT username, email, foto, phone FROM tbl_user WHERE id = ?";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Variabel untuk menampilkan status
$success = false;
$error = '';
$changed_field = '';

// Proses penyimpanan perubahan profil jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone']; // Ambil phone number dari form

    // Variabel untuk mencatat field yang berubah
    $changed_field = '';

    // Cek apakah hanya username yang berubah
    if ($username !== $user['username']) {
        $changed_field = 'username';
    }

    // Update profil tanpa mengubah foto
    $update_query = "UPDATE tbl_user SET username = ?, email = ?, phone = ? WHERE id = ?";
    $update_stmt = $koneksi->prepare($update_query);
    $update_stmt->bind_param("sssi", $username, $email, $phone, $user_id);
    $update_stmt->execute();

    $success = true;

    // Update session jika diperlukan
    $_SESSION['username'] = $username;
    $_SESSION['email'] = $email;
    $_SESSION['phone'] = $phone; // Update session phone

    // Set session success flag jika perubahan berhasil
    $_SESSION['profile_updated'] = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.1/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #ffffff; /* Latar belakang putih */
            color: #333; /* Warna teks gelap */
            font-family: 'Arial', sans-serif;
        }

        .container {
            margin-top: 50px;
            background-color: #ffffff; /* Background putih untuk konten utama */
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1), 0 0 0 2px rgba(0, 0, 0, 0.1); /* Outline yang lebih lembut */
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            color: #333;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"] {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        button {
            background-color: black;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            width: auto;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
            margin-top: 20px;
        }

        button:hover {
            background-color: gray;
        }

        .btn-back {
            background-color: black;
            color: white;
            padding: 10px 20px;
            margin-bottom: 20px;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            width: auto;
            transition: background-color 0.3s ease;
        }

        .btn-back:hover {
            background-color: gray;
        }

        .profile-img {
            margin-bottom: 20px;
        }

        .profile-img img {
            border-radius: 50%;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Profil</h2>

    <!-- Tombol Kembali -->
    <a href="../../index.php" class="btn-back">Kembali</a>

    <!-- Formulir Edit Profil -->
    <form method="POST">
        <div class="form-group">
            <label for="username">Nama Pengguna:</label>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required><br><br>
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required><br><br>
        </div>

        <div class="form-group">
            <label for="phone">Nomor Telepon:</label>
            <input type="tel" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required><br><br>
        </div>

        <button type="submit">Simpan Perubahan</button>
    </form>
</div>

<!-- Bootstrap JS and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.1/dist/sweetalert2.min.js"></script>

<script>
    // Menampilkan SweetAlert hanya jika profil berhasil diperbarui
    <?php if (isset($_SESSION['profile_updated']) && $_SESSION['profile_updated']): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Profil berhasil diperbarui.',
            imageWidth: 100,
            imageHeight: 100,
            showConfirmButton: false,
            timer: 2000
        });

        // Hapus flag setelah ditampilkan
        <?php unset($_SESSION['profile_updated']); ?>
    <?php endif; ?>
</script>

</body>
</html>
