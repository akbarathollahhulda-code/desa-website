<?php
session_start();

// ✅ Perbaiki path config
include '../includes/config.php';

if (isset($_POST['login'])) {
  $user = $_POST['username'];
  $pass = md5($_POST['password']);

  // ✅ Query login admin
  $sql = $conn->query("SELECT * FROM admin WHERE username='$user' AND password='$pass'");

  if ($sql && $sql->num_rows > 0) {
    $_SESSION['admin'] = $user;
    header("Location: dashboard.php");
    exit();
  } else {
    $error = "Username atau password salah!";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Admin</title>
  <!-- ✅ Path CSS diperbaiki -->
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    /* Tambahan agar tampilan login rapi */
    body {
      font-family: 'Poppins', sans-serif;
      background: #f0f6ff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .login-box {
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      width: 360px;
      text-align: center;
    }

    h2 {
      color: #0059c9;
      margin-bottom: 20px;
    }

    input[type="text"],
    input[type="password"] {
      width: 90%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
    }

    input[type="submit"] {
      background-color: #0059c9;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s;
    }

    input[type="submit"]:hover {
      background-color: #0045a5;
    }

    p.error {
      color: red;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Login Admin</h2>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="post">
      <input type="text" name="username" placeholder="Username" required><br>
      <input type="password" name="password" placeholder="Password" required><br>
      <input type="submit" name="login" value="Login">
    </form>
  </div>
</body>
</html>
