<?php
session_start();
include '../includes/config.php';
if (!isset($_SESSION['admin'])) header("Location: login.php");

// jika ada hapus
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $stmt = $conn->prepare("DELETE FROM contacts WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $stmt->close();
  header("Location: admin_pesan.php");
  exit();
}

// ambil pesan
$result = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pesan Masuk - Admin Desa Sukamaju</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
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
      background: #ffffff;
      color: #004aad;
      padding: 16px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 3px 10px rgba(0,0,0,0.08);
      position: sticky;
      top: 0;
      z-index: 10;
    }
    header h1 { margin:0; font-size:22px; display:flex; align-items:center; gap:10px; }
    header img { height:40px; border-radius:8px; }
    header a.logout { color:#004aad; text-decoration:none; font-weight:600; border:1.5px solid #004aad; padding:6px 14px; border-radius:8px; transition:all .3s; }
    header a.logout:hover { background:#004aad; color:#fff; }

    .container {
      flex:1;
      max-width:1100px;
      margin:40px auto;
      background:white;
      padding:25px 30px;
      border-radius:16px;
      box-shadow:0 10px 25px rgba(0,0,0,0.08);
    }

    h2 { color:#004aad; text-align:center; margin-bottom:18px; }

    table {
      width:100%;
      border-collapse:collapse;
      margin-top:10px;
      border-radius:10px;
      overflow:hidden;
    }
    th, td {
      padding:12px 14px;
      border-bottom:1px solid #eee;
      text-align:left;
      vertical-align:top;
    }
    th {
      background:#004aad;
      color:white;
    }
    tr:nth-child(even) { background:#f9fbff; }
    tr:hover { background:#eef5ff; }

    .action {
      padding:7px 10px;
      border-radius:8px;
      color:#fff;
      text-decoration:none;
      font-weight:600;
      font-size:13px;
      margin-right:6px;
      display:inline-block;
    }
    .view { background:#007bff; }
    .view:hover { background:#005ec2; }
    .del  { background:#e63946; }
    .del:hover { background:#b82028; }

    footer {
      text-align:center;
      background:#004aad;
      color:white;
      font-size:13px;
      padding:8px;
      margin-top:auto;
    }

    @media (max-width:700px){
      table,thead,tbody,th,td,tr{display:block;}
      th{display:none;}
      td{padding:10px; border-bottom:1px solid #eee;}
      td::before{content:attr(data-label);font-weight:600;color:#004aad;display:block;margin-bottom:6px;}
    }
    .back-dashboard {
      text-align: center;
      margin-top: 30px;
    }

    .back-dashboard a {
      display: inline-block;
      background-color: #007bff;
      color: white;
      padding: 10px 25px;
      text-decoration: none;
      border-radius: 8px;
      font-weight: 600;
      transition: 0.3s;
    }

    .back-dashboard a:hover {
      background-color: #0056b3;
    }
    
  </style>
</head>
<body>
<header>
  <h1>
    <img src="../uploads/unnamed.png" alt="Logo">
    Admin Desa Sukamaju
  </h1>
  <a href="logout.php" class="logout">Keluar</a>
</header>

<div class="container">
  <h2>Pesan Masuk</h2>

  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Pesan</th>
        <th>Tanggal</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if ($result->num_rows > 0) {
        $no = 1;
        while ($row = $result->fetch_assoc()) {
          echo "<tr>
            <td data-label='No'>{$no}</td>
            <td data-label='Nama'>".htmlspecialchars($row['name'])."</td>
            <td data-label='Email'><a href='mailto:{$row['email']}'>".htmlspecialchars($row['email'])."</a></td>
            <td data-label='Pesan'>".substr(htmlspecialchars($row['message']),0,40)."...</td>
            <td data-label='Tanggal'>".date('d M Y H:i', strtotime($row['created_at']))."</td>
            <td data-label='Aksi'>
              <a href='admin_view_message.php?id={$row['id']}' class='action view'>Lihat</a>
              <a href='admin_pesan.php?delete={$row['id']}' class='action del' onclick='return confirm(\"Hapus pesan ini?\")'>Hapus</a>
            </td>
          </tr>";
          $no++;
        }
      } else {
        echo "<tr><td colspan='6' style='text-align:center; color:#666;'>Belum ada pesan masuk</td></tr>";
      }
      ?>
    </tbody>
  </table>
  <div class="back-dashboard">
      <a href="dashboard.php">Kembali </a>
    </div>
</div>

<footer>
  © 2025 Desa Sukamaju. Semua Hak Dilindungi.
</footer>

</body>
</html>
