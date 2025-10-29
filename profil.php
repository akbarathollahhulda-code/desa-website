<?php include 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Profil Desa Karang Endah</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="https://kit.fontawesome.com/a2d9a4a77c.js" crossorigin="anonymous"></script>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      background: #f6f9ff;
      color: #333;
      overflow-x: hidden;
    }

    /* =========================
       HEADER (tetap)
       ========================= */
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
    header:hover {
  box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    .nav {
  display: flex;
  justify-content: space-between;
  align-items: center;
  width: 90%;
  max-width: 1200px;
  margin: auto;
  padding: 18px 0;
  animation: fadeDown 1s ease;
  }
  @keyframes fadeDown {
  from { opacity: 0; transform: translateY(-25px); }
  to { opacity: 1; transform: translateY(0); }
}

    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .logo img {
      width: 60px;
      height: auto;
      transition: all 0.3s ease;
    }

    .logo img:hover {
      transform: rotate(5deg) scale(1.05);
    }

    .nav-links a {    
      text-decoration: none;
      color: #004aad;
      margin-left: 25px;
      font-weight: 500;
      transition: color 0.3s;
    }

    

    /* =========================
       HERO SECTION (baru)
       ========================= */
    .hero-wrapper {
      position: relative;
      width: 100%;
      border-radius: 0 0 30px 30px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      background: radial-gradient(circle at 20% 20%, rgba(0,0,0,0.4) 0%, rgba(0,0,0,0.7) 80%), url('uploads/desa2.jpg') center/cover no-repeat;
      color: #fff;
      isolation: isolate;
    }

    .hero-inner {
      max-width: 1200px;
      margin: 0 auto;
      padding: 90px 20px 110px;
      display: grid;
      grid-template-columns: minmax(0,1fr) 320px;
      gap: 30px;
    }

    @media(max-width: 900px){
      .hero-inner {
        grid-template-columns: 1fr;
        padding-bottom: 60px;
      }
    }

    .hero-text h2 {
      font-size: clamp(2rem, 1.2rem + 1.5vw, 2.5rem);
      font-weight: 700;
      line-height: 1.2;
      margin-bottom: 15px;
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
    }

    .hero-text h2 .badge-desa {
      background: rgba(0,123,255,0.2);
      border: 1px solid rgba(0,123,255,0.6);
      font-size: 0.6em;
      font-weight: 500;
      padding: 4px 10px;
      border-radius: 999px;
      line-height: 1.3;
      display: inline-block;
    }

    .hero-text p.desc {
      color: #e8ecff;
      font-size: 0.95rem;
      line-height: 1.7;
      max-width: 600px;
    }

    .hero-quickinfo {
      background: rgba(255,255,255,0.08);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border-radius: 20px;
      border: 1px solid rgba(255,255,255,0.2);
      box-shadow: 0 20px 40px rgba(0,0,0,0.6);
      padding: 20px 24px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      min-height: 180px;
    }

    .hero-quickinfo h4 {
      font-size: 1rem;
      font-weight: 600;
      color: #fff;
      margin-bottom: 12px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .hero-quickinfo h4 i {
      color: #00d0ff;
    }

    .quick-stats {
      display: grid;
      grid-template-columns: repeat(2,1fr);
      gap: 15px;
    }

    .stat-box {
      background: rgba(0,0,0,0.35);
      border: 1px solid rgba(255,255,255,0.15);
      border-radius: 14px;
      padding: 12px 14px;
      text-align: left;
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
       SECTION WRAPPER
       ========================= */
    .page-wrapper {
      max-width: 1300px;
      margin: 50px auto 80px;
      padding: 0 20px;
      display: grid;
      grid-template-columns: 1fr 320px;
      gap: 30px;
    }

    @media(max-width: 1024px){
      .page-wrapper {
        grid-template-columns: 1fr;
      }
    }

    /* =========================
       GRID KONTEN PROFIL (kiri)
       ========================= */
    .profil-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(min(320px,100%),1fr));
      gap: 25px;
    }

    .profil-card {
      position: relative;
      background: #fff;
      border-radius: 20px;
      padding: 24px 24px 22px 24px;
      box-shadow: 0 16px 30px rgba(0,0,0,0.07);
      border: 1px solid rgba(0,0,0,0.03);
      transition: all 0.25s ease;
      overflow: hidden;
    }

    .profil-card:hover {
      transform: translateY(-6px) scale(1.01);
      box-shadow: 0 24px 40px rgba(0,0,0,0.1);
    }

    /* garis aksen kiri */
    .profil-card::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 6px;
      height: 100%;
      background: linear-gradient(180deg, #00bfff, #0077ff);
      border-radius: 0 10px 10px 0;
    }

    /* icon bulat */
    .icon-circle {
      width: 42px;
      height: 42px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.1rem;
      background: linear-gradient(135deg,#eef7ff 0%,#dbeaff 100%);
      color: #004aad;
      box-shadow: 0 10px 20px rgba(0,74,173,0.15);
      border: 1px solid rgba(0,74,173,0.15);
      flex-shrink: 0;
    }

    .profil-head {
      display: flex;
      align-items: flex-start;
      gap: 14px;
      margin-bottom: 12px;
    }

    .profil-head .title-wrap h3 {
      color: #004aad;
      font-size: 1.05rem;
      font-weight: 600;
      line-height: 1.4;
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      align-items: center;
    }

    .profil-head .title-wrap .mini-label {
      background: #eef4ff;
      color: #004aad;
      border: 1px solid rgba(0,74,173,0.15);
      padding: 2px 8px;
      font-size: 0.65rem;
      border-radius: 999px;
      font-weight: 500;
      line-height: 1.4;
    }

    .profil-card p {
      line-height: 1.7;
      text-align: justify;
      font-size: 0.9rem;
      color: #444;
    }

    .read-more {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: #007bff;
      color: #fff;
      padding: 8px 14px;
      border-radius: 10px;
      text-decoration: none;
      margin-top: 16px;
      font-weight: 500;
      font-size: 0.8rem;
      line-height: 1.3;
      box-shadow: 0 12px 24px rgba(0,123,255,0.3);
      transition: all 0.25s ease;
    }

    .read-more i {
      font-size: 0.8rem;
    }

    .read-more:hover {
      background: #005fcc;
      transform: translateY(-2px) scale(1.03);
      box-shadow: 0 16px 28px rgba(0,95,204,0.4);
    }

    /* =========================
       SIDEBAR (kanan)
       ========================= */
    .sidebar-wrapper {
      display: flex;
      flex-direction: column;
      gap: 25px;
    }

    /* Kartu data singkat desa */
    .desa-card {
      background: #fff;
      border-radius: 20px;
      border: 1px solid rgba(0,0,0,0.03);
      box-shadow: 0 16px 30px rgba(0,0,0,0.07);
      padding: 24px 24px 18px;
    }

    .desa-card-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 16px;
    }

    .desa-card-header h4 {
      font-size: 0.95rem;
      font-weight: 600;
      color: #004aad;
      display: flex;
      align-items: center;
      gap: 8px;
      line-height: 1.4;
    }

    .desa-card-header h4 i {
      background: #eef4ff;
      border: 1px solid rgba(0,74,173,0.15);
      color: #004aad;
      font-size: 0.8rem;
      border-radius: 8px;
      width: 28px;
      height: 28px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .desa-card-body ul {
      list-style: none;
      font-size: 0.85rem;
      line-height: 1.6;
      color: #444;
    }

    .desa-card-body ul li {
      display: flex;
      justify-content: space-between;
      padding: 8px 0;
      border-bottom: 1px dashed rgba(0,0,0,0.07);
    }

    .desa-card-body ul li:last-child {
      border-bottom: 0;
    }

    .desa-label {
      font-weight: 500;
      color: #555;
    }

    .desa-value {
      font-weight: 600;
      color: #111;
    }

    /* Card visi misi */
    .visi-card {
      background: linear-gradient(135deg,#004aad 0%,#007bff 100%);
      color: #fff;
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(0,74,173,0.4);
      padding: 24px;
      position: relative;
      overflow: hidden;
    }

    .visi-card::after {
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

    .visi-card h4 {
      font-size: 0.95rem;
      font-weight: 600;
      color: #fff;
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 14px;
      line-height: 1.4;
    }

    .visi-card h4 i {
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
    }

    .visi-card p {
      font-size: 0.85rem;
      line-height: 1.6;
      color: #e6eeff;
      margin-bottom: 12px;
    }

    .visi-list {
      font-size: 0.8rem;
      line-height: 1.5;
      color: #fff;
      padding-left: 18px;
    }

    .visi-list li {
      margin-bottom: 6px;
    }

    /* =========================
       FOOTER (tetap)
       ========================= */
    .site-footer {
      background: #0055aa;
      color: white;
      text-align: center;
      padding: 40px 20px;
      border-top-left-radius: 20px;
      border-top-right-radius: 20px;
      margin-top: 80px;
      box-shadow: 0 -4px 12px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<!-- HEADER (tetap sama) -->
<header>
  <div class="logo">
    <img src="uploads/unnamed.png" alt="Logo Desa">
    <h1>Desa Karang Endah</h1>
  </div>
  <div class="nav-links">
    <a href="index.php">Beranda</a>
    <a href="profil.php" class="active">Profil</a>
    <a href="berita.php">Berita</a>
    <a href="kontak.php">Kontak</a>
  </div>
</header>

<!-- HERO BARU -->
<section class="hero-wrapper">
  <div class="hero-inner">

    <div class="hero-text">
      <h2>
        Profil Desa Karang Endah
        <span class="badge-desa"><i class="fas fa-shield-alt"></i> Transparan & Melayani</span>
      </h2>
      <p class="desc">
        Menyajikan sejarah, karakter masyarakat, potensi unggulan, serta arah pembangunan Desa Karang Endah.
        Kami berkomitmen pada pelayanan publik yang ramah, akuntabel, dan berkelanjutan.
      </p>
    </div>

    <div class="hero-quickinfo">
      <h4><i class="fas fa-chart-line"></i> Data Singkat Desa</h4>

      <div class="quick-stats">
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

<!-- KONTEN + SIDEBAR -->
<main class="page-wrapper">

  <!-- GRID KONTEN UTAMA -->
  <section class="profil-grid">

    <!-- Sambutan Kepala Desa -->
    <article class="profil-card">
      <div class="profil-head">
        <div class="icon-circle"><i class="fas fa-user-tie"></i></div>
        <div class="title-wrap">
          <h3>Sambutan Kepala Desa <span class="mini-label">Kepemimpinan</span></h3>
        </div>
      </div>
      <p>
        Selamat datang di situs resmi Desa Karang Endah. Kami berupaya menghadirkan pemerintahan desa
        yang transparan, partisipatif, dan berpihak pada kesejahteraan masyarakat. Semoga informasi
        di halaman ini bermanfaat bagi warga, mitra pembangunan, dan tamu yang berkunjung.
      </p>
      <a href="sambutan.php" class="read-more">
        Baca Selengkapnya <i class="fas fa-arrow-right"></i>
      </a>
    </article>

    <!-- Profil Wilayah -->
    <article class="profil-card">
      <div class="profil-head">
        <div class="icon-circle"><i class="fas fa-map-marked-alt"></i></div>
        <div class="title-wrap">
          <h3>Profil Wilayah <span class="mini-label">Geografis</span></h3>
        </div>
      </div>
      <p>
        Karang Endah berada di wilayah strategis dengan kontur lahan subur dan akses jalan yang
        mulai berkembang. Potensi pertanian padi, sayuran, serta wisata alam berbasis sungai dan
        perbukitan menjadi kekuatan utama desa ini.
      </p>
      <a href="profil-wilayah.php" class="read-more">
        Baca Selengkapnya <i class="fas fa-arrow-right"></i>
      </a>
    </article>

    <!-- Profil Masyarakat -->
    <article class="profil-card">
      <div class="profil-head">
        <div class="icon-circle"><i class="fas fa-users"></i></div>
        <div class="title-wrap">
          <h3>Profil Masyarakat <span class="mini-label">Sosial</span></h3>
        </div>
      </div>
      <p>
        Warga hidup dengan semangat gotong royong, adat kekeluargaan yang kuat, dan tingkat partisipasi
        tinggi dalam kegiatan kemasyarakatan seperti ronda malam, kerja bakti, dan posyandu.
      </p>
      <a href="profil-masyarakat.php" class="read-more">
        Baca Selengkapnya <i class="fas fa-arrow-right"></i>
      </a>
    </article>

    <!-- Potensi Unggulan -->
    <article class="profil-card">
      <div class="profil-head">
        <div class="icon-circle"><i class="fas fa-seedling"></i></div>
        <div class="title-wrap">
          <h3>Potensi Unggulan <span class="mini-label">Ekonomi</span></h3>
        </div>
      </div>
      <p>
        Pertanian, peternakan rakyat, serta pariwisata alam menjadi sektor andalan.
        Produk hasil tani lokal serta kuliner khas desa memiliki peluang besar untuk
        dikembangkan sebagai UMKM berdaya saing.
      </p>
      <a href="potensi.php" class="read-more">
        Baca Selengkapnya <i class="fas fa-arrow-right"></i>
      </a>
    </article>

    <!-- Sejarah Singkat -->
    <article class="profil-card">
      <div class="profil-head">
        <div class="icon-circle"><i class="fas fa-history"></i></div>
        <div class="title-wrap">
          <h3>Sejarah Singkat <span class="mini-label">Asal Usul</span></h3>
        </div>
      </div>
      <p>
        Desa Karang Endah berdiri sejak era pemerintahan kolonial dan tumbuh sebagai
        pemukiman agraris. Dari masa ke masa, desa terus berkembang melalui semangat
        swadaya masyarakat dan kemandirian ekonomi.
      </p>
      <a href="sejarah.php" class="read-more">
        Baca Selengkapnya <i class="fas fa-arrow-right"></i>
      </a>
    </article>

    <!-- Motto Desa -->
    <article class="profil-card">
      <div class="profil-head">
        <div class="icon-circle"><i class="fas fa-quote-left"></i></div>
        <div class="title-wrap">
          <h3>Motto Desa <span class="mini-label">Identitas</span></h3>
        </div>
      </div>
      <p style="text-align:center; font-size:0.95rem; font-weight:500; color:#004aad;">
        "Bersatu, Maju, dan Sejahtera untuk Karang Endah yang Lebih Baik."
      </p>
      <a href="motto.php" class="read-more" style="margin-left:auto; margin-right:auto;">
        Baca Selengkapnya <i class="fas fa-arrow-right"></i>
      </a>
    </article>

  </section>

  <!-- SIDEBAR -->
  <aside class="sidebar-wrapper">

    <!-- Data Singkat Desa -->
    <div class="desa-card">
      <div class="desa-card-header">
        <h4><i class="fas fa-info-circle"></i> Informasi Administratif</h4>
      </div>
      <div class="desa-card-body">
        <ul>
          <li>
            <span class="desa-label">Kecamatan</span>
            <span class="desa-value">[Nama Kecamatan]</span>
          </li>
          <li>
            <span class="desa-label">Kabupaten</span>
            <span class="desa-value">[Nama Kabupaten]</span>
          </li>
          <li>
            <span class="desa-label">Provinsi</span>
            <span class="desa-value">[Nama Provinsi]</span>
          </li>
          <li>
            <span class="desa-label">Kode Pos</span>
            <span class="desa-value">[Kode Pos]</span>
          </li>
          <li>
            <span class="desa-label">Kategori</span>
            <span class="desa-value">Desa</span>
          </li>
        </ul>
      </div>
    </div>

    <!-- Visi & Misi -->
    <div class="visi-card">
      <h4>
        <i class="fas fa-bullseye"></i>
        Visi & Misi Desa
      </h4>
      <p>
        Mewujudkan Karang Endah yang maju, sejahtera, ramah lingkungan,
        dan berdaya saing melalui gotong royong serta pelayanan publik yang profesional.
      </p>
      <ul class="visi-list">
        <li>Meningkatkan kualitas SDM dan pendidikan warga.</li>
        <li>Mendorong kemandirian ekonomi desa berbasis potensi lokal.</li>
        <li>Memperkuat pembangunan infrastruktur secara merata.</li>
        <li>Menjaga nilai budaya, kekeluargaan, dan keamanan lingkungan.</li>
      </ul>
    </div>

  </aside>

</main>

<!-- FOOTER (tetap sama) -->
<footer class="site-footer">
  <p>&copy; 2025 Desa Karang Endah | Semua Hak Dilindungi</p>
</footer>

</body>
</html>
