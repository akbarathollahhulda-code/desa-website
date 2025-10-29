<?php
session_start();
include '../includes/config.php';

if (!isset($_SESSION['admin'])) {
  header("Location: index.php");
  exit;
}

$id = intval($_GET['id']);
$res = $conn->query("SELECT * FROM news WHERE id=$id");
if (!$res || $res->num_rows == 0) {
  die("Data berita tidak ditemukan!");
}
$row = $res->fetch_assoc();

if (isset($_POST['update'])) {
  $title   = $conn->real_escape_string($_POST['title']);
  $content = $conn->real_escape_string($_POST['content']);
  $image   = $row['image'];

  // ambil is_featured dari checkbox
  $is_featured = isset($_POST['is_featured']) ? 1 : 0;

  // Upload gambar baru jika ada
  if (!empty($_FILES['image']['name'])) {
    $image = time() . '_' . basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $image);
  }

  $query = "
    UPDATE news 
    SET title='$title', content='$content', image='$image', is_featured=$is_featured
    WHERE id=$id
  ";

  if ($conn->query($query)) {
    header("Location: dashboard.php");
    exit;
  } else {
    echo "Error update: " . $conn->error;
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Berita</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    body {
      background: #f4f7fc;
      font-family: 'Poppins', sans-serif;
      padding: 40px;
      color: #333;
    }
    main {
      max-width: 700px;
      margin: auto;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #0055aa;
      margin-bottom: 25px;
    }
    label {
      font-weight: 600;
      color: #003366;
      font-size: 14px;
      display: block;
      margin-bottom: 6px;
    }
    input[type="text"], textarea, input[type="file"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 18px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-family: inherit;
      font-size: 15px;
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
    img {
      max-width: 150px;
      border-radius: 8px;
      margin-bottom: 10px;
      display: block;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    button {
      background: #0055aa;
      color: white;
      border: none;
      padding: 10px 18px;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s;
      font-weight: 500;
    }
    button:hover {
      background: #003d80;
    }
  </style>
</head>
<body>
<main>
  <h2>Edit Berita</h2>
  <form method="post" enctype="multipart/form-data">
    <label>Judul Berita</label>
    <input type="text" name="title" value="<?= htmlspecialchars($row['title']) ?>" required>

    <label>Isi Berita</label>
    <textarea name="content" rows="6" required><?= htmlspecialchars($row['content']) ?></textarea>

    <label>Gambar Saat Ini</label>
    <?php if (!empty($row['image'])): ?>
      <img src="../uploads/<?= htmlspecialchars($row['image']) ?>" alt="Gambar Berita">
    <?php else: ?>
      <p><i>Tidak ada gambar</i></p>
    <?php endif; ?>

    <label>Ganti Gambar (opsional)</label>
    <input type="file" name="image" accept="image/*">

    <label class="featured-toggle">
      <input
        type="checkbox"
        name="is_featured"
        value="1"
        <?= ($row['is_featured'] == 1 ? 'checked' : '') ?>
      >
      <span>Tampilkan berita ini di halaman utama (Beranda)</span>
    </label>

    <button type="submit" name="update">Simpan Perubahan</button>
  </form>
</main>
</body>
</html>
