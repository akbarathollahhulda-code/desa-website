<?php
include 'includes/config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$q  = $conn->query("SELECT id, title, content, image, date FROM news WHERE id = $id LIMIT 1");

if (!$q || $q->num_rows === 0) {
  die("Berita tidak ditemukan.");
}

$row = $q->fetch_assoc();

$title    = $row['title'];
$date     = date('d M Y', strtotime($row['date']));
$content  = $row['content'];
$imageSrc = !empty($row['image']) ? "uploads/".$row['image'] : "uploads/default-news.jpg";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($title) ?> - Desa Karang Endah</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="https://kit.fontawesome.com/a2d9a4a77c.js" crossorigin="anonymous"></script>
  <style>
    body {
      background: #f6f9ff;
      color: #333;
      font-family: "Poppins", sans-serif;
      margin: 0;
    }

    .detail-wrapper {
      max-width: 1100px;
      margin: 50px auto 80px;
      padding: 0 20px;
      display: grid;
      grid-template-columns: 1fr 300px;
      gap: 30px;
    }

    @media(max-width: 950px){
      .detail-wrapper {
        grid-template-columns: 1fr;
      }
    }

    .detail-card {
      background: #fff;
      border-radius: 20px;
      border: 1px solid rgba(0,0,0,0.03);
      box-shadow: 0 20px 40px rgba(0,0,0,0.07);
      overflow: hidden;
    }

    .detail-image {
      position: relative;
      width: 100%;
      height: 360px;
      background: #dbe3ff;
      overflow: hidden;
    }

    .detail-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .detail-date-badge {
      position: absolute;
      left: 16px;
      top: 16px;
      background: rgba(0,0,0,0.6);
      color: #fff;
      backdrop-filter: blur(6px);
      border-radius: 10px;
      padding: 6px 10px;
      font-size: 0.8rem;
      font-weight: 500;
      box-shadow: 0 10px 25px rgba(0,0,0,0.5);
    }

    .detail-body {
      padding: 32px 36px 40px;
    }

    .detail-title {
      font-size: 1.5rem;
      font-weight: 700;
      color: #004aad;
      margin-bottom: 10px;
      line-height: 1.4;
    }

    .detail-meta {
      font-size: 0.9rem;
      color: #777;
      margin-bottom: 25px;
    }

    .detail-content {
      font-size: 1rem;
      line-height: 1.8;
      color: #333;
      text-align: justify;
      word-wrap: break-word;
    }

    .detail-content p {
      margin-bottom: 18px;
    }

    .back-button {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: #007bff;
      color: #fff;
      border-radius: 8px;
      padding: 10px 16px;
      font-weight: 500;
      font-size: 0.9rem;
      text-decoration: none;
      box-shadow: 0 10px 20px rgba(0,123,255,0.3);
      transition: all 0.25s ease;
      margin-top: 25px;
    }

    .back-button:hover {
      background: #005fcc;
      transform: translateY(-2px);
      box-shadow: 0 14px 28px rgba(0,95,204,0.35);
    }

    /* sidebar pengumuman kecil */
    .side-box {
      background: #fff;
      border-radius: 20px;
      border: 1px solid rgba(0,0,0,0.03);
      box-shadow: 0 16px 30px rgba(0,0,0,0.07);
      padding: 20px 24px 24px;
      height: fit-content;
    }

    .side-box h4 {
      font-size: .95rem;
      font-weight: 600;
      color: #004aad;
      margin-bottom: 14px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .side-item {
      font-size: .85rem;
      line-height: 1.5;
      margin-bottom: 14px;
      border-left: 4px solid #007bff;
      padding-left: 10px;
    }

    .side-item a {
      font-weight: 500;
      text-decoration: none;
      color: #007bff;
    }

    .side-item a:hover {
      text-decoration: underline;
      color: #005fcc;
    }

    .site-footer {
      background: #0055aa;
      color: #fff;
      text-align: center;
      padding: 40px 20px;
      margin-top: 80px;
      border-top-left-radius: 20px;
      border-top-right-radius: 20px;
      box-shadow: 0 -5px 15px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<!-- HEADER -->
<header>
  <div class="nav">
    <div class="logo">
      <img src="uploads/unnamed.png" alt="Logo Desa">
      <h1>Desa Karang Endah</h1>
    </div>
    <div class="nav-links">
      <a href="index.php">Beranda</a>
      <a href="profil.php">Profil</a>
      <a href="berita.php" class="active">Berita</a>
      <a href="kontak.php">Kontak</a>
    </div>
  </div>
</header>

<!-- KONTEN DETAIL -->
<main class="detail-wrapper">
  <article class="detail-card">
    <div class="detail-image">
      <img src="<?= $imageSrc ?>" alt="<?= htmlspecialchars($title) ?>">
      <div class="detail-date-badge">
        <i class="far fa-calendar-alt"></i> <?= $date ?>
      </div>
    </div>

    <div class="detail-body">
      <div class="detail-title"><?= htmlspecialchars($title) ?></div>
      <div class="detail-meta"><i class="far fa-clock"></i> Diterbitkan pada <?= $date ?></div>
      <div class="detail-content">
        <?= nl2br($content) ?>
      </div>
      <a href="berita.php" class="back-button"><i class="fas fa-arrow-left"></i> Kembali ke Halaman Berita</a>
    </div>
  </article>

  <aside class="side-box">
    <h4><i class="fas fa-bullhorn" style="color:#007bff;"></i> Pengumuman Lainnya</h4>
    <?php
    $featured = $conn->query("
      SELECT id, title, date 
      FROM news 
      WHERE is_featured = 1 AND id != $id
      ORDER BY date DESC
      LIMIT 5
    ");

    if ($featured && $featured->num_rows > 0) {
      while ($f = $featured->fetch_assoc()) {
        $fid   = $f['id'];
        $fdate = date('d M Y', strtotime($f['date']));
        $ftitle = $f['title'];
        echo "
          <div class='side-item'>
            <div style='font-size:.7rem;color:#666;margin-bottom:2px;'>
              <i class=\"far fa-calendar-alt\"></i> $fdate
            </div>
            <a href='berita-detail.php?id=$fid'>".htmlspecialchars($ftitle)."</a>
          </div>
        ";
      }
    } else {
      echo "<p style='font-size:.85rem;color:#666;'>Tidak ada pengumuman lain.</p>";
    }
    ?>
  </aside>
</main>

<!-- FOOTER -->
<footer class="site-footer">
  <p>&copy; 2025 Desa Karang Endah | Semua Hak Dilindungi</p>
</footer>

</body>
</html>
