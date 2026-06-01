<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tentang Kami - Web Berita</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    :root {
      --primary-color: #667eea;
      --secondary-color: #764ba2;
      --accent-color: #f093fb;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #333;
    }

    .navbar {
      background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      padding: 1rem 0;
    }

    .navbar-brand {
      font-size: 1.5rem;
      font-weight: bold;
      color: white !important;
      letter-spacing: 1px;
    }

    .nav-link {
      color: rgba(255,255,255,0.8) !important;
      transition: 0.3s;
      margin: 0 10px;
      font-weight: 500;
    }

    .nav-link:hover {
      color: #fff !important;
    }

    .page-header {
      background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
      color: white;
      padding: 80px 0;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .page-header h1 {
      font-size: 3rem;
      font-weight: bold;
      margin-bottom: 10px;
    }

    .about-section {
      padding: 80px 0;
    }

    .about-text {
      font-size: 1.1rem;
      line-height: 1.8;
      color: #555;
      margin-bottom: 20px;
    }

    .feature-box {
      background: white;
      padding: 30px;
      border-radius: 15px;
      margin-bottom: 20px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.08);
      transition: 0.3s;
      border-left: 4px solid var(--primary-color);
    }

    .feature-box:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
    }

    .feature-box i {
      font-size: 2.5rem;
      color: var(--primary-color);
      margin-bottom: 15px;
    }

    .section-title {
      text-align: center;
      margin: 60px 0 40px;
      position: relative;
    }

    .section-title h2 {
      font-size: 2.5rem;
      font-weight: bold;
      color: #333;
      margin-bottom: 10px;
    }

    .section-title::after {
      content: '';
      width: 80px;
      height: 4px;
      background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
      display: block;
      margin: 15px auto 0;
      border-radius: 2px;
    }

    .team-member {
      text-align: center;
      margin-bottom: 30px;
    }

    .team-member img {
      width: 150px;
      height: 150px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid var(--primary-color);
      margin-bottom: 15px;
      box-shadow: 0 5px 20px rgba(102, 126, 234, 0.2);
    }

    .team-member h5 {
      color: #333;
      margin-bottom: 5px;
      font-weight: bold;
    }

    .team-member p {
      color: #666;
      font-size: 0.9rem;
    }

    .bg-light-custom {
      background: #f8f9fa;
    }

    footer {
      background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
      color: white;
      padding: 50px 0 20px;
      margin-top: 80px;
    }

    .footer-content {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
      margin-bottom: 30px;
    }

    .footer-section h5 {
      font-weight: bold;
      margin-bottom: 15px;
      color: #fff;
    }

    .footer-section p,
    .footer-section a {
      color: rgba(255,255,255,0.7);
      text-decoration: none;
      transition: 0.3s;
      margin-bottom: 10px;
      display: block;
      font-size: 0.95rem;
    }

    .footer-section a:hover {
      color: var(--accent-color);
      transform: translateX(5px);
    }

    .footer-bottom {
      border-top: 1px solid rgba(255,255,255,0.1);
      padding-top: 20px;
      text-align: center;
      color: rgba(255,255,255,0.6);
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
      <a class="navbar-brand" href="/">
        <i class="fas fa-newspaper"></i> Web Berita
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="/beranda">Beranda</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="/tentang">Tentang</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/layanan">Layanan</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/kontak">Kontak</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Page Header -->
  <section class="page-header">
    <div class="container">
      <h1><i class="fas fa-info-circle"></i> Tentang Kami</h1>
      <p class="lead">Mengenal lebih jauh tentang Web Berita</p>
    </div>
  </section>

  <!-- About Content -->
  <section class="about-section">
    <div class="container">
      <div class="row align-items-center mb-5">
        <div class="col-lg-6">
          <h2 style="color: #333; font-weight: bold; margin-bottom: 20px;">Siapa Kami?</h2>
          <p class="about-text">
            Web Berita adalah platform informasi digital terpercaya yang menyediakan berita dan artikel berkualitas tinggi dari berbagai kategori menarik. Kami berkomitmen untuk memberikan informasi akurat, terkini, dan relevan kepada pembaca kami.
          </p>
          <p class="about-text">
            Dengan tim profesional yang berpengalaman, kami memastikan setiap artikel yang dipublikasikan telah melalui proses kurasi yang ketat untuk menjamin kualitas dan kredibilitas informasi.
          </p>
        </div>
        <div class="col-lg-6">
          <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=500&h=400&fit=crop" alt="Tentang Kami" class="img-fluid rounded-3" style="box-shadow: 0 10px 40px rgba(0,0,0,0.1);">
        </div>
      </div>

      <div class="section-title">
        <h2>Nilai-Nilai Kami</h2>
      </div>

      <div class="row">
        <div class="col-md-4">
          <div class="feature-box">
            <i class="fas fa-bullseye"></i>
            <h4>Akurat</h4>
            <p>Setiap informasi yang kami sajikan telah diverifikasi dan akurat untuk memastikan Anda mendapat berita yang dapat dipercaya.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-box">
            <i class="fas fa-lightning-bolt"></i>
            <h4>Cepat & Terkini</h4>
            <p>Kami selalu update dengan perkembangan terbaru dan menyajikan berita dengan cepat agar Anda tidak ketinggalan informasi penting.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-box">
            <i class="fas fa-heart"></i>
            <h4>Dedikasi</h4>
            <p>Tim kami bekerja dengan dedikasi tinggi untuk memberikan pengalaman terbaik dan konten berkualitas bagi semua pembaca.</p>
          </div>
        </div>
      </div>

      <div class="section-title" style="margin-top: 80px;">
        <h2>Tim Kami</h2>
        <p>Profesional berpengalaman siap melayani Anda</p>
      </div>

      <div class="row">
        <div class="col-md-4">
          <div class="team-member">
            <img src="https://via.placeholder.com/150?text=Ahmad+Faizal" alt="Ahmad">
            <h5>Ahmad Faizal</h5>
            <p>Kepala Redaksi</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="team-member">
            <img src="https://via.placeholder.com/150?text=Siti+Rahma" alt="Siti">
            <h5>Siti Rahma</h5>
            <p>Manajer Konten</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="team-member">
            <img src="https://via.placeholder.com/150?text=Budi+Santoso" alt="Budi">
            <h5>Budi Santoso</h5>
            <p>Desainer Web</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="footer-content">
        <div class="footer-section">
          <h5><i class="fas fa-newspaper"></i> Web Berita</h5>
          <p>Platform informasi terpercaya untuk berita dan artikel berkualitas tinggi dari berbagai kategori menarik.</p>
        </div>
        <div class="footer-section">
          <h5>Navigasi</h5>
          <a href="/beranda">Beranda</a>
          <a href="/tentang">Tentang Kami</a>
          <a href="/layanan">Layanan</a>
          <a href="/kontak">Hubungi Kami</a>
        </div>
        <div class="footer-section">
          <h5>Kategori</h5>
          <a href="#"><i class="fas fa-circle" style="font-size: 0.5rem;"></i> Teknologi</a>
          <a href="#"><i class="fas fa-circle" style="font-size: 0.5rem;"></i> Bisnis</a>
          <a href="#"><i class="fas fa-circle" style="font-size: 0.5rem;"></i> Olahraga</a>
          <a href="#"><i class="fas fa-circle" style="font-size: 0.5rem;"></i> Hiburan</a>
        </div>
        <div class="footer-section">
          <h5>Ikuti Kami</h5>
          <div style="display: flex; gap: 15px; margin-top: 15px;">
            <a href="#" style="font-size: 1.5rem; color: rgba(255,255,255,0.7); display: inline-block;"><i class="fab fa-facebook"></i></a>
            <a href="#" style="font-size: 1.5rem; color: rgba(255,255,255,0.7); display: inline-block;"><i class="fab fa-twitter"></i></a>
            <a href="#" style="font-size: 1.5rem; color: rgba(255,255,255,0.7); display: inline-block;"><i class="fab fa-instagram"></i></a>
            <a href="#" style="font-size: 1.5rem; color: rgba(255,255,255,0.7); display: inline-block;"><i class="fab fa-youtube"></i></a>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2026 Web Berita. Semua hak dilindungi. | Dibuat dengan <i class="fas fa-heart" style="color: #f093fb;"></i> untuk Anda</p>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>