<?php
session_start();
include '../includes/config.php';
if (!isset($_SESSION['admin'])) header("Location: index.php");

// Ambil data berita
$result = $conn->query("SELECT * FROM news ORDER BY id DESC");

// Hitung jumlah pesan baru (opsional)
$countPesan = 0;
if ($conn->query("SHOW TABLES LIKE 'contacts'")->num_rows > 0) {
  $countResult = $conn->query("SELECT COUNT(*) AS total FROM contacts");
  $countPesan = $countResult->fetch_assoc()['total'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin - Desa Sukamaju</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(180deg, #f4f8ff 0%, #ffffff 100%);
      color: #333;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    header {
      background: #ffffff;
      color: #004aad;
      padding: 18px 35px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 3px 12px rgba(0,0,0,0.08);
      position: sticky;
      top: 0;
      z-index: 10;
    }

    header h1 {
      margin: 0;
      font-size: 22px;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    header img {
      height: 42px;
      border-radius: 8px;
    }

    header a.logout {
      color: #004aad;
      text-decoration: none;
      font-weight: 600;
      border: 1.5px solid #004aad;
      padding: 8px 16px;
      border-radius: 10px;
      transition: all 0.3s ease;
    }

    header a.logout:hover {
      background: #004aad;
      color: white;
    }

    .container {
      flex: 1;
      max-width: 1150px;
      margin: 60px auto;
      background: white;
      padding: 40px 50px;
      border-radius: 22px;
      box-shadow: 0 12px 30px rgba(0,0,0,0.08);
      animation: fadeIn 0.8s ease;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .container:hover {
      transform: translateY(-2px);
      box-shadow: 0 15px 40px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #004aad;
      font-weight: 600;
      margin-bottom: 25px;
      border-bottom: 3px solid #007bff;
      display: inline-block;
      padding-bottom: 6px;
    }

    .btn-add {
      display: inline-block;
      background: linear-gradient(135deg, #004aad, #007bff);
      color: white;
      padding: 10px 18px;
      border-radius: 10px;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.3s;
    }
    .btn-add:hover {
      background: linear-gradient(135deg, #003b8b, #0062d1);
      transform: translateY(-2px);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 25px;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    }

    th {
      background: #004aad;
      color: white;
      padding: 14px;
      text-align: left;
      font-size: 15px;
    }

    td {
      padding: 14px;
      border-bottom: 1px solid #f0f0f0;
      vertical-align: middle;
      font-size: 14px;
    }

    tr:nth-child(even) { background: #f9fbff; }
    tr:hover { background: #eaf2ff; transition: 0.3s; }

    td img {
      width: 130px;
      height: 90px;
      object-fit: cover;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }
    td img:hover { transform: scale(1.05); }

    a.action {
      text-decoration: none;
      padding: 7px 12px;
      border-radius: 6px;
      color: white;
      font-weight: 500;
      margin-right: 6px;
      font-size: 13px;
      transition: 0.3s;
      display: inline-block;
    }
    .edit   { background: #007bff; }
    .edit:hover   { background: #005ec2; }
    .delete { background: #e63946; }
    .delete:hover { background: #b82028; }

    .pesan-badge {
      background: #ff4757;
      color: white;
      border-radius: 50%;
      font-size: 12px;
      padding: 4px 7px;
      margin-left: 6px;
    }

    /* badge tampil di beranda */
    .featured-badge {
      display: inline-block;
      background: #ffc107;
      color: #000;
      font-size: 11px;
      font-weight: 600;
      line-height: 1.2;
      padding: 4px 8px;
      border-radius: 6px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
      margin-left: 8px;
    }

    footer.site-footer {
      background: #0055aa;
      color: #fff;
      text-align: center;
      padding: 40px 20px;
      margin-top: 80px;
      font-size: 1em;
      border-top-left-radius: 20px;
      border-top-right-radius: 20px;
      box-shadow: 0 -5px 15px rgba(0,0,0,0.1);
    }

    footer.site-footer p {
      margin: 0;
      font-weight: 500;
      letter-spacing: 0.5px;
    }

    footer.site-footer .footer-links {
      margin-top: 15px;
    }

    footer.site-footer .footer-links a {
      color: #fff;
      margin: 0 10px;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s;
    }

    footer.site-footer .footer-links a:hover {
      color: #00bfff;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(15px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 700px) {
      .container { padding: 25px; }
      table, thead, tbody, th, td, tr { display: block; }
      th {display: none;}
      td {
        padding: 10px;
        border-bottom: 1px solid #ddd;
      }
      td::before {
        content: attr(data-label);
        font-weight: 600;
        color: #004aad;
        display: block;
      }
      .featured-badge {
        display: inline-block;
        margin-top: 4px;
      }
    }
  </style>
</head>
<body>

<header>
  <h1>
    <img src="../uploads/unnamed.png" alt="Logo Desa">
    Dashboard Admin Desa Karang Endah
  </h1>
  <a href="logout.php" class="logout">Keluar</a>
</header>

<div class="container">
  <h2>Kelola</h2>

  <div style="text-align: right; margin-bottom: 15px;">
    <a href="add-news.php" class="btn-add">+ Tambah Berita</a>
    <a href="admin_pesan.php" class="btn-add" style="background:#00b894;">Pesan
      <?php if ($countPesan > 0) echo "<span class='pesan-badge'>{$countPesan}</span>"; ?>
    </a>
  </div>

  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Tanggal</th>
        <th>Gambar</th>
        <th>Beranda?</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      while ($row = $result->fetch_assoc()) {
        echo "<tr>";

        // No
        echo "<td data-label='No'>{$no}</td>";

        // Judul (+ badge kecil kalau featured)
        echo "<td data-label='Judul'>".
              htmlspecialchars($row['title']);

        if (isset($row['is_featured']) && $row['is_featured'] == 1) {
          echo " <span class='featured-badge'>Tampil di Beranda ⭐</span>";
        }

        echo "</td>";

        // Tanggal
        echo "<td data-label='Tanggal'>".$row['date']."</td>";

        // Gambar
        echo "<td data-label='Gambar'>";
        if (!empty($row['image'])) {
          echo "<img src='../uploads/".htmlspecialchars($row['image'])."' alt='Gambar Berita'>";
        } else {
          echo "<i style='color:#999;'>Tidak ada</i>";
        }
        echo "</td>";

        // Kolom status beranda
        echo "<td data-label='Beranda?'>";
        echo (isset($row['is_featured']) && $row['is_featured'] == 1)
          ? "<span style='color:#28a745;font-weight:600;font-size:13px;'>Ya</span>"
          : "<span style='color:#999;font-size:13px;'>Tidak</span>";
        echo "</td>";

        // Aksi
        echo "<td data-label='Aksi'>
                <a href='edit-news.php?id={$row['id']}' class='action edit'>Edit</a>
                <a href='delete-news.php?id={$row['id']}' class='action delete' onclick='return confirm(\"Yakin hapus berita ini?\")'>Hapus</a>
              </td>";

        echo "</tr>";
        $no++;
      }
      ?>
    </tbody>
  </table>
</div>

<footer class="site-footer">
  <p>&copy; 2025 Desa Sukamaju | Semua Hak Dilindungi</p>
</footer>

</body>
</html>
