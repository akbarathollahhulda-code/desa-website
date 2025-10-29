<?php
include 'includes/config.php'; // pastikan koneksi database benar

if (isset($_POST['kirim'])) {
  $nama  = trim($_POST['nama']);
  $email = trim($_POST['email']);
  $pesan = trim($_POST['pesan']);

  if ($nama !== "" && $email !== "" && $pesan !== "") {
    $stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama, $email, $pesan);

    if ($stmt->execute()) {
      echo "<script>
        alert('Terima kasih, $nama! Pesan Anda telah dikirim.');
        window.location='kontak.php';
      </script>";
      exit;
    } else {
      echo "<script>alert('Terjadi kesalahan: " . $stmt->error . "');</script>";
    }

    $stmt->close();
  } else {
    echo "<script>alert('Semua kolom wajib diisi.');</script>";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kontak Desa Karang Endah</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a2d9d6c56e.js" crossorigin="anonymous"></script>

  <style>
    /* ========== PENTING ==========
       Header & footer TIDAK diubah di sini
       ================================= */

    body {
      background: #f6f9ff;
      color: #333;
      font-family: "Poppins", sans-serif;
      overflow-x: hidden;
      margin: 0;
    }

    /* =========================
       WRAPPER UTAMA HALAMAN
       ========================= */
    .page-contact-wrapper {
      max-width: 1200px;
      margin: 60px auto 80px;
      padding: 0 20px;
      display: grid;
      grid-template-columns: 1fr;
      gap: 30px;
    }

    /* =========================
       CARD UTAMA (INFO + FORM)
       ========================= */
    .contact-card {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 24px 40px rgba(0,0,0,0.08);
      border: 1px solid rgba(0,0,0,0.03);
      padding: 30px 30px 35px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 30px;
      position: relative;
      overflow: hidden;
    }

    /* ornamen blur lembut di pojok */
    .contact-card::after {
      content: "";
      position: absolute;
      right: -60px;
      bottom: -60px;
      width: 200px;
      height: 200px;
      background: radial-gradient(circle, rgba(0,123,255,0.18) 0%, rgba(0,123,255,0) 70%);
      filter: blur(10px);
    }

    @media(max-width: 850px){
      .contact-card {
        grid-template-columns: 1fr;
        padding: 25px 20px 30px;
      }
    }

    /* =========================
       JUDUL HALAMAN
       ========================= */
    .contact-header {
      grid-column: 1 / -1;
      text-align: center;
      margin-bottom: 10px;
      position: relative;
      z-index: 2;
    }

    .contact-title {
      font-size: 1.4rem;
      font-weight: 600;
      color: #0055aa;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      line-height: 1.3;
    }

    .contact-title .badge-kontak {
      background: #eef4ff;
      color: #004aad;
      border: 1px solid rgba(0,74,173,0.15);
      padding: 4px 10px;
      font-size: 0.7rem;
      font-weight: 500;
      border-radius: 999px;
      line-height: 1.4;
      box-shadow: 0 10px 20px rgba(0,74,173,0.15);
    }

    .contact-desc {
      font-size: .9rem;
      color: #555;
      line-height: 1.6;
      margin-top: 8px;
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
    }

    /* =========================
       KOLOM KIRI: INFO DESA
       ========================= */
    .info-box-wrapper {
      display: flex;
      flex-direction: column;
      gap: 20px;
      position: relative;
      z-index: 2;
    }

    /* kartu info 1: kontak desa */
    .info-card {
      background: #f9fbff;
      border: 1px solid rgba(0,74,173,0.08);
      border-radius: 16px;
      box-shadow: 0 16px 30px rgba(0,74,173,0.08);
      padding: 20px 20px 18px;
    }

    .info-card-header {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      margin-bottom: 12px;
    }

    .info-icon-circle {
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

    .info-card-header h3 {
      font-size: .95rem;
      font-weight: 600;
      color: #004aad;
      line-height: 1.4;
      margin: 0;
    }

    .info-list {
      font-size: .85rem;
      line-height: 1.6;
      color: #444;
      display: grid;
      gap: 12px;
    }

    .info-row {
      display: flex;
      align-items: flex-start;
      gap: 10px;
    }

    .info-icon {
      width: 30px;
      height: 30px;
      flex-shrink: 0;
      border-radius: 8px;
      background: #007bff;
      color: #fff;
      font-size: .8rem;
      font-weight: 500;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 12px 24px rgba(0,123,255,0.4);
    }

    .info-text {
      flex: 1;
      font-size: .85rem;
      line-height: 1.5;
      color: #333;
    }

    .info-text .label {
      font-weight: 600;
      color: #111;
      font-size: .8rem;
      line-height: 1.4;
      display: block;
    }

    .info-text .value {
      font-size: .8rem;
      color: #444;
    }

    /* kartu info 2: peta lokasi */
    .map-card {
      background: #fff;
      border-radius: 16px;
      border: 1px solid rgba(0,0,0,0.03);
      box-shadow: 0 16px 30px rgba(0,0,0,0.07);
      overflow: hidden;
    }

    .map-head {
      padding: 16px 20px;
      border-bottom: 1px solid rgba(0,0,0,0.05);
      display: flex;
      align-items: center;
      gap: 10px;
      color: #004aad;
      font-weight: 600;
      font-size: .9rem;
    }

    .map-head i {
      width: 30px;
      height: 30px;
      border-radius: 8px;
      background: #eef4ff;
      border: 1px solid rgba(0,74,173,0.15);
      color: #004aad;
      font-size: .8rem;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 10px 20px rgba(0,74,173,0.15);
    }

    .map-frame {
      width: 100%;
      height: 250px;
      border: 0;
      display: block;
    }

    @media(max-width: 850px){
      .map-frame {
        height: 220px;
      }
    }

    /* =========================
       KOLOM KANAN: FORM
       ========================= */
    .form-card {
      background: #fff;
      border-radius: 16px;
      border: 1px solid rgba(0,0,0,0.03);
      box-shadow: 0 16px 30px rgba(0,0,0,0.07);
      padding: 20px 20px 24px;
      position: relative;
      z-index: 2;
    }

    .form-head {
      margin-bottom: 15px;
    }

    .form-head h3 {
      font-size: .95rem;
      font-weight: 600;
      color: #004aad;
      line-height: 1.4;
      margin: 0 0 4px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .form-head p {
      font-size: .8rem;
      color: #666;
      line-height: 1.5;
      margin: 0;
    }

    /* floating-ish form style */
    .form-group {
      margin-top: 16px;
      position: relative;
    }

    .form-group label {
      font-size: .8rem;
      font-weight: 600;
      color: #333;
      display: block;
      margin-bottom: 6px;
    }

    .form-input,
    .form-textarea {
      width: 100%;
      border: 1px solid #ccc;
      background: #fff;
      border-radius: 10px;
      font-size: .9rem;
      padding: 12px 14px;
      line-height: 1.4;
      color: #333;
      font-family: inherit;
      transition: 0.3s;
      box-shadow: 0 4px 10px rgba(0,0,0,0.03);
    }

    .form-input:focus,
    .form-textarea:focus {
      border-color: #007bff;
      box-shadow: 0 0 6px rgba(0,123,255,0.3), 0 6px 16px rgba(0,123,255,0.15);
      outline: none;
    }

    .form-textarea {
      min-height: 110px;
      resize: vertical;
    }

    .form-submit-btn {
      width: 100%;
      margin-top: 22px;
      border: none;
      border-radius: 10px;
      background: linear-gradient(to right, #007bff, #00bfff);
      color: #fff;
      font-weight: 600;
      font-size: .9rem;
      line-height: 1.3;
      padding: 12px 16px;
      cursor: pointer;
      box-shadow: 0 16px 32px rgba(0,123,255,0.3);
      transition: all 0.25s ease;
      font-family: inherit;
      display: inline-flex;
      justify-content: center;
      align-items: center;
      gap: 8px;
    }

    .form-submit-btn:hover {
      background: linear-gradient(to right, #0055aa, #007bff);
      box-shadow: 0 20px 36px rgba(0,85,170,0.4);
      transform: translateY(-2px) scale(1.03);
    }

    /* =========================
       FOOTER tetapkan seperti punyamu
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

  <!-- HEADER (tetap, tidak disentuh strukturnya) -->
  <header>
    <div class="nav">
      <div class="logo">
        <img src="uploads/unnamed.png" alt="Logo Desa" style="width:55px;height:55px;border-radius:50%;object-fit:cover;">
        <h1 style="font-size:1.9em;font-weight:700;color:#004aad;text-shadow:0 1px 3px rgba(0,0,0,0.08);">Desa Karang endah</h1>
      </div>
      <div class="nav-links">
        <a href="index.php">Beranda</a>
        <a href="profil.php">Profil</a>
        <a href="berita.php">Berita</a>
        <a href="kontak.php" class="active">Kontak</a>
      </div>
    </div>
  </header>

  <!-- WRAPPER HALAMAN KONTAK -->
  <section class="page-contact-wrapper">

    <!-- CARD UTAMA -->
    <div class="contact-card">

      <!-- HEADER TEXT ATAS -->
      <div class="contact-header">
        <div class="contact-title">
          <i class="fas fa-envelope-open-text" style="color:#007bff;"></i>
          Hubungi Kami
          <span class="badge-kontak">
            Respon Maksimal Jam Kerja
          </span>
        </div>
        <p class="contact-desc">
          Sampaikan kritik, saran, aduan, atau kebutuhan administrasi Anda melalui formulir di bawah.
          Pemerintah Desa berkomitmen memberikan pelayanan yang ramah dan transparan.
        </p>
      </div>

      <!-- KOLOM KIRI: INFO DESA + PETA -->
      <div class="info-box-wrapper">

        <!-- Info Kontak Desa -->
        <div class="info-card">
          <div class="info-card-header">
            <div class="info-icon-circle"><i class="fas fa-building"></i></div>
            <h3>Informasi Desa</h3>
          </div>

          <div class="info-list">
            <div class="info-row">
              <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
              <div class="info-text">
                <span class="label">Alamat</span>
                <span class="value">Jl. Raya Sukamaju No. 45, Kabupaten Sukamakmur</span>
              </div>
            </div>

            <div class="info-row">
              <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
              <div class="info-text">
                <span class="label">Telepon</span>
                <span class="value">(021) 8876 4321</span>
              </div>
            </div>

            <div class="info-row">
              <div class="info-icon"><i class="fas fa-envelope"></i></div>
              <div class="info-text">
                <span class="label">Email Resmi</span>
                <span class="value">desasukamaju@gmail.com</span>
              </div>
            </div>

            <div class="info-row">
              <div class="info-icon"><i class="fas fa-clock"></i></div>
              <div class="info-text">
                <span class="label">Jam Layanan</span>
                <span class="value">Senin - Jumat<br>08.00 - 16.00 WIB</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Peta Lokasi -->
        <div class="map-card">
          <div class="map-head">
            <i class="fas fa-map"></i>
            <span>Lokasi Kantor Desa</span>
          </div>
          <iframe
            class="map-frame"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3958.836592733669!2d107.598!3d-6.915!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e64e46b!2sSukamaju!5e0!3m2!1sid!2sid!4v1698901500000"
            allowfullscreen=""
            loading="lazy"
          ></iframe>
        </div>

      </div>

      <!-- KOLOM KANAN: FORM KONTAK -->
      <div class="form-card">
        <div class="form-head">
          <h3>
            <i class="fas fa-paper-plane" style="color:#007bff;"></i>
            Kirim Pesan
          </h3>
          <p>Masukkan data Anda agar kami bisa merespons dengan cepat.</p>
        </div>

        <form method="post" action="">
          <div class="form-group">
            <label>Nama Lengkap</label>
            <input class="form-input" type="text" name="nama" required>
          </div>

          <div class="form-group">
            <label>Email</label>
            <input class="form-input" type="email" name="email" required>
          </div>

          <div class="form-group">
            <label>Pesan</label>
            <textarea class="form-textarea" name="pesan" required></textarea>
          </div>

          <button class="form-submit-btn" type="submit" name="kirim">
            <i class="fas fa-paper-plane"></i>
            Kirim Pesan
          </button>
        </form>
      </div>

    </div>
  </section>

  <!-- FOOTER (tetap, tidak disentuh strukturnya) -->
  <footer class="site-footer">
    <p>&copy; 2025 Desa Karang Endah | Semua Hak Dilindungi</p>
    </div>
  </footer>

</body>
</html>
