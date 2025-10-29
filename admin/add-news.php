<?php
session_start();
include '../includes/config.php';
if (!isset($_SESSION['admin'])) header("Location: index.php");

// Proses simpan berita
if (isset($_POST['submit'])) {
  $title   = $conn->real_escape_string($_POST['title']);
  $content = $conn->real_escape_string($_POST['content']);
  $date    = date('Y-m-d');

  // nilai checkbox "tampilkan di beranda"
  $is_featured = isset($_POST['is_featured']) ? 1 : 0;

  // Upload gambar
  $image = '';
  if (!empty($_FILES['image']['name'])) {
    $image = time() . '_' . basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $image);
  }

  // simpan termasuk is_featured
  $conn->query("
    INSERT INTO news (title, content, date, image, is_featured)
    VALUES ('$title', '$content', '$date', '$image', $is_featured)
  ");

  header("Location: dashboard.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Berita - Admin Desa</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    body {
      background: #f5f8ff;
      font-family: 'Poppins', sans-serif;
      color: #333;
    }
    .container {
      max-width: 700px;
      margin: 60px auto;
      background: #fff;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #0055aa;
      margin-bottom: 25px;
    }
    label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      color: #003366;
    }
    input[type="text"], textarea, input[type="file"] {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      margin-bottom: 18px;
      font-family: inherit;
      font-size: 15px;
      transition: border 0.3s;
    }
    input[type="text"]:focus, textarea:focus {
      border-color: #0055aa;
      outline: none;
    }
    textarea {
      resize: vertical;
      min-height: 120px;
    }
    .featured-toggle {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 20px;
      font-size: 14px;
      font-weight: 500;
      color: #003366;
    }
    .featured-toggle input[type="checkbox"] {
      transform: scale(1.2);
      cursor: pointer;
    }
    .actions {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .btn {
      display: inline-block;
      background: #0055aa;
      color: white;
      border: none;
      padding: 10px 18px;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s;
      font-weight: 500;
    }
    .btn:hover {
      background: #003d80;
    }
    a.back-link {
      color: #0055aa;
      text-decoration: none;
      font-weight: 500;
    }
    a.back-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Tambah Berita</h2>
    <form method="POST" enctype="multipart/form-data">
      <label for="title">Judul Berita</label>
      <input type="text" name="title" id="title" placeholder="Masukkan judul berita..." required>

      <label for="content">Isi Berita</label>
      <textarea name="content" id="content" placeholder="Tuliskan isi berita..." required></textarea>

      <label for="image">Upload Gambar (opsional)</label>
      <input type="file" name="image" id="image" accept="image/*">

      <label class="featured-toggle">
        <input type="checkbox" name="is_featured" value="1">
        <span>Tampilkan berita ini di halaman utama (Beranda)</span>
      </label>

      <div class="actions">
        <a href="dashboard.php" class="back-link">← Kembali</a>
        <button type="submit" name="submit" class="btn">Simpan Berita</button>
      </div>
    </form>
  </div>

</body>
</html>
