<?php
include 'includes/config.php';

// ambil filter tanggal dari GET
$startDate = isset($_GET['start']) ? $_GET['start'] : '';
$endDate   = isset($_GET['end'])   ? $_GET['end']   : '';

// query daftar berita berdasar tanggal
$sql = "SELECT id, title, content, image, date FROM news";
$conditions = [];

if ($startDate !== '') {
  $s = $conn->real_escape_string($startDate);
  $conditions[] = "date >= '$s'";
}
if ($endDate !== '') {
  $e = $conn->real_escape_string($endDate);
  $conditions[] = "date <= '$e'";
}

if (!empty($conditions)) {
  $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY date DESC";

$allNews = $conn->query($sql);

// query pengumuman/unggulan (is_featured)
$featured = $conn->query("
  SELECT id, title, date
  FROM news
  WHERE is_featured = 1
  ORDER BY date DESC
  LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Berita Desa Karang Endah</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="https://kit.fontawesome.com/a2d9a4a77c.js" crossorigin="anonymous"></script>

  <style>
    * {
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
      margin: 0;
      padding: 0;
    }

    body {
      background: #f6f9ff;
      color: #333;
      overflow-x: hidden;
    }

    /* -------------------------------------------------
       H E A D E R  -> sama seperti index.php (tidak diubah ukuran font)
       ------------------------------------------------- */
    header {
      background: #fff;
      padding: 15px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
      border-radius: 0 0 20px 20px;
      position: sticky;
      top: 0;
      z-index: 10;
    }

    .nav {
      display: flex;
      justify-content: space-between;
      align-items: center;
      width: 90%;
      max-width: 1200px;
      margin: auto;
      padding: 0;
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .logo img {
      width: 60px;
      height: auto;
      border-radius: 8px;
      transition: all 0.3s ease;
    }

    .logo img:hover {
      transform: rotate(5deg) scale(1.05);
    }

    .logo h1 {
      font-size: 1.9em;        /* <- tidak diubah */
      font-weight: 700;
      color: #004aad;
      text-shadow: 0 1px 3px rgba(0,0,0,0.08);
      line-height: 1.2;
    }

    .nav-links a {
      text-decoration: none;
      color: #004aad;
      margin-left: 25px;
      font-weight: 500;
      transition: color 0.3s;
    }

    .nav-links a.active {
      color: #007bff;
      font-weight: 600;
    }

    .nav-links a:hover {
      color: #007bff;
    }

    @media(max-width:650px){
      .nav {
        flex-wrap: wrap;
        row-gap: 10px;
      }
      .nav-links {
        width: 100%;
        display: flex;
        flex-wrap: wrap;
        row-gap: 8px;
      }
      .nav-links a {
        margin-left: 0;
        margin-right: 16px;
        font-size: 0.9rem;
      }
    }

    /* -------------------------------------------------
       HERO / JUDUL HALAMAN BERITA
       ------------------------------------------------- */
    .hero-berita {
      background:
        linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
        url('uploads/bg-desa.jpg') center/cover no-repeat;
      color: #fff;
      text-align: center;
      padding: 50px 20px;
      border-radius: 0 0 30px 30px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.45);
    }

    .hero-berita h2 {
      font-size: 1.4rem;
      font-weight: 700;
      line-height: 1.3;
      color: #fff;
      margin-bottom: 8px;
      display: inline-flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
      justify-content: center;
    }

    .tagline-badge {
      background: rgba(0,123,255,0.2);
      border: 1px solid rgba(0,123,255,0.6);
      font-size: 0.6em;
      font-weight: 500;
      padding: 4px 10px;
      border-radius: 999px;
      line-height: 1.3;
      color: #fff;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .hero-berita p {
      font-size: .8rem;
      color: #dfe7ff;
      line-height: 1.5;
      max-width: 650px;
      margin: 0 auto;
    }

    /* -------------------------------------------------
       WRAPPER KONTEN (2 kolom: daftar berita + sidebar pengumuman)
       ------------------------------------------------- */
    .berita-wrapper-page {
      max-width: 1250px;
      margin: 40px auto 80px;
      padding: 0 20px;
      display: grid;
      grid-template-columns: 1fr 280px;
      gap: 24px;
    }

    @media(max-width:1000px){
      .berita-wrapper-page {
        grid-template-columns: 1fr;
      }
    }

    /* -------------------------------------------------
       FILTER TANGGAL
       ------------------------------------------------- */
    .filter-bar {
      background: #fff;
      border-radius: 12px;
      border: 1px solid rgba(0,0,0,0.05);
      box-shadow: 0 8px 16px rgba(0,0,0,0.06);
      padding: 12px 16px;
      margin-bottom: 16px;
      display: flex;
      flex-wrap: wrap;
      gap: 12px 16px;
      align-items: flex-end;
    }

    .filter-group {
      display: flex;
      flex-direction: column;
      min-width: 140px;
    }

    .filter-group label {
      font-size: .75rem;
      font-weight: 600;
      color: #004aad;
      margin-bottom: 4px;
    }

    .filter-group input[type="date"] {
      font-size: .8rem;
      padding: 7px 9px;
      border-radius: 8px;
      border: 1px solid #ccc;
      outline: none;
      transition: 0.2s;
      font-family: inherit;
      background: #fff;
      min-height: 34px;
    }

    .filter-group input[type="date"]:focus {
      border-color: #007bff;
      box-shadow: 0 0 6px rgba(0,123,255,0.3);
    }

    .filter-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }

    .btn-filter {
      background: #007bff;
      color: #fff;
      border: none;
      border-radius: 8px;
      padding: 8px 12px;
      font-size: .8rem;
      font-weight: 500;
      cursor: pointer;
      line-height: 1.3;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      box-shadow: 0 10px 20px rgba(0,123,255,0.3);
      transition: all 0.22s ease;
    }
    .btn-filter:hover {
      background: #005fcc;
      box-shadow: 0 14px 28px rgba(0,95,204,0.4);
      transform: translateY(-2px) scale(1.03);
    }

    .btn-reset {
      background: #e0e7ff;
      color: #004aad;
      border: 1px solid rgba(0,74,173,0.15);
      border-radius: 8px;
      padding: 8px 12px;
      font-size: .8rem;
      font-weight: 500;
      cursor: pointer;
      line-height: 1.3;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .btn-reset:hover {
      background: #cdd7ff;
    }

    /* -------------------------------------------------
       HEADER LIST BERITA
       ------------------------------------------------- */
    .list-head {
      margin-bottom: 10px;
    }
    .list-head h3 {
      color: #004aad;
      font-size: .9rem;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 8px;
      line-height: 1.4;
    }
    .list-head p {
      font-size: .7rem;
      color: #555;
      line-height: 1.4;
      margin-top: 2px;
    }

    /* -------------------------------------------------
       LIST BERITA KOMPAK
       ------------------------------------------------- */
    .news-list-compact {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .news-item-row {
      background: #fff;
      border-radius: 12px;
      border: 1px solid rgba(0,0,0,0.03);
      box-shadow: 0 6px 12px rgba(0,0,0,0.05);
      padding: 12px;
      display: grid;
      grid-template-columns: 90px 1fr auto;
      gap: 12px;
      align-items: flex-start;
      transition: box-shadow .2s, transform .2s;
    }

    .news-item-row:hover {
      box-shadow: 0 12px 20px rgba(0,0,0,0.08);
      transform: translateY(-2px);
    }

    /* gambar kecil */
    .thumb-wrap {
      width: 90px;
      height: 70px;
      background: #dbe3ff;
      border-radius: 8px;
      overflow: hidden;
      border: 1px solid rgba(0,0,0,0.07);
      flex-shrink: 0;
    }
    .thumb-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .news-main {
      min-width: 0;
    }

    .news-date-line {
      font-size: .65rem;
      font-weight: 500;
      color: #555;
      background: #eef4ff;
      border: 1px solid rgba(0,74,173,0.15);
      display: inline-block;
      padding: 2px 6px;
      border-radius: 5px;
      line-height: 1.2;
      margin-bottom: 6px;
    }

    .news-title {
      font-size: .85rem;
      font-weight: 600;
      color: #111;
      line-height: 1.4;
      margin-bottom: 4px;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      word-break: break-word;
    }

    .news-excerpt {
      font-size: .7rem;
      line-height: 1.4;
      color: #555;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      text-align: justify;
      word-break: break-word;
    }

    .news-cta {
      display: flex;
      align-items: flex-start;
      justify-content: flex-end;
      min-width: 90px;
    }

    .btn-readmore-small {
      font-size: .7rem;
      font-weight: 500;
      background: #007bff;
      color: #fff;
      text-decoration: none;
      padding: 7px 10px;
      border-radius: 7px;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      line-height: 1.2;
      box-shadow: 0 10px 20px rgba(0,123,255,0.25);
      transition: all 0.22s ease;
      white-space: nowrap;
    }
    .btn-readmore-small:hover {
      background: #005fcc;
      box-shadow: 0 14px 24px rgba(0,95,204,0.35);
      transform: translateY(-2px) scale(1.03);
    }

    @media(max-width:700px){
      .news-item-row {
        grid-template-columns: 80px 1fr;
      }
      .news-cta {
        grid-column: 1 / span 2;
        justify-content: flex-start;
        margin-top: 8px;
      }
    }

    /* -------------------------------------------------
       SIDEBAR PENGUMUMAN / UNGGULAN SAJA
       ------------------------------------------------- */
    .sidebar-col {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .sidebar-card {
      background: #fff;
      border-radius: 16px;
      border: 1px solid rgba(0,0,0,0.03);
      box-shadow: 0 12px 24px rgba(0,0,0,0.07);
      padding: 16px 18px 20px;
    }

    .sidebar-card h4 {
      font-size: .8rem;
      font-weight: 600;
      color: #004aad;
      margin-bottom: 12px;
      display: flex;
      align-items: center;
      gap: 8px;
      line-height: 1.4;
    }

    .featured-list {
      display: grid;
      gap: 12px;
      font-size: .75rem;
    }

    .featured-item {
      background: #fff8e1;
      border: 1px solid rgba(255,193,7,0.35);
      border-radius: 10px;
      box-shadow: 0 10px 20px rgba(255,193,7,0.15);
      padding: 10px 12px;
    }

    .featured-date {
      font-size: .6rem;
      color: #8a5b00;
      font-weight: 500;
      line-height: 1.4;
      margin-bottom: 4px;
      display: block;
    }

    .featured-title {
      font-weight: 600;
      color: #4a3b00;
      line-height: 1.4;
      margin-bottom: 6px;
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
      font-size: .7rem;
    }

    .featured-link {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: .7rem;
      font-weight: 500;
      color: #0055aa;
      text-decoration: none;
      transition: color .25s;
    }

    .featured-link:hover {
      color: #003d80;
      text-decoration: underline;
    }

    /* -------------------------------------------------
       FOOTER sama seperti index
       ------------------------------------------------- */
    .site-footer {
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

    .site-footer p {
      margin: 0;
      font-weight: 500;
      letter-spacing: 0.5px;
    }
  </style>
</head>
<body>

<!-- HEADER (ukuran sama seperti index.php) -->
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

<!-- HERO -->
<section class="hero-berita">
  <h2>
    Berita Desa & Informasi Warga
    <span class="tagline-badge">
      <i class="fas fa-bullhorn"></i> Update Terbaru
    </span>
  </h2>
  <p>
    Semua kegiatan desa, pengumuman resmi, dan dokumentasi program. Gunakan filter tanggal untuk mencari berita lama.
  </p>
</section>

<!-- KONTEN -->
<main class="berita-wrapper-page">

  <!-- KOLOM KIRI: FILTER + LIST BERITA -->
  <section>

    <!-- Filter Tanggal -->
    <form class="filter-bar" method="GET" action="berita.php">
      <div class="filter-group">
        <label for="start">Dari Tanggal</label>
        <input type="date" id="start" name="start" value="<?= htmlspecialchars($startDate) ?>">
      </div>

      <div class="filter-group">
        <label for="end">Sampai Tanggal</label>
        <input type="date" id="end" name="end" value="<?= htmlspecialchars($endDate) ?>">
      </div>

      <div class="filter-actions">
        <button type="submit" class="btn-filter">
          <i class="fas fa-search"></i> Filter
        </button>

        <a href="berita.php" class="btn-reset">
          <i class="fas fa-undo"></i> Reset
        </a>
      </div>
    </form>

    <!-- Judul daftar -->
    <div class="list-head">
      <h3><i class="fas fa-stream"></i> Semua Berita</h3>
      <p>Urut dari yang terbaru</p>
    </div>

    <!-- Daftar berita ringkas -->
    <div class="news-list-compact">
      <?php
      if ($allNews && $allNews->num_rows > 0) {
        while ($row = $allNews->fetch_assoc()) {
          $id     = $row['id'];
          $title  = $row['title'];
          $date   = date('d M Y', strtotime($row['date']));
          $img    = !empty($row['image']) ? "uploads/".$row['image'] : "uploads/default-news.jpg";
          $excerpt = substr(strip_tags($row['content']), 0, 120) . "...";

          echo "
          <article class='news-item-row'>

            <div class='thumb-wrap'>
              <img src='{$img}' alt='".htmlspecialchars($title, ENT_QUOTES)."'>
            </div>

            <div class='news-main'>
              <div class='news-date-line'><i class=\"far fa-calendar-alt\"></i> {$date}</div>
              <div class='news-title'>".htmlspecialchars($title)."</div>
              <div class='news-excerpt'>{$excerpt}</div>
            </div>

            <div class='news-cta'>
              <a class='btn-readmore-small' href='berita-detail.php?id={$id}'>
                Baca <i class=\"fas fa-arrow-right\"></i>
              </a>
            </div>

          </article>";
        }
      } else {
        echo "<p style='font-size:0.8rem;color:#555;'>Tidak ada berita pada rentang tanggal yang dipilih.</p>";
      }
      ?>
    </div>

  </section>

  <!-- KOLOM KANAN: PENGUMUMAN / UNGGULAN -->
  <aside class="sidebar-col">

    <section class="sidebar-card">
      <h4><i class="fas fa-star"></i> Pengumuman / Unggulan</h4>

      <div class="featured-list">
        <?php
        if ($featured && $featured->num_rows > 0) {
          while ($f = $featured->fetch_assoc()) {
            $fid    = $f['id'];
            $ftitle = $f['title'];
            $fdate  = date('d M Y', strtotime($f['date']));

            echo "
            <div class='featured-item'>
              <span class='featured-date'><i class=\"far fa-calendar-alt\"></i> {$fdate}</span>
              <div class='featured-title'>".htmlspecialchars($ftitle)."</div>
              <a class='featured-link' href='berita-detail.php?id={$fid}'>
                Lihat detail <i class='fas fa-arrow-right'></i>
              </a>
            </div>";
          }
        } else {
          echo "<p style='font-size:.7rem;color:#555;line-height:1.5;'>
            Belum ada pengumuman penting ditandai sebagai unggulan.
          </p>";
        }
        ?>
      </div>
    </section>

  </aside>
</main>

<!-- FOOTER (sama seperti index.php) -->
<footer class="site-footer">
  <p>&copy; 2025 Desa Karang Endah | Semua Hak Dilindungi</p>
</footer>

</body>
</html>
