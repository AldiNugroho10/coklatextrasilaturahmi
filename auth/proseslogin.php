<?php
session_start();

// Periksa apakah pengguna sudah login
if (isset($_SESSION['id'])) {
    if (isset($_COOKIE['cart_' . $_SESSION['id']])) {
        $_SESSION['cart'] = unserialize($_COOKIE['cart_' . $_SESSION['id']]);
    }
}

require_once './../config.php';

// Kelas dasar untuk koneksi database
class DatabaseHandler
{
    protected $koneksi;
    

    public function __construct($host, $user, $password, $dbname)
    {
        $this->koneksi = new mysqli($host, $user, $password, $dbname);

        if ($this->koneksi->connect_error) {
            die("Connection failed: " . $this->koneksi->connect_error);
        }
    }
}

// Kelas User sebagai turunan DatabaseHandler
class User extends DatabaseHandler
{
    public function getByUsername($username)
    {
        $stmt = $this->koneksi->prepare("SELECT * FROM tbl_user WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
}

// Kelas LoginManager sebagai turunan User
class LoginManager extends User
{
    public function login($username, $password)
    {
        $userData = $this->getByUsername($username);

        if ($userData && password_verify($password, $userData['password'])) {
            // Menyimpan informasi pengguna ke sesi
            $_SESSION['sslogin'] = true;
            $_SESSION['username'] = $userData['username'];
            $_SESSION['email'] = $userData['email'];
            $_SESSION['phone'] = $userData['phone'];
            $_SESSION['ssUser'] = $username;
            $_SESSION['role'] = $userData['role'];
            $_SESSION['id'] = $userData['id'];

            if (isset($_COOKIE['cart_' . $_SESSION['id']])) {
                $_SESSION['cart'] = unserialize($_COOKIE['cart_' . $_SESSION['id']]);
            }

            // Redirect berdasarkan role
            if ($userData['role'] === 'admin') {
                echo "<script>
            alert('Selamat Datang Admin');
            document.location.href = 'login.php';
        </script>";
                header("Location: " . BASE_URL . "monitoring/admin/index.php");
            } elseif ($userData['role'] === 'user') {
                echo "<script>
            alert('Selamat Datang User');
            document.location.href = 'login.php';
        </script>";
                header("Location: " . BASE_URL . "index.php");
            } else {
                $this->showError("Role tidak dikenal");
            }

            exit;
        } else {
            $this->showError("Username atau Password Salah");
        }
    }

    private function showError($message)
    {
        echo "<script>
            alert('$message');
            document.location.href = 'login.php';
        </script>";
    }
}

// Usage
if (isset($_POST['login'])) {
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);

    // Inisialisasi kelas dengan koneksi database
    $loginManager = new LoginManager('localhost', 'root', '', 'belajar');

    // Memanggil fungsi login
    $loginManager->login($username, $password);
}
?>
