<?php
include '../includes/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Sambutan Kepala Desa - Desa Karang Endah</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: #f4f8ff;
      color: #333;
    }

    header {
      background: #0055aa;
      color: white;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }

    .nav {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 40px;
      flex-wrap: wrap;
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .logo img {
      width: 50px;
      height: 50px;
      border-radius: 50%;
    }

    .logo h1 {
      font-size: 20px;
      margin: 0;
      letter-spacing: 1px;
    }

    .nav-links {
      display: flex;
      gap: 25px;
      align-items: center;
    }

    .nav-links a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      padding: 6px 10px;
      transition: 0.3s;
    }

    .nav-links a:hover {
      color: #00bfff;
    }

    .dropdown {
      position: relative;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      background-color: #0077ff;
      min-width: 220px;
      border-radius: 8px;
      z-index: 100;
      top: 100%;
      left: 0;
      box-shadow: 0 5px 10px rgba(0,0,0,0.15);
      overflow: hidden;
    }

    .dropdown-content a {
      color: #fff;
      padding: 12px 16px;
      text-decoration: none;
      display: block;
      transition: background 0.3s;
    }

    .dropdown-content a:hover {
      background-color: #005fc7;
    }

    .dropdown:hover .dropdown-content {
      display: block;
    }

    .hero {
      background: linear-gradient(rgba(0, 85, 170, 0.7), rgba(0, 85, 170, 0.7)),
                  url('../uploads/bg-desa.jpg') center/cover no-repeat;
      color: white;
      text-align: center;
      padding: 100px 20px;
    }

    .hero h2 {
      font-size: 2.5em;
      margin-bottom: 10px;
    }

    .content {
      max-width: 1000px;
      margin: 60px auto;
      background: white;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.05);
      padding: 40px 30px;
      line-height: 1.8;
      animation: fadeIn 0.6s ease-in;
    }

    .content h2 {
      color: #0055aa;
      text-align: center;
      margin-bottom: 20px;
    }

    .content img {
      display: block;
      width: 200px;
      height: 200px;
      border-radius: 50%;
      margin: 0 auto 20px;
      object-fit: cover;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .content p {
      text-align: justify;
      margin-bottom: 15px;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }

    /* ===== FOOTER ===== */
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

<!-- ===== HEADER ===== -->
<header>
  <div class="nav">
    <div class="logo">
      <img src="../uploads/unnamed.png" alt="Logo Desa">
      <h1>Desa Karang Endah</h1>
    </div>
    <div class="nav-links">
      <a href="../index.php">Beranda</a>
      <div class="dropdown">
        <a href="../profil.php" class="active">Profil Desa</a>
        <div class="dropdown-content">
          <a href="sambutan.php">Sambutan Kepala Desa</a>
          <a href="wilayah.php">Profil Wilayah Desa</a>
          <a href="masyarakat.php">Profil Masyarakat Desa</a>
          <a href="potensi.php">Profil Potensi Desa</a>
          <a href="sejarah.php">Sejarah Desa</a>
          <a href="motto.php">Motto</a>
        </div>
      </div>
      <a href="../berita.php">Berita</a>
      <a href="../kontak.php">Kontak</a>
    </div>
  </div>
</header>

<!-- ===== HERO ===== -->
<section class="hero">
  <h2>Sambutan Kepala Desa</h2>
  <p>Pesan dan harapan dari Kepala Desa Karang Endah untuk seluruh masyarakat.</p>
</section>

<!-- ===== CONTENT ===== -->
<section class="content">
  <img src="../uploads/kepala-desa.jpg" alt="Kepala Desa">
  <h2>Sambutan Kepala Desa</h2>
  <p>Assalamualaikum warahmatullahi wabarakatuh,</p>
  <p>
    Puji syukur kita panjatkan ke hadirat Allah SWT atas rahmat dan karunia-Nya, sehingga kita dapat terus melanjutkan pembangunan Desa Karang Endah dengan semangat kebersamaan.
  </p>
  <p>
    Melalui website resmi ini, kami berkomitmen untuk menghadirkan informasi yang transparan, cepat, dan mudah diakses oleh seluruh masyarakat.
    Kami berharap website ini dapat menjadi sarana komunikasi antara pemerintah desa dan warga, serta memperkuat partisipasi masyarakat dalam pembangunan desa.
  </p>
  <p>
    Mari kita bersama-sama membangun Desa Karang Endah menjadi desa yang mandiri, berdaya saing, dan sejahtera.
  </p>
  <p>
    Wassalamualaikum warahmatullahi wabarakatuh.
  </p>

  <p style="text-align:right; margin-top:30px;">
    <strong>Kepala Desa Karang Endah</strong><br>
    <em>(Nama Kepala Desa)</em>
  </p>
</section>

<!-- ===== FOOTER ===== -->
<footer class="site-footer">
  <p>&copy; 2025 Desa Karang Endah | Semua Hak Dilindungi</p>
</footer>

</body>
</html>
