<?php
session_start();
require_once __DIR__ . '../../config.php';

// register.php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone']; // Get the phone number from the form
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if the email already exists in the database
    $sql_check = "SELECT COUNT(*) FROM tbl_user WHERE email = ?";
    $stmt_check = $koneksi->prepare($sql_check);
    $stmt_check->bind_param("s", $email); // Bind the email parameter
    $stmt_check->execute();
    $stmt_check->bind_result($email_exists);
    $stmt_check->fetch();
    $stmt_check->close();

    if ($email_exists > 0) {
        // Email already exists
        $_SESSION['message'] = "Email is already in use!";
        $_SESSION['message_type'] = "error";  // Set message type for failure
        header("Location: register.php");  // Stay on the register page
        exit;
    }

    // Insert new user if email does not exist
    $sql = "INSERT INTO tbl_user (username, email, phone, password) VALUES (?, ?, ?, ?)";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("ssss", $username, $email, $phone, $password); // Bind all parameters

    if ($stmt->execute()) {
        // Registration successful
        $_SESSION['message'] = "Registration successful!";
        $_SESSION['message_type'] = "success";  // Store the type for CSS styling if needed
        header("Location: ../index.php");  // Redirect to index.php
        exit;
    } else {
        // Registration failed
        $_SESSION['message'] = "Error: " . $stmt->error;
        $_SESSION['message_type'] = "error";  // Set message type for failure
        header("Location: register.php");  // Stay on the register page
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <style>
    body {
      font-family: sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      background-color: #f4f4f4;
    }

    .container {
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
    input[type="email"],
    input[type="password"],
    input[type="tel"] {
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

    /* Optional: Custom style for success/error messages */
    .alert-success {
      color: green;
    }

    .alert-error {
      color: red;
    }
  </style>
</head>

<body>
  <div class="container">
    <?php
    if (isset($_SESSION['message'])) {
        // Display the alert
        echo "<script>alert('" . $_SESSION['message'] . "');</script>";
        unset($_SESSION['message']);
    }
    ?>
    <form action="register.php" method="POST">
      <h1>REGISTER</h1>
      <input type="text" name="username" placeholder="Username" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="tel" name="phone" placeholder="Phone Number" required>
      <input type="password" name="password" placeholder="Password" required>
      <a href="login.php" class="forgot">Sudah Punya Akun?</a>
      <button type="submit">REGISTER</button>
    </form>
  </div>
</body>

</html>
