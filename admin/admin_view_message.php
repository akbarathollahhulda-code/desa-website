<?php
session_start();
include '../includes/config.php';
if (!isset($_SESSION['admin'])) header("Location: login.php");

if (!isset($_GET['id'])) {
  header("Location: admin_pesan.php");
  exit();
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM contacts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
  die("Pesan tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Pesan - Admin Desa Sukamaju</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(180deg, #f2f7ff, #ffffff);
      color: #333;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    header {
      background: #fff;
      color: #004aad;
      padding: 16px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
      position: sticky;
      top: 0;
      z-index: 10;
    }
    header h1 {
      margin: 0;
      font-size: 22px;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    header img {
      height: 40px;
      border-radius: 8px;
    }
    header a.logout {
      color: #004aad;
      text-decoration: none;
      font-weight: 600;
      border: 1.5px solid #0056b3;
      padding: 6px 14px;
      border-radius: 8px;
      transition: all .3s;
    }
    header a.logout:hover {
      background: #004aad;
      color: #fff;
    }

    .container {
      flex: 1;
      max-width: 900px;
      margin: 40px auto;
      background: #ffffff;
      padding: 40px 50px;
      border-radius: 20px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
      transition: all 0.3s;
    }

    .container:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    h2 {
      color: #004aad;
      text-align: center;
      margin-bottom: 25px;
      font-size: 24px;
      border-bottom: 3px solid #004aad;
      display: inline-block;
      padding-bottom: 5px;
    }

    .details-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 25px 30px;
      margin-bottom: 30px;
    }

    .field {
      background: #f8fbff;
      padding: 16px 18px;
      border-radius: 12px;
      border: 1px solid #dbe6ff;
      box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);
      transition: all 0.3s;
    }
    .field:hover {
      background: #eef5ff;
      transform: scale(1.02);
    }
    .label {
      font-weight: 600;
      color: #004aad;
      margin-bottom: 6px;
      font-size: 14px;
    }
    .value {
      color: #333;
      font-size: 15px;
      line-height: 1.5;
      white-space: pre-wrap;
    }

    /* Area pesan panjang di bawah */
    .message-box {
      grid-column: 1 / span 2;
      background: #fefefe;
      border-left: 5px solid #004aad;
      padding: 20px;
      border-radius: 12px;
      box-shadow: inset 0 1px 4px rgba(0,0,0,0.05);
    }

    a.back {
      display: inline-block;
      background: #004aad;
      color: white;
      padding: 10px 20px;
      border-radius: 10px;
      text-decoration: none;
      font-weight: 500;
      transition: 0.3s;
    }
    a.back:hover {
      background: #003a94;
      transform: translateY(-2px);
    }

    .back-container {
      text-align: center;
    }

    footer {
      text-align: center;
      background: #004aad;
      color: white;
      font-size: 13px;
      padding: 10px;
      margin-top: auto;
    }

    @media (max-width: 700px) {
      .details-grid {
        grid-template-columns: 1fr;
      }
      .message-box {
        grid-column: 1;
      }
    }
  </style>
</head>
<body>

<header>
  <h1><img src="../uploads/unnamed.png" alt="">Admin Desa Sukamaju</h1>
  <a href="logout.php" class="logout">Keluar</a>
</header>

<div class="container">
  <center><h2>Detail Pesan</h2></center>

  <div class="details-grid">
    <div class="field">
      <div class="label">Nama</div>
      <div class="value"><?= htmlspecialchars($data['name']) ?></div>
    </div>

    <div class="field">
      <div class="label">Email</div>
      <div class="value"><?= htmlspecialchars($data['email']) ?></div>
    </div>

    <div class="field">
      <div class="label">Tanggal Diterima</div>
      <div class="value"><?= date('d M Y H:i', strtotime($data['created_at'])) ?></div>
    </div>

    <div class="field">
      <div class="label">ID Pesan</div>
      <div class="value">#<?= htmlspecialchars($data['id']) ?></div>
    </div>

    <div class="message-box">
      <div class="label">Isi Pesan</div>
      <div class="value"><?= nl2br(htmlspecialchars($data['message'])) ?></div>
    </div>
  </div>

  <div class="back-container">
    <a href="admin_pesan.php" class="back">Kembali</a>
  </div>
</div>

<footer>
  © 2025 Desa Sukamaju. Semua Hak Dilindungi.
</footer>

</body>
</html>
