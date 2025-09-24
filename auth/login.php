<?php

session_start();

// if (isset($_SESSION['sslogin'])) {
//     header("Location: ../index.php");
//     exit;
// }

require_once "../config.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Login</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
  body {
    font-family: sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background-color: #f4f4f4;
    margin: 0;
  }

  form {
    background-color: #fff;
    padding: 40px;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    text-align: center;
    width: 100%;
    max-width: 400px;
  }

  h1 {
    color: #333;
    margin-bottom: 20px;
  }

  input[type="text"],
  input[type="password"] {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-sizing: border-box;
  }

  button {
    background-color: black;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    width: 100%;
    font-size: 16px;
    margin-top: 10px;
  }

  button:hover {
    background-color: #5e35b1;
  }

  .forgot {
    margin-top: 10px;
    margin-bottom: 10px;
    color: #333;
    text-decoration: none;
  }

  .forgot:hover {
    text-decoration: underline;
  }

  /* Google login section */
  .google-login {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 20px;
    cursor: pointer;
  }

  .google-logo {
    width: 30px;
    height: 30px;
    margin-right: 8px;
    margin-top: 10px;
    margin-bottom: -20px;
  }

  /* Efek hover untuk logo Google */
  .google-login:hover .google-logo {
    filter: brightness(0) saturate(100%) invert(47%) sepia(47%) saturate(1715%) hue-rotate(168deg) brightness(102%) contrast(102%);
  }
  </style>
</head>

<body>
  <form action="proseslogin.php" method="POST">
    <h1>LOGIN</h1>
    <input id="username" name="username" type="text" pattern="[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{3,}$"
      title="kombinasi angka dan huruf minimal 3 karakter" placeholder="Username" autocomplete="off" required>
    <input type="password" placeholder="Password" name="password" required>
    
    <a href="register.php" class="forgot">Belum Punya Akun?</a> |
    <a href="#modalPassword" class="text-muted small rounded-pill" data-bs-toggle="modal"
      data-bs-target="#modalPassword">Lupa Password?</a>

    <!-- Login button -->
    <button type="submit" name="login">LOGIN</button>
  </form>
  <?php include_once __DIR__ . "/modal-password.php"; ?>


<!-- Bootstrap JS and Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</html>