<?php
include 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Desa Karang Endah</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="https://kit.fontawesome.com/a2d9a4a77c.js" crossorigin="anonymous"></script>

  <style>
    /* =========================
       GLOBAL
       ========================= */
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

    /* ===================================================
       PENTING: HEADER TIDAK DIUTAK-ATIK
       =================================================== */

    /* =========================
       HERO SECTION MODERN
       ========================= */
    .hero-modern {
      position: relative;
      background:
        radial-gradient(circle at 20% 20%, rgba(0,0,0,0.4) 0%, rgba(0,0,0,0.8) 70%),
        url('uploads/bg-desa.jpg') center/cover no-repeat;
      color: #fff;
      border-radius: 0 0 30px 30px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.45);
      overflow: hidden;
    }

    .hero-inner {
      max-width: 1250px;
      margin: 0 auto;
      padding: 90px 20px 110px;
      display: grid;
      grid-template-columns: minmax(0,1fr) 320px;
      gap: 30px;
    }

    @media(max-width: 950px){
      .hero-inner {
        grid-template-columns: 1fr;
        padding-bottom: 70px;
      }
    }

    .hero-copy h2 {
      font-size: clamp(2rem, 1.2rem + 1.5vw, 2.5rem);
      font-weight: 700;
      line-height: 1.2;
      color: #fff;
      margin-bottom: 15px;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 10px;
    }

    .desa-badge {
      background: rgba(0,123,255,0.2);
      border: 1px solid rgba(0,123,255,0.6);
      font-size: 0.6em;
      font-weight: 500;
      padding: 4px 10px;
      border-radius: 999px;
      line-height: 1.3;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      color: #fff;
    }

    .hero-copy p {
      color: #e8ecff;
      font-size: 0.95rem;
      line-height: 1.7;
      max-width: 620px;
    }

    .hero-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      margin-top: 24px;
    }

    .btn-main {
      background: #007bff;
      color: #fff;
      text-decoration: none;
      padding: 10px 16px;
      border-radius: 10px;
      font-weight: 500;
      font-size: 0.9rem;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      box-shadow: 0 16px 30px rgba(0,123,255,0.4);
      transition: all 0.25s ease;
    }
    .btn-main:hover {
      background: #005fcc;
      transform: translateY(-2px) scale(1.03);
      box-shadow: 0 20px 34px rgba(0,95,204,0.45);
    }

    .btn-ghost {
      background: rgba(255,255,255,0.12);
      border: 1px solid rgba(255,255,255,0.3);
      color: #fff;
      text-decoration: none;
      padding: 10px 16px;
      border-radius: 10px;
      font-weight: 500;
      font-size: 0.9rem;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      backdrop-filter: blur(5px);
      -webkit-backdrop-filter: blur(5px);
      transition: all 0.25s ease;
    }
    .btn-ghost:hover {
      background: rgba(255,255,255,0.18);
      transform: translateY(-2px) scale(1.03);
    }

    /* Kartu statistik di hero */
    .hero-sidecard {
      background: rgba(255,255,255,0.07);
      border: 1px solid rgba(255,255,255,0.2);
      border-radius: 20px;
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      padding: 20px 24px;
      color: #fff;
      min-height: 200px;
      box-shadow: 0 30px 60px rgba(0,0,0,0.7);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .hero-sidecard h4 {
      font-size: 0.95rem;
      font-weight: 600;
      margin-bottom: 12px;
      display: flex;
      align-items: center;
      gap: 8px;
      color: #fff;
    }
    .hero-sidecard h4 i {
      color: #00d0ff;
    }

    .stat-wrapper {
      display: grid;
      grid-template-columns: repeat(2,1fr);
      gap: 15px;
    }

    .stat-box {
      background: rgba(0,0,0,0.35);
      border: 1px solid rgba(255,255,255,0.15);
      border-radius: 14px;
      padding: 12px 14px;
    }

    .stat-number {
      font-size: 1.2rem;
      font-weight: 600;
      color: #fff;
      line-height: 1.2;
    }

    .stat-label {
      font-size: 0.7rem;
      color: #dbe2ff;
      line-height: 1.4;
    }

    /* =========================
       LAYOUT KONTEN UTAMA
       ========================= */
    .main-wrapper {
      max-width: 1250px;
      margin: 50px auto 80px;
      padding: 0 20px;
      display: grid;
      grid-template-columns: 1fr 320px;
      gap: 30px;
    }

    @media(max-width: 1000px){
      .main-wrapper {
        grid-template-columns: 1fr;
      }
    }

    /* =========================
       BAGIAN BERITA TERBARU
       ========================= */
    .berita-section-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      flex-wrap: wrap;
      margin-bottom: 20px;
    }

    .berita-section-header .left {
      max-width: 80%;
    }

    .berita-section-header h3 {
      color: #004aad;
      font-size: 1.1rem;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 8px;
      line-height: 1.4;
    }

    .berita-section-header p {
      font-size: 0.85rem;
      color: #555;
      line-height: 1.5;
      margin-top: 4px;
    }

    .lihat-semua-link {
      font-size: 0.8rem;
      font-weight: 500;
      color: #007bff;
      text-decoration: none;
      background: #eef4ff;
      border: 1px solid rgba(0,74,173,0.15);
      padding: 6px 10px;
      border-radius: 8px;
      box-shadow: 0 10px 20px rgba(0,74,173,0.15);
      transition: all 0.2s ease;
      white-space: nowrap;
    }
    .lihat-semua-link:hover {
      background: #007bff;
      color: #fff;
      box-shadow: 0 12px 24px rgba(0,123,255,0.4);
    }

    .news-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(min(330px,100%),1fr));
      gap: 24px;
    }

    .news-card {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 16px 30px rgba(0,0,0,0.07);
      border: 1px solid rgba(0,0,0,0.03);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: all 0.25s ease;
      position: relative;
    }

    .news-card:hover {
      transform: translateY(-5px) scale(1.01);
      box-shadow: 0 24px 40px rgba(0,0,0,0.1);
    }

    .news-img-wrapper {
      position: relative;
      width: 100%;
      height: 180px;
      background: #dbe3ff;
      overflow: hidden;
    }

    .news-img-wrapper img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .news-date-badge {
      position: absolute;
      left: 16px;
      top: 16px;
      background: rgba(0,0,0,0.6);
      color: #fff;
      backdrop-filter: blur(6px);
      -webkit-backdrop-filter: blur(6px);
      border: 1px solid rgba(255,255,255,0.3);
      border-radius: 10px;
      padding: 6px 10px;
      font-size: 0.7rem;
      font-weight: 500;
      line-height: 1.2;
      box-shadow: 0 10px 25px rgba(0,0,0,0.5);
    }

    .news-body {
      padding: 18px 20px 20px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .news-body h4 {
      font-size: 1rem;
      font-weight: 600;
      color: #111;
      line-height: 1.4;
      margin-bottom: 8px;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .news-body p {
      font-size: 0.85rem;
      color: #555;
      line-height: 1.5;
      flex: 1;
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
      text-align: justify;
    }

    .news-footer {
      margin-top: 16px;
      display: flex;
      justify-content: flex-end;
    }

    .news-readmore {
      font-size: 0.8rem;
      font-weight: 500;
      background: #007bff;
      color: #fff;
      text-decoration: none;
      padding: 8px 12px;
      border-radius: 8px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      box-shadow: 0 12px 24px rgba(0,123,255,0.3);
      transition: all 0.25s ease;
    }

    .news-readmore:hover {
      background: #005fcc;
      box-shadow: 0 16px 28px rgba(0,95,204,0.4);
      transform: translateY(-2px) scale(1.03);
    }

    /* =========================
       SIDEBAR KANAN
       ========================= */
    .sidebar {
      display: flex;
      flex-direction: column;
      gap: 24px;
    }

    /* Tentang Desa */
    .about-card {
      background: #fff;
      border-radius: 20px;
      border: 1px solid rgba(0,0,0,0.03);
      box-shadow: 0 16px 30px rgba(0,0,0,0.07);
      padding: 20px 24px 24px;
    }

    .about-head {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      margin-bottom: 12px;
    }

    .about-icon {
      width: 42px;
      height: 42px;
      border-radius: 12px;
      background: linear-gradient(135deg,#eef7ff 0%,#dbeaff 100%);
      color: #004aad;
      border: 1px solid rgba(0,74,173,0.15);
      box-shadow: 0 10px 20px rgba(0,74,173,0.15);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1rem;
      flex-shrink: 0;
    }

    .about-head h4 {
      font-size: 0.95rem;
      font-weight: 600;
      color: #004aad;
      line-height: 1.4;
    }

    .about-body p {
      font-size: 0.85rem;
      color: #444;
      line-height: 1.6;
      text-align: justify;
    }

    .about-body .link-profil {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 0.8rem;
      font-weight: 500;
      background: #007bff;
      color: #fff;
      text-decoration: none;
      padding: 8px 12px;
      border-radius: 8px;
      margin-top: 14px;
      box-shadow: 0 12px 24px rgba(0,123,255,0.3);
      transition: all 0.25s ease;
    }

    .about-body .link-profil:hover {
      background: #005fcc;
      box-shadow: 0 16px 28px rgba(0,95,204,0.4);
      transform: translateY(-2px) scale(1.03);
    }

    /* Kontak / Layanan Cepat */
    .service-card {
      background: linear-gradient(135deg,#004aad 0%,#007bff 100%);
      color: #fff;
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(0,74,173,0.4);
      padding: 20px 24px 24px;
      position: relative;
      overflow: hidden;
    }

    .service-card::after {
      content: "";
      position: absolute;
      right: -40px;
      bottom: -40px;
      width: 150px;
      height: 150px;
      background: radial-gradient(circle, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0) 70%);
      filter: blur(10px);
      opacity: 0.5;
    }

    .service-card h4 {
      font-size: 0.95rem;
      font-weight: 600;
      margin-bottom: 12px;
      display: flex;
      align-items: center;
      gap: 8px;
      line-height: 1.4;
      color: #fff;
    }

    .service-card h4 i {
      width: 30px;
      height: 30px;
      border-radius: 10px;
      background: rgba(255,255,255,0.15);
      backdrop-filter: blur(6px);
      -webkit-backdrop-filter: blur(6px);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.8rem;
      font-weight: 500;
      border: 1px solid rgba(255,255,255,0.3);
      box-shadow: 0 10px 25px rgba(0,0,0,0.4);
      color: #fff;
    }

    .service-body {
      font-size: 0.8rem;
      line-height: 1.6;
      color: #e6eeff;
    }

    .service-body .row {
      margin-bottom: 10px;
    }

    .service-body .label {
      font-weight: 500;
      color: #fff;
      display: block;
    }

    .service-body .val {
      color: #e6eeff;
    }

    .service-contact-btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      color: #004aad;
      background: #fff;
      font-weight: 600;
      font-size: 0.8rem;
      padding: 8px 12px;
      border-radius: 8px;
      text-decoration: none;
      margin-top: 16px;
      box-shadow: 0 16px 28px rgba(0,0,0,0.25);
      transition: all 0.2s ease;
    }
    .service-contact-btn:hover {
      transform: translateY(-2px) scale(1.03);
      box-shadow: 0 20px 34px rgba(0,0,0,0.35);
    }

    /* =========================
       FOOTER
       ========================= */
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

    .site-footer .footer-links {
      margin-top: 15px;
    }

    .site-footer .footer-links a {
      color: #fff;
      margin: 0 10px;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s;
    }

    .site-footer .footer-links a:hover {
      color: #00bfff;
    }
  </style>
</head>
<body>

<!-- =========================
     HEADER (TIDAK DIUBAH)
     ========================= -->
<header>
  <div class="nav">
    <div class="logo">
      <img src="uploads/unnamed.png" alt="Logo Desa">
      <h1>Desa Karang Endah</h1>
    </div>
    <div class="nav-links">
      <a href="index.php" class="active">Beranda</a>
      <a href="profil.php">Profil</a>
      <a href="berita.php">Berita</a>
      <a href="kontak.php">Kontak</a>
    </div>
  </div>
</header>

<!-- =========================
     HERO MODERN
     ========================= -->
<section class="hero-modern">
  <div class="hero-inner">

    <div class="hero-copy">
      <h2>
        Selamat Datang di Desa Karang Endah
        <span class="desa-badge">
          <i class="fas fa-check-circle"></i> Transparan & Melayani
        </span>
      </h2>
      <p>
        Desa yang maju, bersih, dan berdaya. Kami mendorong pelayanan publik yang ramah warga,
        pengembangan ekonomi lokal, dan pelestarian nilai gotong royong.
      </p>

      <div class="hero-actions">
        <a class="btn-main" href="profil.php">
          <i class="fas fa-info-circle"></i>
          Profil Desa
        </a>
        <a class="btn-ghost" href="kontak.php">
          <i class="fas fa-phone-alt"></i>
          Hubungi Kantor Desa
        </a>
      </div>
    </div>

    <div class="hero-sidecard">
      <h4><i class="fas fa-chart-line"></i> Data Singkat Desa</h4>
      <div class="stat-wrapper">
        <div class="stat-box">
          <div class="stat-number">3.214</div>
          <div class="stat-label">Jumlah Penduduk</div>
        </div>
        <div class="stat-box">
          <div class="stat-number">5</div>
          <div class="stat-label">Dusun / RW</div>
        </div>
        <div class="stat-box">
          <div class="stat-number">+70%</div>
          <div class="stat-label">Mata Pencaharian<br>Pertanian</div>
        </div>
        <div class="stat-box">
          <div class="stat-number">4</div>
          <div class="stat-label">Destinasi Wisata Alam</div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- =========================
     KONTEN UTAMA: BERITA & SIDEBAR
     ========================= -->
<main class="main-wrapper">

  <!-- ===== KIRI: BERITA TERBARU ===== -->
  <section class="berita-wrapper">
    <div class="berita-section-header">
      <div class="left">
        <h3><i class="fas fa-newspaper"></i> Berita Terbaru</h3>
        <p>Info kegiatan desa, pengumuman penting, dan program pembangunan.</p>
      </div>
      <a href="berita.php" class="lihat-semua-link">
        Lihat Semua
      </a>
    </div>

    <div class="news-grid">
      <?php
      // 1. coba ambil berita unggulan (is_featured = 1) maksimal 3
      $result = $conn->query("
        SELECT id, title, content, image, date
        FROM news
        WHERE is_featured = 1
        ORDER BY date DESC
        LIMIT 3
      ");

      // 2. jika belum ada yang ditandai unggulan, fallback ke berita terbaru biasa
      if (!$result || $result->num_rows === 0) {
        $result = $conn->query("
          SELECT id, title, content, image, date
          FROM news
          ORDER BY date DESC
          LIMIT 3
        ");
      }

      if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          $id     = $row['id'];
          $title  = $row['title'];
          $date   = date('d M Y', strtotime($row['date']));
          $img    = !empty($row['image']) ? "uploads/".$row['image'] : "uploads/default-news.jpg";
          $excerpt = substr(strip_tags($row['content']), 0, 150) . "...";

          echo "
          <article class='news-card'>
            <div class='news-img-wrapper'>
              <img src='{$img}' alt='".htmlspecialchars($title, ENT_QUOTES)."' />
              <div class='news-date-badge'>{$date}</div>
            </div>
            <div class='news-body'>
              <h4>{$title}</h4>
              <p>{$excerpt}</p>
              <div class='news-footer'>
                <a class='news-readmore' href='berita-detail.php?id={$id}'>
                  Baca Selengkapnya <i class=\"fas fa-arrow-right\"></i>
                </a>
              </div>
            </div>
          </article>
          ";
        }
      } else {
        echo "<p style='font-size:0.9rem;color:#555;'>Belum ada berita terbaru.</p>";
      }
      ?>
    </div>
  </section>

  <!-- ===== KANAN: SIDEBAR ===== -->
  <aside class="sidebar">

    <!-- Tentang Desa -->
    <section class="about-card">
      <div class="about-head">
        <div class="about-icon"><i class="fas fa-map-marked-alt"></i></div>
        <div>
          <h4>Desa Karang Endah</h4>
        </div>
      </div>
      <div class="about-body">
        <p>
          Karang Endah adalah desa dengan potensi pertanian, peternakan, dan wisata alam.
          Masyarakat hidup dalam semangat gotong royong, saling menjaga satu sama lain,
          dan aktif dalam pembangunan desa.
        </p>
        <a class="link-profil" href="profil.php">
          Lihat Profil Desa <i class="fas fa-arrow-right"></i>
        </a>
      </div>
    </section>

    <!-- Layanan / Kontak -->
    <section class="service-card">
      <h4>
        <i class="fas fa-headset"></i>
        Layanan & Kontak Desa
      </h4>
      <div class="service-body">
        <div class="row">
          <span class="label">Telepon Kantor</span>
          <span class="val">0812-xxxx-xxxx</span>
        </div>
        <div class="row">
          <span class="label">Jam Pelayanan</span>
          <span class="val">Senin - Jumat<br>08.00 - 15.00 WIB</span>
        </div>
        <div class="row">
          <span class="label">Alamat Kantor</span>
          <span class="val">Balai Desa Karang Endah</span>
        </div>
      </div>
      <a class="service-contact-btn" href="kontak.php">
        <i class="fas fa-envelope"></i>
        Kirim Pesan / Aduan
      </a>
    </section>

  </aside>
</main>

<!-- =========================
     FOOTER
     ========================= -->
<footer class="site-footer">
  <p>&copy; 2025 Desa Karang Endah | Semua Hak Dilindungi</p>
</footer>

</body>
</html>
